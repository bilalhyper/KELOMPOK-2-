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

    public function orders()
    {
        return view('admin.orders');
    }

    public function reports()
    {
        return view('admin.reports');
    }
}
