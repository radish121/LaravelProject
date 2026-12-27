@extends('layouts.app')

@section('title', 'Shopping Cart - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
      <h2 class="mb-0">Shopping Cart</h2>
      <a href="{{ route('product.catalogue') }}" class="text-decoration-none fw-semibold" style="color: #364457;">
        Continue Shopping
      </a>
    </div>

    {{-- @if (session('success'))
      <div class="alert alert-success" role="alert">
        {{ session('success') }}
      </div>
    @endif --}}

        @if (session('warning'))
      <div class="alert alert-warning" role="alert">
        {{ session('warning') }}
      </div>
    @endif


    @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (empty($items))
      <div class="card text-center py-5 px-3" style="border: 1px solid #e5e7eb;">
        <p class="text-secondary mb-3">Your shopping cart is currently empty.</p>
        <div>
          <a href="{{ route('product.catalogue') }}" style="padding: 0.65rem 4rem;" class="btn btn-dark rounded-pill">
              Browse Products
          </a>
        </div>
      </div>
    @else
      <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="py-3 px-4">Product</th>
                <th class="py-3 px-3">Size</th>
                <th class="py-3 px-3">Price</th>
                <th class="py-3 px-3 text-center">Quantity</th>
                <th class="py-3 px-3">Total</th>
                <th class="py-3 px-4 text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($items as $item)
                <tr>
                  <td class="py-3 px-4">
                    <div class="d-flex align-items-center gap-3">
                      @if ($item['product']->image_url)
                        <img src="{{ $item['product']->image_url }}"
                             alt="{{ $item['product']->name }}"
                             class="rounded border"
                             style="width: 56px; height: 56px; object-fit: cover;">
                      @endif
                      <a href="{{ route('products.show', $item['product']) }}"
                         class="fw-semibold text-dark text-decoration-none">
                        {{ $item['product']->name }}
                      </a>
                    </div>
                  </td>
                  <td class="py-3 px-3">{{ $item['size'] }}</td>
                  <td class="py-3 px-3">RM {{ number_format($item['unit_price'], 2) }}</td>
                  <td class="py-3 px-3">
                    <form action="{{ route('cart.update', $item['key']) }}" method="POST"
                          class="d-flex align-items-center justify-content-center gap-2">
                      @csrf
                      @method('PATCH')

                      <button type="submit"name="quantity" value="{{ $item['quantity'] - 1 }}"  class="btn btn-sm btn-outline-secondary"
                              style="width: 32px; height: 32px;" aria-label="Decrease quantity">
                        -
                      </button>
                      <span class="text-center" style="min-width: 24px;">{{ $item['quantity'] }}</span>
                      <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="btn btn-sm btn-outline-secondary"
                              style="width: 32px; height: 32px;" aria-label="Increase quantity" @disabled($item['quantity'] >= min($item['max_stock'] ?? 99, 99))>
                        +
                      </button>
                    </form>
                  </td>
                  <td class="py-3 px-3 fw-semibold">RM {{ number_format($item['line_total'], 2) }}</td>
                  <td class="py-3 px-4 text-end">
                    <form action="{{ route('cart.destroy', $item['key']) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0">
                        Remove
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 bg-light px-4 py-3 border-top">
          <div class="fs-6">
            Subtotal: <strong class="fs-5">RM {{ number_format($subtotal, 2) }}</strong>
          </div>
          <div class="d-flex gap-2">
            @auth
              <a href="{{ route('checkout.index') }}" class="btn btn-dark px-4">
                Proceed to Checkout
              </a>
            @else
              <a href="{{ route('login') }}" class="btn btn-dark px-4">
                Log in to Checkout
              </a>
            @endauth
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection
