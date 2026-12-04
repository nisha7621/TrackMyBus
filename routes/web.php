<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('trackmybus');
});

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/driver', function () {
    return view('driver');
});

Route::get('/passenger', function () {
    return view('passenger');
});