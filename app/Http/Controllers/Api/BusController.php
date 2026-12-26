<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        return response()->json(Bus::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_number' => 'required|string|max:255|unique:buses,bus_number',
            'registration_number' => 'required|string|max:255|unique:buses,registration_number',
            'bus_type' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $bus = Bus::create($validated);

        return response()->json([
            'message' => 'Bus created successfully.',
            'bus' => $bus,
        ], 201);
    }

    public function show(Bus $bus)
    {
        return response()->json($bus);
    }

    public function update(Request $request, Bus $bus)
    {
        $validated = $request->validate([
            'bus_number' => 'sometimes|required|string|max:255|unique:buses,bus_number,' . $bus->id,
            'registration_number' => 'sometimes|required|string|max:255|unique:buses,registration_number,' . $bus->id,
            'bus_type' => 'sometimes|required|string|max:100',
            'capacity' => 'sometimes|required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $bus->update($validated);

        return response()->json([
            'message' => 'Bus updated successfully.',
            'bus' => $bus,
        ]);
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();

        return response()->json([
            'message' => 'Bus deleted successfully.',
        ]);
    }
}
