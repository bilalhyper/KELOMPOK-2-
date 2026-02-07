<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Unit;
use App\Models\Trip;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_trail' => Unit::where('category', 'Trail')->count(),
            'total_jeep' => Unit::where('category', 'Jeep')->count(),
            'total_trip' => Trip::count(),
            'rented_trail' => Unit::where('category', 'Trail')->where('status', 'Disewa')->count(),
            'rented_jeep' => Unit::where('category', 'Jeep')->where('status', 'Disewa')->count(),
            'urgent_alerts' => 0, // Placeholder for future logic
        ];

        $recentUnits = Unit::latest()->take(5)->get();
        $recentTrips = Trip::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUnits', 'recentTrips'));
    }

    public function units()
    {
        return view('admin.units');
    }

    public function trips()
    {
        return view('admin.trips');
    }

    public function orders(Request $request)
    {
        $query = \App\Models\Order::query();

        if ($request->has('search')) {
            $query->where('unit_name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('sort')) {
            if ($request->sort == 'newest') $query->latest();
            elseif ($request->sort == 'oldest') $query->oldest();
            elseif ($request->sort == 'price_high') $query->orderBy('total_price', 'desc');
            elseif ($request->sort == 'price_low') $query->orderBy('total_price', 'asc');
        } else {
            $query->latest();
        }

        $orders = $query->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Diproses,Selesai,Dibatalkan,Menunggu Pembayaran',
            'reason' => 'nullable|string'
        ]);

        $order = \App\Models\Order::findOrFail($id);
        $order->status = $request->status;
        
        if ($request->status == 'Dibatalkan' && $request->has('reason')) {
            $order->cancellation_reason = $request->reason;
        }
        
        $order->save();

        return response()->json(['success' => true]);
    }

    public function reports()
    {
        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        $select = "YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        
        if ($driver == 'sqlite') {
            $select = "strftime('%Y', created_at) as year, strftime('%m', created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        }

        $monthlyReports = \App\Models\Order::selectRaw($select)
            ->where('status', 'Selesai')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.reports', compact('monthlyReports'));
    }

    public function exportReports()
    {
        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        $select = "YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        
        if ($driver == 'sqlite') {
            $select = "strftime('%Y', created_at) as year, strftime('%m', created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        }

        $monthlyReports = \App\Models\Order::selectRaw($select)
            ->where('status', 'Selesai')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.reports-export', compact('monthlyReports'));
    }

    public function exportOrders()
    {
        $orders = \App\Models\Order::with('user')->latest()->get();
        return view('admin.orders-export', compact('orders'));
    }

    public function reportDetails($year, $month)
    {
        $orders = \App\Models\Order::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        $monthName = \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y');

        return view('admin.report-details', compact('orders', 'monthName'));
    }

    public function users()
    {
        $admins = \App\Models\User::where('is_admin', true)->get();
        $users = \App\Models\User::where('is_admin', false)->get();
        return view('admin.users', compact('admins', 'users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'is_admin' => 'boolean'
        ]);

        $validated['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        $validated['is_admin'] = $request->has('is_admin');

        \App\Models\User::create($validated);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'is_admin' => 'boolean'
        ]);

        // Explicitly set is_admin to false if not present in request (checkbox unchecked)
        $validated['is_admin'] = $request->has('is_admin');

        // Safety: Prevent demoting self or ensuring there's at least one admin
        if (auth()->id() == $user->id && !$validated['is_admin']) {
            return back()->with('error', 'Anda tidak bisa menurunkan role Anda sendiri untuk alasan keamanan!');
        }

        $user->update($validated);

        return back()->with('success', 'Data user berhasil diperbarui!');
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Prevent self-deletion if the admin is logged in
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }

    public function resetPassword($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $newPassword = 'password123'; // Default reset password
        
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($newPassword)
        ]);

        return back()->with('success', 'Password user ' . $user->name . ' telah direset menjadi: ' . $newPassword);
    }
}
