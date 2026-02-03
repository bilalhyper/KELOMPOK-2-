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
}
