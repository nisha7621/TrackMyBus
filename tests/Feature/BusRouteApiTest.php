<?php

namespace Tests\Feature;

use App\Models\BusRoute;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusRouteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_bus_route_can_be_created_and_saved(): void
    {
        $response = $this->postJson('/api/bus-routes', [
            'route_name' => 'Route 10',
            'start_location' => 'Central Bus Stand',
            'end_location' => 'Airport',
            'distance_km' => 25.50,
            'estimated_duration_minutes' => 60,
            'is_active' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('route_name', 'Route 10');

        $this->assertDatabaseHas('bus_routes', [
            'route_name' => 'Route 10',
            'start_location' => 'Central Bus Stand',
        ]);
    }

    public function test_bus_routes_can_be_retrieved(): void
    {
        $busRoute = BusRoute::create([
            'route_name' => 'Route 20',
            'start_location' => 'Railway Station',
            'end_location' => 'City Centre',
            'distance_km' => 12.50,
            'estimated_duration_minutes' => 35,
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/bus-routes');

        $response->assertOk()
            ->assertJsonFragment([
                'route_name' => 'Route 20',
            ]);
    }
}
