<?php

use Illuminate\Support\Facades\Route;
 

Route::get('/', function () {
    return view('landing');
});


Route::get('/home', function () {
    return view('home');
});


Route::get('/signin', function () {
    return view('signin');
});
Route::get('/signup', function () {
    return view('signup');
});

Route::get('/admindashboard', function () {
    return view('admindashboard');
});

Route::get('/clientdashboard', function () {
    return view('clientdashboard');
});