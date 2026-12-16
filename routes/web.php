<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::latest()->take(4)->orderByDesc('id')->get();  // get the latest 4 products from the db
    return view('home', ['products' => $products]);
})->name('home');

// why setup route here? because we want to have a route for links in blade templates, 
// so that we can use the route names for links

// route for login
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

// route for signup
Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::post('/signup', [AuthController::class, 'signup']);

// route for forgot password
Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('forgot.password');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

// route for reset password
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/reset-password', function () {
    if (!session()->has('reset_email')) {
        return redirect()->route('forgot.password')
        ->withErrors(['email' => 'Please enter your email first to reset your password.']);
    }

    return view('reset-password');
})->name('reset.password');

Route::get('/cancel-password-reset', [AuthController::class, 'cancelPasswordReset'])
    ->name('cancel.password.reset');

// route for logout
Route::post('/logout', [AuthController::class, 'logout']);

// return the view only for authenticated users
// prevent access to profile routes if user is not logged in (middleware)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Route::post('/create-product', [ProductController::class, 'createProduct']);

// route for product catalogue
Route::get('/product-catalogue', [ProductController::class, 'index'])
    ->name('product.catalogue');



