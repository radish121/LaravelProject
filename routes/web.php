<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home');
})->name('home');

// why setup route here? because we want to have a route for the login and register pages, 
// so that we can use the route names in the navbar component.

// route for login

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

// route for register page
// Route::get('/register', function () {
//     return view('register');
// })->name('register');

// Route::post('/login', loginController::class)->name('login.attempt');