@extends('layouts.app')

@section('title', 'Order Management - UTHM MerchHub')

@push('styles')
<style>
  .admin-wrap { max-width: 1100px; margin: 0 auto; }

  .panel {
    background: #fff;
    border: 1px solid #e3e7ee;
    border-radius: 14px;
    overflow: hidden;
  }
  .panel-toolbar {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e3e7ee;
    background: #f8fafd;
  }

  .status-tabs { display: flex; flex-wrap: wrap; gap: .5rem; }
  .status-tab {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .4rem .9rem;
    border-radius: 999px;
    border: 1px solid #dfe3ea;
    background: #fff;
    color: #364457;
    font-size: .9rem;
    font-weight: 600;
    text-decoration: none;
  }
  .status-tab:hover { border-color: #A2BCDE; background: #f1f5fb; color: #364457; }
  .status-tab.active { background: #212529; border-color: #212529; color: #fff; }
  .status-tab .count {
    font-size: .75rem;
    background: #D7E8FF; color: #364457;
    border-radius: 999px; padding: 0 .5rem;
  }
  .status-tab.active .count { background: rgba(255,255,255,.2); color: #fff; }

  .orders-table { margin: 0; }
  .orders-table thead th {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: #6b7280;
    font-weight: 600;
    background: #f8fafd;
    border-bottom: 1px solid #e3e7ee;
    padding: .85rem 1.25rem;
    white-space: nowrap;
  }
  .orders-table tbody td { padding: .9rem 1.25rem; vertical-align: middle; }
  .orders-table tbody tr:hover { background: #f4f8ff; }

  .avatar-sm {
    width: 38px; height: 38px; flex: 0 0 38px;
    border-radius: 50%;
    background: #D7E8FF; color: #364457;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
  }
  .badge-soft {
    display: inline-block;
    padding: .3rem .65rem;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 600;
  }
  .badge-pending   { background: #eceef2; color: #4b5563; }
  .badge-paid      { background: #D7E8FF; color: #1f4f99; }
  .badge-shipped   { background: #fff1cc; color: #8a6100; }
  .badge-completed { background: #dcf5e6; color: #167a45; }

  .status-select { min-width: 130px; font-size: .85rem; }

  .icon-action {
    width: 34px; height: 34px;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid #dfe3ea; border-radius: 8px;
    background: #fff; color: #364457;
    transition: background .12s, border-color .12s;
  }
  .icon-action:hover { background: #f1f5fb; border-color: #A2BCDE; color: #364457; }
</style>
@endpush

@section('content')
  <div class="admin-wrap py-5 px-4">

    {{-- header --}}
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <p class="text-secondary small text-uppercase mb-1" style="letter-spacing:.08em;">Admin</p>
        <h2 class="mb-0">Order management</h2>
      </div>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
      </a>
    </div>
    @error('status')
      <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="panel">

      {{-- status tabs + search --}}
      <div class="panel-toolbar">
        <div class="row g-3 align-items-center">
          <div class="col-12 col-lg-7">
            <div class="status-tabs">
              <a href="{{ route('admin.orders.index', array_filter(['q' => $q])) }}"
                 class="status-tab {{ $current ? '' : 'active' }}">
                All <span class="count">{{ $counts->sum() }}</span>
              </a>
              @foreach ($statuses as $s)
                <a href="{{ route('admin.orders.index', array_filter(['status' => $s, 'q' => $q])) }}"
                   class="status-tab {{ $current === $s ? 'active' : '' }}">
                  {{ ucfirst($s) }} <span class="count">{{ $s === 'pending' ? $carts->count() : ($counts[$s] ?? 0) }}</span>
                </a>
              @endforeach
            </div>
          </div>

          <div class="col-12 col-lg-5">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
              @if ($current)
                <input type="hidden" name="status" value="{{ $current }}">
              @endif
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="search" name="q" value="{{ $q }}" class="form-control"
                       placeholder="Order #, name or email" maxlength="50">
              </div>
              <button type="submit" class="btn btn-dark">Search</button>
              @if ($q !== '')
                <a href="{{ route('admin.orders.index', array_filter(['status' => $current])) }}"
                   class="btn btn-outline-secondary">Clear</a>
              @endif
            </form>
          </div>
        </div>
      </div>

      @if ($current === 'pending')
      <div class="table-responsive">
        <table class="table orders-table align-middle mb-0">
          <thead>
            <tr><th>Customer</th><th>Items in cart</th><th>Total</th><th>Last updated</th></tr>
          </thead>
          <tbody>
            @forelse ($carts as $cart)
              <tr>
                <td>
                  <div class="fw-semibold">{{ $cart->first()->user?->name ?? 'No name' }}</div>
                  <div class="text-secondary small">{{ $cart->first()->user?->email }}</div>
                </td>
                <td>
                  @foreach ($cart as $item)
                    <div>{{ $item->product?->name ?? 'Removed product' }} ({{ $item->size }}) &times; {{ $item->quantity }}</div>
                  @endforeach
                </td>
                <td class="text-nowrap fw-semibold">RM{{ number_format($cart->sum(fn ($i) => ($i->product?->price ?? 0) * $i->quantity), 2) }}</td>
                <td class="text-nowrap">{{ $cart->max('updated_at')?->format('d M Y, h:i A') }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-5">No pending carts.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @else
      {{-- table --}}
      <div class="table-responsive">
        <table class="table orders-table align-middle">
          <thead>
            <tr>
              <th>Order</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              @php
                $who  = $order->shipping_name ?: ($order->user->name ?? null);
                $mail = $order->user->email ?? null;
              @endphp
              <tr>
                <td class="fw-semibold">#{{ $order->id }}</td>

                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm">
                      {{ strtoupper(mb_substr($who ?: ($mail ?: '?'), 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <div class="fw-semibold">{{ $who ?: ($mail ? 'No name' : 'Deleted user') }}</div>
                      <div class="text-secondary small text-break">{{ $mail ?? '—' }}</div>
                    </div>
                  </div>
                </td>

                <td class="text-nowrap fw-semibold">RM{{ number_format($order->total, 2) }}</td>

                <td>{{ $order->payment_method ?: '—' }}</td>

                <td>
                  <span class="badge-soft badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </td>

                <td class="text-nowrap">
                  {{ $order->created_at->format('d M Y') }}
                  <div class="text-secondary small">{{ $order->created_at->format('h:i A') }}</div>
                </td>

                <td class="text-end">
                  <div class="d-inline-flex align-items-center gap-2">
                    {{-- quick status change --}}
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <select name="status" class="form-select form-select-sm status-select"
                              aria-label="Change status of order {{ $order->id }}"
                              onchange="this.form.submit()">
                        @foreach (array_diff($statuses, ['pending']) as $s)
                          <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                      </select>
                    </form>

                    <a href="{{ route('admin.orders.show', $order) }}" class="icon-action"
                       title="View order" aria-label="View order {{ $order->id }}">
                      <i class="fa-solid fa-eye"></i>
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-5">
                  <i class="fa-solid fa-receipt fa-lg mb-2 d-block"></i>
                  No orders found.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- footer --}}
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3 border-top">
        <span class="text-secondary small">
          Showing {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} orders
        </span>
        {{ $orders->links() }}
      </div>
      @endif
    </div>
  </div>
@endsection