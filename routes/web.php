<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('home');
});

Route::get('/fitur', function () {
    return view('fitur');
});
Route::get('/fitur2', function () {
    return view('fitur2');
});
Route::get('/fitur3', function () {
    return view('fitur3');
});