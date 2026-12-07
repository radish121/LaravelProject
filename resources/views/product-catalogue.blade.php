@extends('layouts.app')

@section('title', 'Products - UTHM MerchHub')

{{-- Loads in the <head>. Add @stack('styles') inside <head> in layouts/app.blade.php --}}
@push('styles')
  @vite('resources/css/product-catalogue.css')
@endpush

@section('content')

  <div class="container py-5 px-4">
    {{-- Title and count. Phones: icon buttons. Tablet and desktop: sort dropdown --}}
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="mb-0">All products</h2>
        <span class="text-secondary">Showing 8 items</span>
      </div>

      {{-- Phones only --}}
      <div class="d-flex gap-2 d-md-none">
        <button class="icon-btn" type="button" data-bs-toggle="collapse" data-bs-target="#searchBar"
                aria-expanded="false" aria-controls="searchBar" aria-label="Search">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        </button>
        <button class="icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterSheet"
                aria-controls="filterSheet" aria-label="Filter and sort">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
        </button>
      </div>

      {{-- Tablet and desktop only --}}
      <form method="get" action="#" class="d-none d-md-flex align-items-center gap-2">
        <label for="sortDesktop" class="text-secondary small mb-0">Sort by</label>
        <select name="sort" id="sortDesktop" class="form-select form-select-sm w-auto">
          <option value="newest" selected>Newest</option>
          <option value="price_asc">Price, low to high</option>
          <option value="price_desc">Price, high to low</option>
          <option value="name">Name, A to Z</option>
        </select>
      </form>
    </div>

    {{-- phones and tablet: search bar that opens under the title --}}
    <div class="collapse d-md-none" id="searchBar">
      <form method="get" action="#" class="mb-3">
            <div class="input-group">
                <input type="search" name="q" class="form-control"
                      maxlength="50"
                      placeholder="Search for products..."
                      aria-label="Search products">

                <button class="btn btn-search px-3 py-2"
                        type="submit" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="#000000" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- desktop: search and category pills in one row --}}
    <div class="d-none d-md-block mb-4">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <form method="get" action="#">
            <div class="input-group">
                <input type="search" name="q" class="form-control"
                      maxlength="50"
                      placeholder="Search for products..."
                      aria-label="Search products">

                <button class="btn btn-search px-3 py-2"
                        type="submit" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="#000000" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
            </div>
        </form>
        </div>
        <div class="col-md-8">
          <nav class="pill-row justify-content-md-end" aria-label="Categories">
          <a class="pill active" href="#" aria-current="true">All</a>
          <a class="pill" href="#">Stationery</a>
          <a class="pill" href="#">Apparel</a>
          <a class="pill" href="#">Drinkware</a>
          <a class="pill" href="#">Bags</a>
          <a class="pill" href="#">Accessories</a>
          </nav>
        </div>
      </div>
    </div>

    {{-- PRODUCT GRID (dummy data). Each .col is one product card. --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">

      <div class="col">
        <a class="card product-card h-100" href="#">
          <div class="product-image">
            {{-- REPLACE image: public/images/products/hoodie.jpg --}}
            <img src="{{ asset('images/placeholder.svg') }}"  alt="Batu Pahat Hoodie" loading="lazy">
          </div>
          <div>
            <h3 class="card-title pt-3">Batu Pahat Hoodie</h3>
            <p class="card-text text-secondary small mb-2">Heavy fleece</p>
            <span class="price">RM 89.00</span>
          </div>
        </a>
      </div>

      

      <div class="col">
        <a class="card product-card h-100" href="#">
          {{-- <div class="product-image">
              <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
          </div> --}}
          <div class="product-image">
            {{-- REPLACE image: public/images/products/tumbler.jpg --}}
            <img src="{{ asset('images/placeholder.svg') }}" alt="Steel Tumbler" loading="lazy">
          </div>
          <div>
            <h3 class="card-title pt-3">Steel Tumbler</h3>
            <p class="card-text text-secondary small mb-2">Keeps drinks cold</p>
            <span class="price">RM 45.00</span>
          </div>
        </a>
      </div>

      <div class="col">
        <a class="card product-card h-100" href="#">
          <div class="product-image">
            {{-- REPLACE image: public/images/products/notebook.jpg --}}
            <img src="{{ asset('images/placeholder.svg') }}" alt="A5 Notebook" loading="lazy">
          </div>
          <div>
            <h3 class="card-title pt-3">A5 Notebook</h3>
            <p class="card-text text-secondary small mb-2">80 pages</p>
            <span class="price">RM 12.00</span>
          </div>
        </a>
      </div>

      <div class="col">
        <a class="card product-card h-100" href="#">
          <div class="product-image">
            {{-- REPLACE image: public/images/products/towel.jpg --}}
            <img src="{{ asset('images/placeholder.svg') }}" alt="Campus Towel" loading="lazy">
          </div>
          <div>
            <h3 class="card-title pt-3">Campus Towel</h3>
            <p class="card-text text-secondary small mb-2">Quick dry</p>
            <span class="price">RM 22.00</span>
          </div>
        </a>
      </div>

    </div>

    {{-- Phones only: bottom sheet with category and sort --}}
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="filterSheet" aria-labelledby="filterTitle"
        style="height:auto;max-height:85vh">
      <div class="offcanvas-header">
        <h2 class="h5 offcanvas-title" id="filterTitle">Filter and sort</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <form method="get" action="#">
          <p class="text-secondary small mb-2">Category</p>
          <div class="d-flex flex-wrap gap-2 mb-4">
          <input class="btn-check" type="radio" name="cat" id="cat-0" value="All" checked>
          <label class="pill" for="cat-0">All</label>
          <input class="btn-check" type="radio" name="cat" id="cat-1" value="Stationery">
          <label class="pill" for="cat-1">Stationery</label>
          <input class="btn-check" type="radio" name="cat" id="cat-2" value="Apparel">
          <label class="pill" for="cat-2">Apparel</label>
          <input class="btn-check" type="radio" name="cat" id="cat-3" value="Drinkware">
          <label class="pill" for="cat-3">Drinkware</label>
          <input class="btn-check" type="radio" name="cat" id="cat-4" value="Bags">
          <label class="pill" for="cat-4">Bags</label>
          <input class="btn-check" type="radio" name="cat" id="cat-5" value="Accessories">
          <label class="pill" for="cat-5">Accessories</label>
          </div>

          <label for="sortSheet" class="text-secondary small mb-2 d-block">Sort by</label>
          <select name="sort" id="sortSheet" class="form-select form-select-sm w-auto">
            <option value="newest" selected>Newest</option>
          <option value="price_asc">Price, low to high</option>
          <option value="price_desc">Price, high to low</option>
          <option value="name">Name, A to Z</option>
          </select>

          <button class="btn btn-brand w-100 mt-4" type="submit">Show results</button>
        </form>
      </div>
    </div>
  </div>

  

@endsection