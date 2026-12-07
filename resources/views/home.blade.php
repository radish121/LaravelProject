@extends('layouts.app')

@section('title', 'Home - UTHM MerchHub')

@push('styles')
  @vite('resources/css/home.css')
@endpush

@section('content')

    {{-- Include the home.css file using Vite --}}
    {{-- @vite('resources/css/home.css') --}}
    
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

                    <a href="{{ route('product.catalogue')}}" class="btn hero-btn rounded-pill">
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

     <!-- New This Semester Section -->
    <section class="new-semester-section py-5">
        <div class="container-fluid px-4 px-lg-5">

            <!-- Section Heading -->
            <div class="text-center mb-4">
                <h2 class="section-title">NEW ARRIVALS</h2>
            </div>

            <!-- Product Grid -->
            <div class="row g-3">

                <!-- Product 1 -->
               @forelse($products as $product)
                    <div class="col-6 col-md-3">
                        {{-- <a href="{{ route('product.show', ['id' => $product->id]) }}" class="product-link"> --}}
                        <a href="#" class="product-link">
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                </div>

                                <div class="product-info">
                                    <h6>{{ $product->name }}</h6>
                                    <div class="product-price">
                                        RM{{ $product->price }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No products available at the moment.</p>
                    </div>
                @endforelse
            
                

            </div>

            <!-- View All Button -->
            <div class="text-center mt-4">
                <a href="{{ route('product.catalogue')}}" class="btn view-all-btn rounded-pill">
                    View All
                </a>
            </div>

        </div>
    </section>
@endsection