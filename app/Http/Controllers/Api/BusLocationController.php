<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusLocation;
use Illuminate\Http\Request;

class BusLocationController extends Controller
{
    public function index()
    {
        $locations = BusLocation::with('bus')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('bus_locations')
                    ->groupBy('bus_id');
            })
            ->get();

        return response()->json($locations);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'exists:buses,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location = BusLocation::create([
            ...$validated,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'message' => 'Bus location saved successfully.',
            'location' => $location->load('bus'),
        ], 201);
    }
}