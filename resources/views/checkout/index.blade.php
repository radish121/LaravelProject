@extends('layouts.app')

@section('title', 'Checkout - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
      <h2 class="mb-0">Checkout</h2>
      <a href="{{ route('cart.index') }}" class="text-decoration-none fw-semibold" style="color: #364457;">
        Back to Cart
      </a>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-4">
      <div class="col-lg-8">

        <form action="{{ route('checkout.store') }}" method="POST" class="card p-4" style="border: 1px solid #e5e7eb;">
          @csrf

          <h5 class="mb-3">Shipping & Payment Details</h5>

          <div class="mb-3">
            <label for="shipping_name" class="form-label">Recipient Name</label>
            <input type="text" id="shipping_name" name="shipping_name" value="{{ old('shipping_name', $user->name ?? '') }}"
                   required placeholder="e.g. Faris Aiman"
                   class="form-control">
          </div>

          <div class="mb-3">
            <label for="shipping_phone" class="form-label">Phone Number</label>
            <input type="tel" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', $user->phone ?? '') }}" required
                  maxlength="20" inputmode="tel" autocomplete="tel" placeholder="e.g. 012-3456789"
                  class="form-control @error('shipping_phone') is-invalid @enderror">
            @error('shipping_phone')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="shipping_address" class="form-label">Shipping Address</label>
            <textarea id="shipping_address" name="shipping_address" rows="2" required maxlength="500" placeholder="e.g. Taman bunga"
                      class="form-control">{{ old('shipping_address', $user->address ?? '') }}</textarea>
            <div class="form-text">Your details will be saved to your profile for next time.</div>
          </div>

          <div class="mb-4">
            <label for="payment_method" class="form-label">Payment Method</label>
            <select id="payment_method" name="payment_method" class="form-select">
              <option value="fpx" @selected(old('payment_method') === 'fpx')>FPX Online Banking</option>
              <option value="e_wallet" @selected(old('payment_method') === 'e_wallet')>E-Wallet</option>
              <option value="card" @selected(old('payment_method') === 'card')>Credit / Debit Card</option>
              <option value="cod" @selected(old('payment_method') === 'cod')>Cash on Delivery</option>
            </select>
          </div>

          <button type="submit" class="btn btn-dark btn-md w-100">
            Place Order (RM {{ number_format($total, 2) }})
          </button>
        </form>
      </div>

      <div class="col-lg-4">
        <div class="card p-4" style="border: 1px solid #e5e7eb;">
          <h5 class="mb-3">Order Summary</h5>

          <div class="list-group list-group-flush mb-3">
            @foreach ($items as $item)
              <div class="list-group-item px-0 d-flex justify-content-between gap-2">
                <div>
                  <div class="fw-semibold">{{ $item['product']->name }}</div>
                  <small class="text-secondary">Size: {{ $item['size'] }} × {{ $item['quantity'] }}</small>
                </div>
                <span class="fw-semibold">RM {{ number_format($item['line_total'], 2) }}</span>
              </div>
            @endforeach
          </div>

          <div class="d-flex justify-content-between small text-secondary mb-1">
            <span>Subtotal</span>
            <span>RM {{ number_format($subtotal, 2) }}</span>
          </div>
          <div class="d-flex justify-content-between small text-secondary mb-3">
            <span>Shipping Fee</span>
            <span>RM {{ number_format($shippingFee, 2) }}</span>
          </div>
          <div class="d-flex justify-content-between fw-bold fs-6 pt-2 border-top">
            <span>Total</span>
            <span>RM {{ number_format($total, 2) }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
