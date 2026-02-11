<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Unit;
use App\Models\Trip;
use App\Models\Order;
use App\Models\Video;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Sync with Midtrans
        $midtrans = new MidtransService();
        $midtrans->syncTransactions();

        $today = Carbon::today();
        
        // Active rentals based on orders (either currently being processed or already paid)
        // AND within the rental date range (start_date <= today <= end_date)
        $activeTrailRentals = Order::whereIn('category', ['Trail', 'trail'])
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();
        
        $activeJeepRentals = Order::whereIn('category', ['Jeep', 'jeep'])
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $stats = [
            'total_trail' => Unit::whereIn('category', ['Trail', 'trail'])->count(),
            'total_jeep' => Unit::whereIn('category', ['Jeep', 'jeep'])->count(),
            'total_trip' => Trip::count(),
            'rented_trail' => $activeTrailRentals,
            'rented_jeep' => $activeJeepRentals,
            'pending_orders' => Order::where('status', 'Menunggu Pembayaran')->count(),
            'total_video' => Video::count(),
            'urgent_alerts' => 0,
        ];

        // Chart Data (Last 6 Months)
        $chartLabels = [];
        $chartData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            // Include Year (e.g., "Feb 2026")
            $chartLabels[] = $month->translatedFormat('M Y');
            
            $income = Order::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where('status', 'Selesai')
                ->sum('total_price');
            
            $chartData[] = (int) $income;
        }

        $recentUnits = Unit::latest()->take(5)->get();
        $recentTrips = Trip::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUnits', 'recentTrips', 'chartLabels', 'chartData'));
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
        $oldStatus = $order->status;
        $order->status = $request->status;
        
        if ($request->status == 'Dibatalkan' && $request->has('reason')) {
            $order->cancellation_reason = $request->reason;
        }
        
        $order->save();

        // Automatically update Unit status if applicable
        if ($order->unit_name) {
            $unit = Unit::where('name', $order->unit_name)->first();
            if ($unit) {
                if ($request->status == 'Diproses') {
                    $unit->update(['status' => 'Disewa']);
                } elseif (in_array($request->status, ['Selesai', 'Dibatalkan'])) {
                    // Check if there are other active orders for this unit before setting to 'Ready'
                    $otherActive = Order::where('unit_name', $order->unit_name)
                        ->where('status', 'Diproses')
                        ->where('id', '!=', $order->id)
                        ->exists();
                    
                    if (!$otherActive) {
                        $unit->update(['status' => 'Ready']);
                    }
                }
            }
        }

        return response()->json(['success' => true]);
    }

    public function reports()
    {
        // Sync with Midtrans
        $midtrans = new MidtransService();
        $midtrans->syncTransactions();

        $driver = DB::getDriverName();
        $select = "YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        
        if ($driver == 'sqlite') {
            $select = "strftime('%Y', created_at) as year, strftime('%m', created_at) as month, SUM(total_price) as total_income, COUNT(*) as total_orders";
        }

        $monthlyReports = Order::selectRaw($select)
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
