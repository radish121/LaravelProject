@extends('layouts.app')

@section('title', 'Product Catalogue')


@push('styles')
  @vite('resources/css/products.css')
@endpush

@section('content')

   <!-- Title and count. Phones: icon buttons. Tablet and desktop: sort dropdown -->
  <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h1 class="h2 mb-0">All products</h1>
      <span class="text-secondary">Showing 8 items</span>
    </div>

    <!-- Phones only -->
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

    <!-- Tablet and desktop only -->
    <form method="get" action="products.html" class="d-none d-md-flex align-items-center gap-2">
      <label for="sortDesktop" class="text-secondary small mb-0">Sort by</label>
      <select name="sort" id="sortDesktop" class="form-select form-select-sm w-auto">
        <option value="newest" selected>Newest</option>
        <option value="price_asc">Price, low to high</option>
        <option value="price_desc">Price, high to low</option>
        <option value="name">Name, A to Z</option>
      </select>
    </form>
  </div>

  <!-- Phones only: search bar that opens under the title -->
  <div class="collapse d-md-none" id="searchBar">
    <form method="get" action="products.html" class="mb-3">
      <div class="input-group">
        <input type="search" name="q" class="form-control" maxlength="50"
               placeholder="Search for products..." aria-label="Search products">
        <button class="btn btn-outline-navy px-3 py-2" type="submit" aria-label="Search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
      </div>
    </form>
  </div>

  <!-- Tablet and desktop only: search and category pills in one row -->
  <div class="d-none d-md-block mb-4">
    <div class="row g-3 align-items-center">
      <div class="col-md-4">
        <form method="get" action="products.html">
          <div class="input-group">
            <input type="search" name="q" class="form-control" maxlength="50"
                   placeholder="Search for products..." aria-label="Search products">
            <button class="btn btn-outline-navy px-3 py-2" type="submit" aria-label="Search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
          </div>
        </form>
      </div>
      <div class="col-md-8">
        <nav class="pill-row justify-content-md-end" aria-label="Categories">
          <a class="pill active" href="products.html" aria-current="true">All</a>
          <a class="pill" href="products.html">Stationery</a>
          <a class="pill" href="products.html">Apparel</a>
          <a class="pill" href="products.html">Drinkware</a>
          <a class="pill" href="products.html">Bags</a>
          <a class="pill" href="products.html">Accessories</a>
        </nav>
      </div>
    </div>
  </div>

  <!-- PRODUCT GRID (dummy data). Each .col is one product card. -->
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">

      <div class="col">
        <a class="card product-card h-100" href="product.html">
          <div class="ratio ratio-1x1 bg-tint">
            <!-- REPLACE image: assets/images/hoodie.jpg -->
            <img src="assets/images/placeholder.svg" class="product-img" alt="Batu Pahat Hoodie" loading="lazy">
          </div>
          <div class="card-body">
            <h3 class="h6 card-title">Batu Pahat Hoodie</h3>
            <p class="card-text text-secondary small mb-2">Heavy fleece</p>
            <span class="price">RM 89.00</span>
          </div>
        </a>
      </div>

      <div class="col">
        <a class="card product-card h-100" href="product.html">
          <div class="ratio ratio-1x1 bg-tint">
            <!-- REPLACE image: assets/images/tee.jpg -->
            <img src="assets/images/placeholder.svg" class="product-img" alt="Campus Crest Tee" loading="lazy">
          </div>
          <div class="card-body">
            <h3 class="h6 card-title">Campus Crest Tee</h3>
            <p class="card-text text-secondary small mb-2">100% cotton</p>
            <span class="price">RM 39.00</span>
          </div>
        </a>
      </div>

      <div class="col">
        <a class="card product-card h-100" href="product.html">
          <div class="ratio ratio-1x1 bg-tint">
            <!-- REPLACE image: assets/images/mug.jpg -->
            <img src="assets/images/placeholder.svg" class="product-img" alt="Ceramic Mug" loading="lazy">
          </div>
          <div class="card-body">
            <h3 class="h6 card-title">Ceramic Mug</h3>
            <p class="card-text text-secondary small mb-2">350 ml</p>
            <span class="price">RM 18.00</span>
          </div>
        </a>
      </div>

      <div class="col">
        <a class="card product-card h-100" href="product.html">
          <div class="ratio ratio-1x1 bg-tint">
            <!-- REPLACE image: assets/images/tote.jpg -->
            <img src="assets/images/placeholder.svg" class="product-img" alt="Canvas Tote" loading="lazy">
          </div>
          <div class="card-body">
            <h3 class="h6 card-title">Canvas Tote</h3>
            <p class="card-text text-secondary small mb-2">Fits a laptop</p>
            <span class="price">RM 25.00</span>
          </div>
        </a>
      </div>

      

  </div>

  <!-- Phones only: bottom sheet with category and sort -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="filterSheet" aria-labelledby="filterTitle"
     style="height:auto;max-height:85vh">
  <div class="offcanvas-header">
    <h2 class="h5 offcanvas-title" id="filterTitle">Filter and sort</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form method="get" action="products.html">
      <p class="text-secondary small mb-2">Category</p>
      <div class="d-flex flex-wrap gap-2 mb-4">
        <input class="btn-check" type="radio" name="cat" id="cat-all" value="All" checked>
        <label class="pill" for="cat-all">All</label>
        <input class="btn-check" type="radio" name="cat" id="cat-stationery" value="Stationery">
        <label class="pill" for="cat-stationery">Stationery</label>
        <input class="btn-check" type="radio" name="cat" id="cat-apparel" value="Apparel">
        <label class="pill" for="cat-apparel">Apparel</label>
        <input class="btn-check" type="radio" name="cat" id="cat-drinkware" value="Drinkware">
        <label class="pill" for="cat-drinkware">Drinkware</label>
        <input class="btn-check" type="radio" name="cat" id="cat-bags" value="Bags">
        <label class="pill" for="cat-bags">Bags</label>
        <input class="btn-check" type="radio" name="cat" id="cat-accessories" value="Accessories">
        <label class="pill" for="cat-accessories">Accessories</label>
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

@endsection