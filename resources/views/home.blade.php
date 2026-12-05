@extends('layouts.app')

@section('title', 'Home - UTHM MerchHub')

@section('content')

    {{-- Include the home.css file using Vite --}}
    @vite('resources/css/home.css')

    @auth
        <p>Welcome, {{ auth()->user()->email}} ! </p>
    @endauth
    <section class="hero-section">
        <div class="container-fluid px-4 px-lg-5">
            <div class="row align-items-center">

                <!-- Left: Text -->
                <div class="col-12 col-lg-6 hero-content">

                    <!-- Desktop heading -->
                    <h1 class="hero-title desktop-title mt-4">
                        WEAR THE CAMPUS
                    </h1>


                    <p class="hero-description">
                        Hoodies, mugs, tote bags and more, made for students and staff at UTHM. Browse the full range and order online.
                    </p>

                    <a href="products.php" class="btn hero-btn rounded-pill">
                        Shop Now
                    </a>

                </div>

                <!-- Right: Product image -->
                <div class="col-12 col-lg-6">
                    <img src="{{ asset('images/hero-image.png') }}"
                        alt="UTHM Campus Jacket Collection"
                        class="img-fluid">
                </div>

            </div>
        </div>
    </section>

@endsection