<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    /**
     * Fetch transactions from Midtrans API.
     * Note: Search API availability depends on Midtrans account type and environment.
     */
    public function fetchLatestTransactions($limit = 50)
    {
        $serverKey = config('services.midtrans.server_key');
        $baseUrl = config('services.midtrans.is_production') 
            ? 'https://api.midtrans.com/v2' 
            : 'https://api.sandbox.midtrans.com/v2';

        $url = "{$baseUrl}/transactions?order_id=ORD-%&per_page={$limit}";

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', $url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['transactions'] ?? [];
        } catch (\Exception $e) {
            Log::error('Midtrans Search API Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Sync Midtrans transactions to local database.
     */
    public function syncTransactions()
    {
        $transactions = $this->fetchLatestTransactions();
        $syncedCount = 0;

        foreach ($transactions as $tr) {
            $orderId = $tr['order_id'];
            $status = $this->mapStatus($tr['transaction_status']);
            
            $order = Order::where('order_id', $orderId)->first();

            if ($order) {
                // Update status if it changed
                if ($order->status !== $status) {
                    $order->update(['status' => $status]);
                    $syncedCount++;
                }
            } else {
                // Create missing order if we can find/guess the user
                // This is a fallback for data that only exists in Midtrans
                $user = User::where('is_admin', false)->first(); // Fallback to first regular user
                
                Order::create([
                    'order_id' => $orderId,
                    'user_id' => $user ? $user->id : 1,
                    'unit_name' => 'Midtrans Sync', // Placeholder
                    'category' => 'Unknown', // Placeholder
                    'total_price' => $tr['gross_amount'],
                    'status' => $status,
                    'start_date' => date('Y-m-d', strtotime($tr['transaction_time'])),
                    'end_date' => date('Y-m-d', strtotime($tr['transaction_time'])),
                    'payment_method' => $tr['payment_type'],
                    'created_at' => $tr['transaction_time'],
                ]);
                $syncedCount++;
            }
        }

        return $syncedCount;
    }

    private function mapStatus($midtransStatus)
    {
        if ($midtransStatus == 'capture' || $midtransStatus == 'settlement') {
            return 'Selesai';
        } elseif ($midtransStatus == 'deny' || $midtransStatus == 'expire' || $midtransStatus == 'cancel') {
            return 'Dibatalkan';
        } elseif ($midtransStatus == 'pending') {
            return 'Menunggu Pembayaran';
        }
        return 'Diproses';
    }
}
