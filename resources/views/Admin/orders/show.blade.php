@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Order #{{ $order->id }}</h2>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to orders</a>
    </div>

    @error('status')
      <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="table-responsive">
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
                  <td>{{ $item->product->name ?? 'Deleted product' }}</td>
                  <td>{{ $item->size ?? '—' }}</td>
                  <td class="text-end">RM{{ number_format($item->price, 2) }}</td>
                  <td class="text-end">{{ $item->quantity }}</td>
                  <td class="text-end">RM{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <th colspan="4" class="text-end">Total</th>
                <th class="text-end">RM{{ number_format($order->total, 2) }}</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="border rounded p-3 mb-3">
          <h5>Customer</h5>
          <p class="mb-1">{{ $order->shipping_name ?? ($order->user->name ?? '—') }}</p>
          <p class="mb-1">{{ $order->user->email ?? 'Deleted user' }}</p>
          <p class="mb-1">{{ $order->shipping_phone ?? '' }}</p>
          <p class="text-muted small mb-1">{{ $order->shipping_address ?? 'No shipping address' }}</p>
          <p class="small mb-1">Payment: {{ $order->payment_method ?? '—' }}</p>
          <p class="small mb-0">Shipping fee: RM{{ number_format($order->shipping_fee, 2) }}</p>
        </div>

        <div class="border rounded p-3">
          <h5>Update status</h5>
          <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <select name="status" class="form-select mb-3">
              @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
            <button type="submit" class="btn btn-dark w-100">Save status</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection