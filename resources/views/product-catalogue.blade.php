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
        <h2 class="mb-0">{{ $cat === 'All' ? 'All products' : $cat }}</h2>
        <span class="text-secondary">Showing {{ $products->count() }} {{ $products->count() === 1 ? 'item' : 'items' }}</span>
        {{-- <span class="text-secondary">
          Showing {{ $products->count() }} {{ $products->count() === 1 ? 'item' : 'items' }}
          @if ($q !== '') for “{{ $q }}” @endif --}}
        {{-- </span> --}}
        {{-- <a class="" href="{{ route('product.catalogue') }}">Clear filters</a> --}}
        @if ($cat !== 'All' || $q !== '' || $sort !== 'newest')
         <span class="">·</span>
          <a href="{{ route('product.catalogue') }}" class="text-decoration-none" style="font-weight: 600; color: #364457;">
              Clear filters
          </a>
          
        @endif
      </div>
      

      {{-- Phones and desktop --}}
      <div class="d-flex gap-2 d-lg-none">
        <button class="icon-btn" type="button" data-bs-toggle="collapse" data-bs-target="#searchBar"
                aria-expanded="{{ $q !== '' ? 'true' : 'false' }}" aria-controls="searchBar" aria-label="Search">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        </button>
        <button class="icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterSheet"
                aria-controls="filterSheet" aria-label="Filter and sort">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
        </button>
      </div>

      {{-- desktop only --}}
      <form method="get" action="{{ route('product.catalogue') }}" class="d-none d-lg-flex align-items-center gap-2">
        <label for="sortDesktop" class="text-secondary small mb-0">Sort by</label>
        <input type="hidden" name="cat" value="{{ $cat }}">
        <input type="hidden" name="q" value="{{ $q }}">
        <select name="sort" id="sortDesktop" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
          @foreach ($sorts as $value => $label)
            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
          @endforeach
        </select>
        <noscript><button class="btn btn-sm btn-outline-navy" type="submit">Apply</button></noscript>
      </form>
    </div>

    {{-- phones and tablet: search bar that opens under the title --}}
    {{-- <div class="collapse d-lg-none" id="searchBar"> --}}
    <div class="collapse d-lg-none {{ $q !== '' ? 'show' : '' }}" id="searchBar">
      <form method="get" action="#" class="mb-3">
            <div class="input-group">
                <input type="search" name="q" class="form-control"
                      maxlength="50"  value="{{ $q }}"
                      placeholder="Search for products..."
                      aria-label="Search products" >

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
    <div class="d-none d-lg-block mb-4">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <form method="get" action="{{ route('product.catalogue') }}">
            <input type="hidden" name="cat" value="{{ $cat }}">
            <input type="hidden" name="sort" value="{{ $sort }}">
            <div class="input-group">
              <input type="search" name="q" class="form-control" maxlength="50" value="{{ $q }}"
                    placeholder="Search for products..." aria-label="Search products">
              <button class="btn btn-search px-3 py-2 px-3 py-2" type="submit" aria-label="Search">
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
            <a class="pill {{ $cat === 'All' ? 'active' : '' }}"
              href="{{ route('product.catalogue', array_filter(['sort' => $sort !== 'newest' ? $sort : null])) }}"
              @if ($cat === 'All') aria-current="true" @endif>All</a>

              @foreach ($categories as $category)
                <a class="pill {{ $cat === $category->name ? 'active' : '' }}"
                  href="{{ route('product.catalogue', array_filter(['cat'  => $category->name, 'q'    => $q !== '' ? $q : null, 'sort' => $sort !== 'newest' ? $sort : null,])) }}"
                  @if ($cat === $category->name) aria-current="true" @endif>{{ $category->name }}</a>
              @endforeach
          </nav>
        </div>
      </div>
    </div>
    
    @if ($products->isEmpty())
      <div class="text-center py-5 w-100">
          <div class="text-muted">No products available at the moment.</div>
      </div>
    @else
      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
        @foreach ($products as $product)
            <div class="col">
                <a class="card product-card h-100" href="{{ route('products.show', $product) }}">
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                    </div>
                    <div>
                        <div class="h3 card-title pt-3">{{ $product->name }}</div>
                        <div class="text-secondary small mb-2">{{ $product->short_desc }}</div>
                        <span class="price">RM{{ number_format($product->price, 2) }}</span>
                    </div>
                </a>
            </div>
        @endforeach
      </div>
    @endif

    {{-- Phones only: bottom sheet with category and sort --}}
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="filterSheet" aria-labelledby="filterTitle"
        style="height:auto;max-height:85vh">
      <div class="offcanvas-header">
        <h2 class="h5 offcanvas-title" id="filterTitle">Filter and sort</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <form method="GET" action="{{ route('product.catalogue') }}">
          <input type="hidden" name="q" value="{{ $q }}">
          <p class="text-secondary small mb-2">Category</p>
          <div class="d-flex flex-wrap gap-2 mb-4">
              <input class="btn-check" type="radio" name="cat"
                    id="cat-all" value="All" @checked($cat === 'All')>
              <label class="pill" for="cat-all">All</label>

              @foreach ($categories as $category)
                  <input class="btn-check" type="radio" name="cat"
                        id="cat-{{ $category->id }}"
                        value="{{ $category->name }}"
                        @checked($cat === $category->name)>

                  <label class="pill" for="cat-{{ $category->id }}">
                      {{ $category->name }}
                  </label>
              @endforeach
          </div>

          <label for="sortSheet" class="text-secondary small mb-2 d-block">
              Sort by
          </label>

          <select name="sort" id="sortSheet" class="form-select form-select-sm w-auto">
            @foreach ($sorts as $value => $label)
              <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
            @endforeach
          </select>

          <button class="btn btn-brand w-100 mt-4" type="submit"
                  data-bs-dismiss="offcanvas">
              Show results
          </button>
        </form>
      </div>
    </div>
  </div>

  

@endsection