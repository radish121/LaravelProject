@extends('layouts.app')

@section('title', 'Order #' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@push('styles')
<style>
  .pd-btn-navy {
    --bs-btn-color:#fff; --bs-btn-bg:#364457; --bs-btn-border-color:#364457;
    --bs-btn-hover-color:#fff; --bs-btn-hover-bg:#2a3645; --bs-btn-hover-border-color:#2a3645;
    --bs-btn-active-color:#fff; --bs-btn-active-bg:#2a3645; --bs-btn-active-border-color:#2a3645;
    --bs-btn-disabled-color:#fff; --bs-btn-disabled-bg:#364457; --bs-btn-disabled-border-color:#364457;
  }
  .pd-btn-outline-navy {
    --bs-btn-color:#364457; --bs-btn-border-color:#364457;
    --bs-btn-hover-color:#fff; --bs-btn-hover-bg:#364457; --bs-btn-hover-border-color:#364457;
    --bs-btn-active-color:#fff; --bs-btn-active-bg:#364457; --bs-btn-active-border-color:#364457;
    --bs-btn-disabled-color:#adb5bd; --bs-btn-disabled-border-color:#dee2e6;
  }
  .pd-pills .nav-link { color:#364457; }
  .pd-pills .nav-link.active { background:#364457; color:#fff; }
  .pd-link { color:#364457; font-weight:600; }
</style>
@endpush


@section('content')
<div class="container py-5" style="max-width: 56rem;">

    <a href="{{ route('orders.index') }}" class="small text-decoration-none">&larr; Back to my orders</a>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
        <h1 class="h3 mb-0">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
        @include('orders._status', ['status' => $order->status])
    </div>
    <p class="text-muted small mt-1">Placed on {{ $order->created_at->format('j F Y, g:i A') }}</p>

    <div class="table-responsive mt-4">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Size</th>
                    <th class="text-end">Price</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($item->product?->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="" class="rounded"
                                         style="width: 48px; height: 48px; object-fit: cover;">
                                @endif
                                <div>
                                    {{-- product_name is the saved copy, so it still shows if the product was deleted --}}
                                    @if ($item->product)
                                        <a href="{{ route('products.show', $item->product) }}" class="fw-semibold text-decoration-none">{{ $item->product_name }}</a>
                                        @if ($order->status === 'completed')
                                            @php
                                                $review = $item->product->reviews()
                                                    ->where('user_id', auth()->id())
                                                    ->where('order_id', $order->id)
                                                    ->first();
                                            @endphp

                                            @if ($review)
                                                <a href="{{ route('reviews.edit', [$item->product, $review]) }}"
                                                class="d-block small">
                                                    Update review
                                                </a>
                                            @else
                                                <a href="{{ route('reviews.create', ['product' => $item->product->id, 'order' => $order->id]) }}"
                                                class="d-block small">
                                                    Write a review
                                                </a>
                                            @endif
                                        @endif
                                    @else
                                        <span class="fw-semibold">{{ $item->product_name }}</span>
                                        <span class="d-block small text-muted">No longer available</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->size ?? '–' }}</td>
                        <td class="text-end">RM {{ number_format($item->price, 2) }}</td>
                        <td class="text-end">{{ $item->quantity }}</td>
                        <td class="text-end">RM {{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th class="text-end">RM {{ number_format($order->total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    @if ($order->shipping_name || $order->shipping_phone || $order->shipping_address)
        <h2 class="h6 mt-4">Shipping details</h2>

        @if ($order->shipping_name)
            <p class="mb-1">{{ $order->shipping_name }}</p>
        @endif

        @if ($order->shipping_phone)
            <p class="mb-1">{{ $order->shipping_phone }}</p>
        @endif

        @if ($order->shipping_address)
            <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $order->shipping_address }}</p>
        @endif
    @endif
</div>
@endsection
