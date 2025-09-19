<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('game');
});

Route::get('/admin-login', function () {
    return view('admin-login');
});

Route::get('/admin', function () {
    return view('admin');
});
