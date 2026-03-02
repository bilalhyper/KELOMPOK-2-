<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Trip;
use App\Models\Unit;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    /**
     * Display a listing of units, trips, and orders.
     */
    public function index()
    {
        // A. Fetch all units with category "trail"
        // Use Unit::get() for illustrative purposes as requested, then filter
        $units = Unit::where('category', 'trail')->get();

        // C. Fetch trips with pagination (6 items per page)
        $trips = Trip::paginate(6);

        // D. Fetch orders with eager loading to prevent N+1 problem
        $orders = Order::with(['user', 'unit', 'trip'])->paginate(10);

        // Pass data to the view using compact()
        return view('rental_tutorial', compact('units', 'trips', 'orders'));
    }

    /**
     * Display details of a single unit.
     */
    public function show($id)
    {
        // B. Fetch a single unit by ID along with related orders
        $unit = Unit::with('orders.user')->find($id);

        if (!$unit) {
            abort(404, 'Unit not found');
        }

        return view('unit_detail_tutorial', compact('unit'));
    }
}
