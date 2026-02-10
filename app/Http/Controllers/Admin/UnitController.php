<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('sort')) {
            if ($request->sort == 'name_asc')
                $query->orderBy('name', 'asc');
            elseif ($request->sort == 'name_desc')
                $query->orderBy('name', 'desc');
            elseif ($request->sort == 'price_asc')
                $query->orderBy('price', 'asc');
            elseif ($request->sort == 'price_desc')
                $query->orderBy('price', 'desc');
        }

        $units = $query->get();
        $all_categories = Unit::pluck('category')->unique();
        return view('admin.units', compact('units', 'all_categories'));
    }

    public function create()
    {
        return view('admin.units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required|in:Trail,Jeep',
            'image' => 'nullable|image',
            'price' => 'nullable|numeric',
            'price_weekday' => 'required|numeric',
            'price_weekend' => 'required|numeric',
            'status' => 'required',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'routes' => 'nullable|string',
            'specifications' => 'nullable|string',
            'cc' => 'nullable|string',
            'passenger_capacity' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
        ]);

        if (empty($validated['price'])) {
            $validated['price'] = $validated['price_weekday'] ?? 0;
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('units', 'public');
        }

        if (isset($validated['features']) && is_string($validated['features'])) {
            $validated['features'] = array_map('trim', explode(',', $validated['features']));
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

        Unit::create($validated);

        return redirect()->route('admin.units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        return view('admin.units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required|in:Trail,Jeep',
            'image' => 'nullable|image',
            'price' => 'nullable|numeric',
            'price_weekday' => 'required|numeric',
            'price_weekend' => 'required|numeric',
            'status' => 'required',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'routes' => 'nullable|string',
            'specifications' => 'nullable|string',
            'cc' => 'nullable|string',
            'passenger_capacity' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
        ]);

        if (empty($validated['price'])) {
            $validated['price'] = $validated['price_weekday'] ?? 0;
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('units', 'public');
        }

        if (isset($validated['features']) && is_string($validated['features'])) {
            $validated['features'] = array_map('trim', explode(',', $validated['features']));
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

        $unit->update($validated);

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }

    public function export()
    {
        $units = Unit::all();
        return view('admin.units-export', compact('units'));
    }
}
