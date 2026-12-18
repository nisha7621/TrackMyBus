<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusRoute;
use Illuminate\Http\Request;

class BusRouteController extends Controller
{
    public function index()
    {
        return response()->json(BusRoute::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_name' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'end_location' => 'required|string|max:255',
            'distance_km' => 'required|numeric|gt:0',
            'estimated_duration_minutes' => 'required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $busRoute = BusRoute::create($validated);

        return response()->json($busRoute, 201);
    }

    public function show(BusRoute $busRoute)
    {
        return response()->json($busRoute);
    }

    public function update(Request $request, BusRoute $busRoute)
    {
        $validated = $request->validate([
            'route_name' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'end_location' => 'required|string|max:255',
            'distance_km' => 'required|numeric|gt:0',
            'estimated_duration_minutes' => 'required|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $busRoute->update($validated);

        return response()->json($busRoute);
    }

    public function destroy(BusRoute $busRoute)
    {
        $busRoute->delete();

        return response()->json([
            'message' => 'Bus route deleted successfully.'
        ]);
    }
}
