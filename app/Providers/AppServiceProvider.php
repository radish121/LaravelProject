<?php

namespace App\Providers;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $cartCount = 0;

            if (Auth::check()) {
                $cartCount = DB::table('cart_items')
                    ->where('user_id', Auth::id())
                    ->sum('quantity');

                // Include guest items that haven't been merged yet
                $cartCount += collect(session('cart', []))->sum('quantity');
            } else {
                // Count guest cart items from session
                $cartCount = collect(session('cart', []))->sum('quantity');
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
