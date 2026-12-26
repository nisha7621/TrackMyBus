
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BusController;
use App\Http\Controllers\Api\BusRouteController;
use App\Http\Controllers\Api\BusLocationController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'TrackMyBus API is working!'
    ]);
});

Route::apiResource('bus-routes', BusRouteController::class);
Route::apiResource('buses', BusController::class);

Route::get('/bus-locations', [BusLocationController::class, 'index']);
Route::post('/bus-locations', [BusLocationController::class, 'store']);
