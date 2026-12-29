@extends('layouts.app')

@section('title', 'Shopping Cart - UTHM MerchHub')

@push('styles')
  @include('partials.shop-styles')
  <style>
    .qty { display: inline-flex; align-items: center; border: 1px solid #d8dee8; border-radius: 999px; }
    .qty button { background: none; border: 0; width: 36px; height: 36px; font-weight: 600; }
    .qty button:disabled { opacity: .3; }
    .qty span { min-width: 32px; text-align: center; font-weight: 600; }
  </style>
@endpush

@section('content')
<div class="container shop py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Shopping Cart</h1>
    <a href="{{ route('product.catalogue') }}" class="shop-link">&larr; Continue Shopping</a>
  </div>

  @if (session('warning'))
    <div class="alert alert-warning">{{ session('warning') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
  @endif

  @if (empty($items))
    <div class="shop-card text-center py-5">
      <p class="text-secondary">Your shopping cart is currently empty.</p>
      <a href="{{ route('product.catalogue') }}" class="shop-btn d-inline-block w-auto px-4">Browse Products</a>
    </div>
  @else
    @php
      $shippingFee = \App\Http\Controllers\CheckoutController::SHIPPING_FEE;
      $count = array_sum(array_column($items, 'quantity'));
    @endphp
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <div class="shop-card">
          @foreach ($items as $item)
            <div class="shop-row d-flex gap-3">
              <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="shop-thumb">
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between gap-2">
                  <a href="{{ route('products.show', $item['product']) }}" class="shop-link">{{ $item['product']->name }}</a>
                  <span class="fw-bold text-nowrap">RM {{ number_format($item['line_total'], 2) }}</span>
                </div>
                <div class="small text-secondary">Size: {{ $item['size'] }}</div>
                <div class="small text-secondary">RM {{ number_format($item['unit_price'], 2) }} each</div>
                @if ($item['max_stock'] !== null && $item['max_stock'] <= 5)
                  <div class="small mt-1" style="color:#a86008;">Only {{ $item['max_stock'] }} left</div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-3">
                  <form action="{{ route('cart.update', $item['key']) }}" method="POST" class="qty">
                    @csrf @method('PATCH')
                    <button name="quantity" value="{{ $item['quantity'] - 1 }}" aria-label="Decrease quantity" @disabled($item['quantity'] <= 1)>&minus;</button>
                    <span>{{ $item['quantity'] }}</span>
                    <button name="quantity" value="{{ $item['quantity'] + 1 }}" aria-label="Increase quantity" @disabled($item['quantity'] >= min($item['max_stock'] ?? 99, 99))>+</button>
                  </form>
                  <form action="{{ route('cart.destroy', $item['key']) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-link text-danger text-decoration-none p-0"><i class="bi bi-trash"></i> Remove</button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="col-lg-4">
        <div class="shop-card">
          <div class="shop-title mb-3">Order Summary</div>
          <div class="shop-line"><span>Subtotal ({{ $count }} {{ $count === 1 ? 'item' : 'items' }})</span><span>RM {{ number_format($subtotal, 2) }}</span></div>
          <div class="shop-line"><span>Shipping Fee</span><span>RM {{ number_format($shippingFee, 2) }}</span></div>
          <div class="shop-total mb-4"><span>Total</span><span>RM {{ number_format($subtotal + $shippingFee, 2) }}</span></div>
          @auth
            <a href="{{ route('checkout.index') }}" class="shop-btn">Proceed to Checkout</a>
          @else
            <a href="{{ route('login') }}" class="shop-btn">Log in to Checkout</a>
          @endauth
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
