<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing-page1');
});

Route::get('/landingpage2', function () {
    return view('landing-page2');
});


Route::get('/dashboard', function () {
    return view('dashboard');
});


