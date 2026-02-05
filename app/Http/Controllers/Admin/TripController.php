<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::query();

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('destination', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('sort')) {
            if ($request->sort == 'name_asc') $query->orderBy('name', 'asc');
            elseif ($request->sort == 'name_desc') $query->orderBy('name', 'desc');
            elseif ($request->sort == 'price_asc') $query->orderBy('price', 'asc');
            elseif ($request->sort == 'price_desc') $query->orderBy('price', 'desc');
        }

        $trips = $query->get();
        $all_categories = Trip::pluck('category')->whereNotNull()->unique();
        return view('admin.trips', compact('trips', 'all_categories'));
    }

    public function create()
    {
        return view('admin.trips.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'price' => 'nullable|numeric',
            'category' => 'nullable|string',
            'price_weekday' => 'required|numeric',
            'price_weekend' => 'required|numeric',
            'status' => 'required',
            'banner' => 'nullable|image',
            'includes' => 'nullable|string',
            'description' => 'nullable|string',
            'routes' => 'nullable|string',
            'specifications' => 'nullable|string',
        ]);

        if (empty($validated['price'])) {
            $validated['price'] = $validated['price_weekday'] ?? 0;
        }

        if ($request->hasFile('banner')) {
            $validated['banner_path'] = $request->file('banner')->store('banners', 'public');
        }

        // Process 'includes' if it comes as a string (e.g. "Item 1, Item 2")
        if (isset($validated['includes']) && is_string($validated['includes'])) {
            $validated['includes'] = array_map('trim', explode(',', $validated['includes']));
        }

        if (isset($validated['routes']) && is_string($validated['routes'])) {
            $validated['routes'] = array_map('trim', explode(',', $validated['routes']));
        }

        if (isset($validated['specifications']) && is_string($validated['specifications'])) {
            $lines = array_map('trim', explode("\n", str_replace("\r", "", $validated['specifications'])));
            $specs = [];
            foreach ($lines as $line) {
                if (strpos($line, ':') !== false) {
                    [$label, $value] = array_map('trim', explode(':', $line, 2));
                    $specs[$label] = $value;
                }
            }
            $validated['specifications'] = $specs;
        }

        Trip::create($validated);

        return redirect()->route('admin.trips.index')->with('success', 'Trip created successfully.');
    }

    public function edit(Trip $trip)
    {
        return view('admin.trips.edit', compact('trip'));
    }

    public function update(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'price' => 'nullable|numeric',
            'category' => 'nullable|string',
            'price_weekday' => 'required|numeric',
            'price_weekend' => 'required|numeric',
            'status' => 'required',
            'banner' => 'nullable|image',
            'includes' => 'nullable|string',
            'description' => 'nullable|string',
            'routes' => 'nullable|string',
            'specifications' => 'nullable|string',
        ]);

        if (empty($validated['price'])) {
            $validated['price'] = $validated['price_weekday'] ?? 0;
        }

        if ($request->hasFile('banner')) {
            $validated['banner_path'] = $request->file('banner')->store('banners', 'public');
        }

        if (isset($validated['includes']) && is_string($validated['includes'])) {
            $validated['includes'] = array_map('trim', explode(',', $validated['includes']));
        }

        if (isset($validated['routes']) && is_string($validated['routes'])) {
            $validated['routes'] = array_map('trim', explode(',', $validated['routes']));
        }

        if (isset($validated['specifications']) && is_string($validated['specifications'])) {
            $lines = array_map('trim', explode("\n", str_replace("\r", "", $validated['specifications'])));
            $specs = [];
            foreach ($lines as $line) {
                if (strpos($line, ':') !== false) {
                    [$label, $value] = array_map('trim', explode(':', $line, 2));
                    $specs[$label] = $value;
                }
            }
            $validated['specifications'] = $specs;
        }

        $trip->update($validated);

        return redirect()->route('admin.trips.index')->with('success', 'Trip updated successfully.');
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('admin.trips.index')->with('success', 'Trip deleted successfully.');
    }

    public function export()
    {
        $trips = Trip::all();
        return view('admin.trips-export', compact('trips'));
    }
}
