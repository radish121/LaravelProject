@extends('layouts.app')

@section('title', 'My orders')

@push('styles')
  @include('partials.shop-styles')
  <style>
    .mo-tabs { display: flex; flex-wrap: wrap; gap: 10px; }
    .mo-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 999px; background: #fff; border: 1px solid #e3e8ef; color: #364457; font-weight: 600; text-decoration: none; transition: .2s; }
    .mo-tab:hover { border-color: #364457; color: #364457; }
    .mo-tab.active { background: #364457; border-color: #364457; color: #fff; }
    .mo-count { min-width: 22px; padding: 0 6px; border-radius: 999px; background: #eef1f5; color: #364457; font-size: .75rem; line-height: 22px; text-align: center; }
    .mo-tab.active .mo-count { background: rgba(255,255,255,.2); color: #fff; }

    .mo-card { --accent: #364457; --tint: #eef1f5; background: #fff; border: 1px solid #e3e8ef; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(15,23,42,.05); transition: transform .2s, box-shadow .2s; }
    .mo-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(15,23,42,.1); }
    .mo-pending   { --accent: #d99100; --tint: #fff5da; }
    .mo-paid      { --accent: #0d6efd; --tint: #e7f0ff; }
    .mo-shipped   { --accent: #0891b2; --tint: #e0f6fb; }
    .mo-completed { --accent: #198754; --tint: #e5f5ec; }

    .mo-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 24px; background: linear-gradient(90deg, var(--tint), #fff 75%); border-left: 5px solid var(--accent); }
    .mo-icon { display: flex; width: 44px; height: 44px; border-radius: 12px; align-items: center; justify-content: center; background: var(--accent); color: #fff; flex-shrink: 0; }
    .mo-status { padding: 6px 14px; border-radius: 999px; background: var(--tint); color: var(--accent); border: 1px solid var(--accent); font-size: .8rem; font-weight: 700; }
    .mo-body { padding: 20px 24px; }
    .mo-item + .mo-item { margin-top: 14px; }
    .mo-thumb { display: flex; align-items: center; justify-content: center; color: #8a94a6; }

    .mo-track { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; padding: 0 24px 20px; }
    .mo-track div { border-top: 5px solid #e3e8ef; padding-top: 6px; border-radius: 3px; font-size: .75rem; color: #8a94a6; }
    .mo-track div.done { border-color: var(--accent); color: #1f2a3c; font-weight: 600; }

    .mo-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 24px; border-top: 1px solid #eef1f5; }
    .mo-btn { display: inline-block; padding: 9px 20px; border-radius: 10px; border: 1px solid #364457; font-weight: 600; text-decoration: none; color: #364457; }
    .mo-btn:hover { background: #364457; color: #fff; }
    .mo-btn.solid { background: #364457; color: #fff; }
    .mo-btn.solid:hover { background: #2a3645; }

    .mo-empty { text-align: center; padding: 56px 24px; }
    .mo-empty i { font-size: 3rem; color: #b6bfcc; }

    @media (prefers-reduced-motion: reduce) { .mo-card { transition: none; } .mo-card:hover { transform: none; } }
  </style>
@endpush

@section('content')
@php
  $tabIcons = ['pending' => 'fa-cart-shopping', 'paid' => 'fa-wallet', 'shipped' => 'fa-truck', 'completed' => 'fa-circle-check'];
  $messages = [
      'pending'   => 'Waiting for payment',
      'paid'      => 'Payment received, preparing your order',
      'shipped'   => 'Your parcel is on the way',
      'completed' => 'Order completed. Enjoy your merch!',
  ];
  // progress bar position: Paid = 1, Shipped = 2, Completed = 3
  $progress = ['pending' => 0, 'paid' => 1, 'shipped' => 2, 'completed' => 3];
@endphp
<div class="container shop py-5">
  <h1>My orders</h1>
  <p class="text-secondary mt-1 mb-4">Track your UTHM merch from checkout to delivery.</p>

  <nav class="mo-tabs mb-4" aria-label="Filter orders by status">
    <a class="mo-tab {{ $current ? '' : 'active' }}" href="{{ route('orders.index') }}">
      <i class="fa-solid fa-layer-group"></i> All <span class="mo-count">{{ $counts['all'] }}</span>
    </a>
    @foreach ($statuses as $s)
      <a class="mo-tab {{ $current === $s ? 'active' : '' }}" href="{{ route('orders.index', ['status' => $s]) }}">
        <i class="fa-solid {{ $tabIcons[$s] }}"></i> {{ ucfirst($s) }} <span class="mo-count">{{ $counts[$s] }}</span>
      </a>
    @endforeach
  </nav>

  <div class="d-flex flex-column gap-4">
    {{-- Cart items that are not checked out yet --}}
    @if ($cartItems->isNotEmpty())
      <div class="mo-card mo-pending">
        <div class="mo-head">
          <div class="d-flex align-items-center gap-3">
            <span class="mo-icon"><i class="fa-solid fa-cart-shopping"></i></span>
            <div>
              <div class="shop-title">Waiting in your cart</div>
              <div class="small text-secondary">Not checked out yet</div>
            </div>
          </div>
          <span class="mo-status">Pending</span>
        </div>
        <div class="mo-body">
          @foreach ($cartItems as $item)
            <div class="mo-item d-flex align-items-center gap-3">
              @if ($item->product->image_url)
                <img src="{{ $item->product->image_url }}" alt="" class="shop-thumb sm">
              @else
                <span class="shop-thumb sm mo-thumb"><i class="fa-solid fa-shirt"></i></span>
              @endif
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $item->product->name }}</div>
                <div class="small text-secondary">Size: {{ $item->size }} &middot; Qty: {{ $item->quantity }}</div>
              </div>
              <span class="fw-semibold text-nowrap">RM {{ number_format($item->product->price * $item->quantity, 2) }}</span>
            </div>
          @endforeach
        </div>
        <div class="mo-foot">
          <div>
            <span class="text-secondary">Cart total</span>
            <span class="fs-5 fw-bold ms-2">RM {{ number_format($cartItems->sum(fn ($i) => $i->product->price * $i->quantity), 2) }}</span>
          </div>
          <a href="{{ route('cart.index') }}" class="mo-btn solid">Go to cart <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
      </div>
    @endif

    {{-- Placed orders --}}
    @foreach ($orders as $order)
      <div class="mo-card mo-{{ $order->status }}">
        <div class="mo-head">
          <div class="d-flex align-items-center gap-3">
            <span class="mo-icon"><i class="fa-solid {{ $tabIcons[$order->status] ?? 'fa-box' }}"></i></span>
            <div>
              <div class="shop-title">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
              <div class="small text-secondary">{{ $order->created_at->format('j M Y') }} &middot; {{ $order->items_sum_quantity ?? 0 }} {{ Str::plural('item', (int) $order->items_sum_quantity) }}</div>
            </div>
          </div>
          <span class="mo-status">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="mo-body">
          @foreach ($order->items->take(3) as $item)
            <div class="mo-item d-flex align-items-center gap-3">
              @if ($item->product?->image_url)
                <img src="{{ $item->product->image_url }}" alt="" class="shop-thumb sm">
              @else
                <span class="shop-thumb sm mo-thumb"><i class="fa-solid fa-shirt"></i></span>
              @endif
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $item->product?->name ?? 'Product no longer available' }}</div>
                <div class="small text-secondary">Size: {{ $item->size ?? '–' }} &middot; Qty: {{ $item->quantity }}</div>
              </div>
              <span class="fw-semibold text-nowrap">RM {{ number_format($item->price * $item->quantity, 2) }}</span>
            </div>
          @endforeach
          @if ($order->items->count() > 3)
            <div class="small text-secondary mt-2">+ {{ $order->items->count() - 3 }} more in this order</div>
          @endif
        </div>

        <div class="mo-track">
          @foreach (['Paid', 'Shipped', 'Completed'] as $i => $label)
            <div class="{{ $i < ($progress[$order->status] ?? 0) ? 'done' : '' }}">{{ $label }}</div>
          @endforeach
        </div>

        <div class="mo-foot">
          <div>
            <div class="small text-secondary">{{ $messages[$order->status] ?? '' }}</div>
            <span class="text-secondary">Order total</span>
            <span class="fs-5 fw-bold ms-2">RM {{ number_format($order->total, 2) }}</span>
          </div>
          <a href="{{ route('orders.show', $order) }}" class="mo-btn">View details</a>
        </div>
      </div>
    @endforeach

    @if ($orders->isEmpty() && $cartItems->isEmpty())
      <div class="shop-card mo-empty">
        <i class="fa-solid fa-box-open"></i>
        <p class="fw-semibold mt-3 mb-3">{{ $current ? 'No ' . $current . ' orders.' : "You haven't placed any orders yet." }}</p>
        <a href="{{ url('/') }}" class="mo-btn solid">Browse the shop</a>
      </div>
    @endif
  </div>

  <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
</div>
@endsection