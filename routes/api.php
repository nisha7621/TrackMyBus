
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BusRouteController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'TrackMyBus API is working!'
    ]);
});

Route::apiResource('bus-routes', BusRouteController::class);
