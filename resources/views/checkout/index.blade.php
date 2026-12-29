@extends('layouts.app')

@section('title', 'Checkout - UTHM MerchHub')

@push('styles')
  @include('partials.shop-styles')
  <style>
    .shop .form-control { border-radius: 12px; padding: 10px 14px; }
    .pay { display: flex; align-items: center; gap: 14px; border: 1px solid #d8dee8; border-radius: 12px; padding: 15px 18px; font-weight: 600; cursor: pointer; }
    .btn-check:checked + .pay { border: 2px solid #364457; background: #eef4ff; padding: 14px 17px; }
    .btn-check:focus-visible + .pay { outline: 3px solid #9ec5fe; }
  </style>
@endpush

@section('content')
<div class="container shop py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Checkout</h1>
    <a href="{{ route('cart.index') }}" class="shop-link">&larr; Back to Cart</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
  @endif

  <div class="row g-4 align-items-start">
    <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="col-lg-7">
      @csrf
      <div class="shop-card mb-4">
        <div class="shop-title mb-3"><i class="fa-solid fa-truck me-2"></i>Shipping Details</div>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="shipping_name" class="form-label">Recipient Name</label>
            <input type="text" id="shipping_name" name="shipping_name" class="form-control" required maxlength="100" value="{{ old('shipping_name') }}">
          </div>
          <div class="col-md-6">
            <label for="shipping_phone" class="form-label">Phone Number</label>
            <input type="tel" id="shipping_phone" name="shipping_phone" class="form-control" required maxlength="20" placeholder="e.g. 012-3456789" value="{{ old('shipping_phone') }}">
          </div>
          <div class="col-12">
            <label for="shipping_address" class="form-label">Shipping Address</label>
            <textarea id="shipping_address" name="shipping_address" rows="3" class="form-control" required maxlength="500">{{ old('shipping_address') }}</textarea>
            <div class="d-flex justify-content-end mt-2">
              <button type="button" id="use-profile" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                data-name="{{ $user->name }}" data-phone="{{ $user->phone }}" data-address="{{ $user->address }}"
                @disabled(! $user->name && ! $user->phone && ! $user->address)>
                <i class="fa-solid fa-user me-1"></i>Use profile details
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="shop-card">
        <div class="shop-title mb-4"><i class="fa-solid fa-wallet me-2"></i>Payment Method</div>
        <div class="row g-3">
          @foreach ([
            'fpx' => ['FPX Online Banking', 'fa-building-columns'],
            'e_wallet' => ['E-Wallet', 'fa-mobile-screen-button'],
            'card' => ['Credit / Debit Card', 'fa-credit-card'],
          ] as $value => [$label, $icon])
            <div class="col-md-6">
              <input type="radio" class="btn-check" name="payment_method" id="pay-{{ $value }}" value="{{ $value }}" @checked(old('payment_method', 'fpx') === $value)>
              <label class="pay" for="pay-{{ $value }}"><i class="fa-solid {{ $icon }} fa-lg"></i>{{ $label }}</label>
            </div>
          @endforeach
        </div>
      </div>
    </form>

    <div class="col-lg-5">
      <div class="shop-card">
        <div class="shop-title mb-3">Order Summary</div>
        @foreach ($items as $item)
          <div class="d-flex align-items-center gap-3 py-3 border-bottom">
            <img src="{{ $item['product']->image_url }}" alt="" class="shop-thumb sm">
            <div class="flex-grow-1">
              <div class="fw-semibold">{{ $item['product']->name }}</div>
              <small class="text-secondary">Size: {{ $item['size'] }} &times; {{ $item['quantity'] }}</small>
            </div>
            <span class="fw-semibold text-nowrap">RM {{ number_format($item['line_total'], 2) }}</span>
          </div>
        @endforeach
        <div class="shop-line mt-3"><span>Subtotal</span><span>RM {{ number_format($subtotal, 2) }}</span></div>
        <div class="shop-line"><span>Shipping Fee</span><span>RM {{ number_format($shippingFee, 2) }}</span></div>
        <div class="shop-total mb-4"><span>Total</span><span>RM {{ number_format($total, 2) }}</span></div>
        <button type="submit" form="checkout-form" class="shop-btn">Place Order (RM {{ number_format($total, 2) }})</button>
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('use-profile').addEventListener('click', function () {
    ['name', 'phone', 'address'].forEach((field) => {
      if (this.dataset[field]) {
        document.getElementById('shipping_' + field).value = this.dataset[field];
      }
    });
  });
</script>
@endsection
