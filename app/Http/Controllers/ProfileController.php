<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    // Removed constructor middleware for Laravel 11 compatibility


    public function index()
    {
        $user = Auth::user() ?: \App\Models\User::first();

        if (!$user) {
            return redirect('/')->with('error', 'User not found.');
        }

        // Fetch stats
        $totalOrders = Order::where('user_id', $user->id)->count();
        $processingOrders = Order::where('user_id', $user->id)->where('status', 'Diproses')->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'Selesai')->count();
        $totalTransaction = Order::where('user_id', $user->id)->where('status', 'Selesai')->sum('total_price');

        // Fetch recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('profile', compact(
            'user',
            'totalOrders',
            'processingOrders',
            'completedOrders',
            'totalTransaction',
            'recentOrders'
        ));
    }

    public function history()
    {
        $user = Auth::user() ?: \App\Models\User::first();

        if (!$user) {
            return redirect('/')->with('error', 'User not found.');
        }

        $orders = Order::where('user_id', $user->id)->latest()->get();

        // Stats for hero
        $totalOrders = Order::where('user_id', $user->id)->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'Selesai')->count();

        // Counts for filter pills
        $counts = [
            'all' => $orders->count(),
            'processing' => $orders->whereIn('status', ['Diproses', 'Menunggu Pembayaran'])->count(),
            'completed' => $orders->where('status', 'Selesai')->count(),
            'cancelled' => $orders->where('status', 'Dibatalkan')->count(),
        ];

        // Fetch all units and trips to map images (cached for this request)
        $units = \App\Models\Unit::all()->keyBy('name');
        $trips = \App\Models\Trip::all()->keyBy('name');

        $orders->each(function ($order) use ($units, $trips) {
            $image = null;
            if ($order->category === 'paket-trip') {
                $trip = $trips->get($order->unit_name);
                $image = $trip && $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg');
            } else {
                $unit = $units->get($order->unit_name);
                $image = $unit && $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg');
            }
            $order->product_image = $image;
        });

        return view('history', compact('orders', 'counts', 'totalOrders', 'completedOrders'));
    }

    public function edit()
    {
        $user = Auth::user() ?: \App\Models\User::first();

        if (!$user) {
            return redirect('/')->with('error', 'User not found.');
        }

        // Fetch stats for hero
        $totalOrders = Order::where('user_id', $user->id)->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'Selesai')->count();

        return view('profile-edit', compact('user', 'totalOrders', 'completedOrders'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'id_number' => 'nullable|string|max:50',
            'gender' => 'nullable|string|in:Laki-laki,Perempuan',
            'bio' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePicture(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            // Delete old image if exists
            if ($user->profile_picture && file_exists(public_path('images/profiles/' . $user->profile_picture))) {
                unlink(public_path('images/profiles/' . $user->profile_picture));
            }

            $imageName = time() . '.' . $request->profile_picture->extension();
            $request->profile_picture->move(public_path('images/profiles'), $imageName);

            $user->update(['profile_picture' => $imageName]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui!',
                'image_url' => asset('images/profiles/' . $imageName)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Gagal upload foto.'], 400);
    }

    public function storeOrder(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return redirect('/login');

        $request->validate([
            'unit_id' => 'nullable|integer',
            'trip_id' => 'nullable|integer',
            'unit_name' => 'required|string',
            'category' => 'required|string',
            'total_price' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'payment_method' => 'required|string',
            // User details might be updated during checkout
            'name' => 'required|string|max:255',
            'id_number' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
        ]);

        // Update user profile if changed
        $user->update([
            'name' => $request->name,
            'id_number' => $request->id_number,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        // Generate a random Order ID like ORD-XXXXXX
        $orderId = 'ORD-' . strtoupper(substr(md5(time() . rand()), 0, 8));

        // Normalize category for consistency with Units table
        $category = $request->category;
        if (in_array(strtolower($category), ['trail', 'jeep'])) {
            $category = ucfirst(strtolower($category));
        }

        $order = Order::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'unit_id' => $request->unit_id ?: null,
            'trip_id' => $request->trip_id ?: null,
            'unit_name' => $request->unit_name,
            'category' => $category,
            'total_price' => $request->total_price,
            'status' => 'Menunggu Pembayaran', // Match database enum
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'payment_method' => $request->payment_method,
            'snap_token' => null // Will be updated below
        ]);

        // Check for "Bayar di Tempat" (COD)
        if (str_contains($request->payment_method, 'Bayar di Tempat')) {
             // For COD, we don't need a Snap Token.
             // We can just return success immediately.
             return response()->json([
                'success' => true,
                'snap_token' => null, // No token needed
                'order_id' => $orderId,
                'message' => 'Pesanan berhasil dibuat. Silakan lakukan pembayaran saat pengambilan unit.'
            ]);
        }

        // Midtrans Integration
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $request->total_price,
                ],
                'customer_details' => [
                    'first_name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Save Snap Token to Order
            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order_id' => $orderId
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function handleNotification(Request $request)
    {
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');

        try {
            $notification = new \Midtrans\Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid notification'], 400);
        }

        $transactionStatus = $notification->transaction_status;
        $orderId = $notification->order_id;
        $order = Order::where('order_id', $orderId)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $order->update(['status' => 'Selesai']);
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $order->update(['status' => 'Dibatalkan']);
        } elseif ($transactionStatus == 'pending') {
            $order->update(['status' => 'Menunggu Pembayaran']);
        }

        return response()->json(['success' => true]);
    }


    public function getToken($id)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $order = Order::where('id', $id)->where('user_id', $user->id)->first();
        if (!$order)
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);

        if ($order->snap_token) {
            return response()->json(['success' => true, 'snap_token' => $order->snap_token]);
        }

        // Generate new token
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_id,
                    'gross_amount' => (int) $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return response()->json(['success' => true, 'snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans Token Error for Order ' . $order->id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function cancelOrder(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user)
            return redirect('/login');

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        // Allowed to cancel regardless of status as requested by user
        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        $order->update([
            'status' => 'Dibatalkan',
            'cancellation_reason' => $request->reason
        ]);

        return back()->with('success', 'Pesanan telah dibatalkan.');
    }

    public function uploadProof(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user)
            return redirect('/login');

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        if ($request->hasFile('payment_proof')) {
            $imageName = time() . '.' . $request->payment_proof->extension();
            $request->payment_proof->move(public_path('images/proofs'), $imageName);

            $order->update([
                'payment_proof' => 'images/proofs/' . $imageName
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diupload! Admin akan segera memverifikasi pesanan Anda.');
        }

        return back()->with('error', 'Gagal upload bukti pembayaran.');
    }

    public function invoice($id)
    {
        $user = Auth::user();
        if (!$user)
            return redirect('/login');

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        return view('invoice', compact('order', 'user'));
    }

    public function storeReview(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user)
            return redirect('/login');

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        \App\Models\Review::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }

    public function destroyOrder($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        // Optionally: if the unit status should revert? Usually handled by Admin status change
        // but if they delete it, it just removes it from their history.

        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus dari riwayat.');
    }
}
