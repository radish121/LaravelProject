@extends('layouts.app')

@section('title', 'Order Management - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Order Management</h2>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Back to dashboard</a>
    </div>

    {{-- status filter --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
      <a href="{{ route('admin.orders.index') }}"
         class="btn btn-sm {{ $current ? 'btn-outline-dark' : 'btn-dark' }}">All</a>
      @foreach ($statuses as $s)
        <a href="{{ route('admin.orders.index', ['status' => $s]) }}"
           class="btn btn-sm {{ $current === $s ? 'btn-dark' : 'btn-outline-dark' }}">{{ ucfirst($s) }}</a>
      @endforeach
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td>#{{ $order->id }}</td>
              <td>{{ $order->user->email ?? 'Deleted user' }}</td>
              <td>RM{{ number_format($order->total, 2) }}</td>
              <td>
                @php
                  $badge = match ($order->status) {
                    'pending'   => 'text-bg-secondary',
                    'paid'      => 'text-bg-primary',
                    'shipped'   => 'text-bg-warning',
                    'completed' => 'text-bg-success',
                    default     => 'text-bg-light',
                  };
                @endphp
                <span class="badge {{ $badge }}">{{ ucfirst($order->status) }}</span>
              </td>
              <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
              <td class="text-end">
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark">View</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No orders found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $orders->links() }}
  </div>
@endsection