@extends('layouts.app')

@section('title', 'Order #' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@push('styles')
  @include('partials.shop-styles')
  <style>
    .track { display: flex; }
    .step { flex: 1; text-align: center; position: relative; color: #8a94a6; font-size: .875rem; }
    .step i { display: flex; width: 36px; height: 36px; margin: 0 auto 8px; border-radius: 50%; align-items: center; justify-content: center; background: #e3e8f0; position: relative; z-index: 1; }
    .step + .step::before { content: ''; position: absolute; top: 17px; right: 50%; width: 100%; height: 3px; background: #e3e8f0; }
    .step.done { color: #1f2a3c; font-weight: 600; }
    .step.done i, .step.done::before { background: #364457; color: #fff; }
  </style>
@endpush

@section('content')
@php
  $steps = ['pending' => ['Placed', 'fa-receipt'], 'paid' => ['Paid', 'fa-wallet'], 'shipped' => ['Shipped', 'fa-truck'], 'completed' => ['Completed', 'fa-check']];
  $current = (int) array_search($order->status, array_keys($steps));
  $methods = ['fpx' => 'FPX Online Banking', 'e_wallet' => 'E-Wallet', 'card' => 'Credit / Debit Card', 'cod' => 'Cash on Delivery'];
@endphp
<div class="container shop py-5">
  <a href="{{ route('orders.index') }}" class="shop-link small">&larr; Back to my orders</a>
  <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
    <h1>Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
    @include('orders._status', ['status' => $order->status])
  </div>
  <p class="text-secondary mt-1">Placed on {{ $order->created_at->format('j F Y, g:i A') }}</p>

  <div class="shop-card track mb-4">
    @foreach (array_values($steps) as $i => [$label, $icon])
      <div class="step {{ $i <= $current ? 'done' : '' }}"><i class="fa-solid {{ $icon }}"></i>{{ $label }}</div>
    @endforeach
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8">
      <div class="shop-card">
        <div class="shop-title mb-4">Items</div>
        @foreach ($order->items as $item)
          <div class="shop-row d-flex gap-3">
            @if ($item->product?->image_url)
              <img src="{{ $item->product->image_url }}" alt="" class="shop-thumb">
            @endif
            <div class="flex-grow-1">
              @if ($item->product)
                <a href="{{ route('products.show', $item->product) }}" class="shop-link">{{ $item->product->name }}</a>
              @else
                <span class="fw-semibold">Product no longer available</span>
              @endif
              <div class="small text-secondary">Size: {{ $item->size ?? '–' }}</div>
              <div class="small text-secondary">RM {{ number_format($item->price, 2) }} &times; {{ $item->quantity }}</div>
              @if ($item->product && $order->status === 'completed')
                @php
                  $review = $item->product->reviews()->where('user_id', auth()->id())->where('order_id', $order->id)->first();
                @endphp
                <a class="small" href="{{ $review ? route('reviews.edit', [$item->product, $review]) : route('reviews.create', ['product' => $item->product->id, 'order' => $order->id]) }}">
                  {{ $review ? 'Update review' : 'Write a review' }}
                </a>
              @endif
            </div>
            <span class="fw-bold text-nowrap">RM {{ number_format($item->price * $item->quantity, 2) }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <div class="col-lg-4">
      <div class="shop-card">
        <div class="shop-title mb-3">Payment Summary</div>
        <div class="shop-line"><span>Subtotal</span><span>RM {{ number_format($order->total - $order->shipping_fee, 2) }}</span></div>
        <div class="shop-line"><span>Shipping Fee</span><span>RM {{ number_format($order->shipping_fee, 2) }}</span></div>
        <div class="shop-total mb-3"><span>Total</span><span>RM {{ number_format($order->total, 2) }}</span></div>
        <div class="small text-secondary">Method: {{ $methods[$order->payment_method] ?? '–' }}</div>
      </div>

      <div class="shop-card mt-4">
        <div class="shop-title mb-3">Shipping Details</div>
        <div class="fw-semibold">{{ $order->shipping_name }}</div>
        <div class="text-secondary" style="white-space: pre-line;">{{ $order->shipping_phone }}</div>
        <div class="text-secondary" style="white-space: pre-line;">{{ $order->shipping_address }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
