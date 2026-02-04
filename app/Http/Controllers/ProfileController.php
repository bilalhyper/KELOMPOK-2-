<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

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
            'processing' => $orders->where('status', 'Diproses')->count(),
            'completed' => $orders->where('status', 'Selesai')->count(),
            'cancelled' => $orders->where('status', 'Dibatalkan')->count(),
        ];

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
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function storeOrder(Request $request)
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');

        $request->validate([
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

        Order::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'unit_name' => $request->unit_name,
            'category' => $request->category,
            'total_price' => $request->total_price,
            'status' => 'Diproses',
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'payment_method' => $request->payment_method
        ]);

        return redirect()->route('history')->with('success', 'Pemesanan berhasil! Pesanan Anda sedang diproses.');
    }

    public function cancelOrder(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');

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
        if (!$user) return redirect('/login');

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
        if (!$user) return redirect('/login');

        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        
        return view('invoice', compact('order', 'user'));
    }

    public function storeReview(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) return redirect('/login');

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
}
