
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/' . Auth::user()->role);
    }

    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::get('/admin', function () {
    abort_unless(Auth::user()->role === 'admin', 403);
    return view('admin');
})->middleware('auth');

Route::get('/driver', function () {
    abort_unless(Auth::user()->role === 'driver', 403);
    return view('driver');
})->middleware('auth');

Route::get('/passenger', function () {
    abort_unless(Auth::user()->role === 'passenger', 403);
    return view('passenger');
})->middleware('auth');
