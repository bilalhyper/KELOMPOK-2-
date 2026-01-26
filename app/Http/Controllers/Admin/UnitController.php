<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('admin.units', compact('units'));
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
            'price' => 'required|numeric',
            'price_weekday' => 'nullable|numeric',
            'price_weekend' => 'nullable|numeric',
            'status' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('units', 'public');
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
            'price' => 'required|numeric',
            'price_weekday' => 'nullable|numeric',
            'price_weekend' => 'nullable|numeric',
            'status' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('units', 'public');
        }

        $unit->update($validated);

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }
}
