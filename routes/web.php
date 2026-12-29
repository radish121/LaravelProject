<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\Order;
use App\Models\User;

Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// put these in the same group you use for other logged-in customer pages
// (the one that already has your blocked-user check, if any)
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/products/{product}/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/products/{product}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::get('/products/{product}/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/products/{product}/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');

    Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderHistoryController::class, 'show'])->name('orders.show');
});

Route::get('/', function () {
    $products = Product::latest()->take(4)->orderByDesc('id')->get();  // get the latest 4 products from the db
    return view('home', ['products' => $products]);
})->name('home');

// why setup route here? because we want to have a route for links in blade templates, 
// so that we can use the route names for links

// route for login (limit to 5 attempts per minute)
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// route for signup
Route::get('/signup', function () {
    return view('signup');
})->name('signup');

Route::post('/signup', [AuthController::class, 'signup']);

// forgot password: request a reset link by email
Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('forgot.password');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('throttle:5,1');

// reset password: opened from the emailed link (route name must be password.reset)
Route::get('/reset-password/{token}', function (Request $request, string $token) {
    return view('reset-password', [
        'token' => $token,
        'email' => $request->query('email'),
    ]);
})->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// route for logout
Route::post('/logout', [AuthController::class, 'logout']);

// return the view only for authenticated users
// prevent access to profile routes if user is not logged in (middleware)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::get('/profile-edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{itemKey}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{itemKey}', [CartController::class, 'destroy'])->name('cart.destroy');

// Checkout (logged-in customers only)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// Route::post('/create-product', [ProductController::class, 'createProduct']);

// route for product catalogue
Route::get('/product-catalogue', [ProductController::class, 'index'])
    ->name('product.catalogue');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('Admin.dashboard', [
            'stats' => [
                'users'    => User::where('role', 'customer')->count(),
                'orders'   => Order::count(),
                'pending'  => \App\Models\CartItem::distinct()->count('user_id'),
                'products' => Product::count(),
            ],
        ]);
    })->name('dashboard');

    // dashboard (analytics page)
    Route::get('/dashboard/analytics', [AdminDashboardController::class, 'index'])->name('dashboard.index');

    // product management
    Route::resource('products', AdminProductController::class);

    // user management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/block', [AdminUserController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

    // order management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

});