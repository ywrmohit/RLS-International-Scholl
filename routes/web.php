<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/academics', function () {
    return view('academics');
});

Route::get('/admissions', function () {
    return view('admissions');
});

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/disclosure', function () {
    return view('disclosure');
});
