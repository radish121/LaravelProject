@extends('layouts.app')

@section('title', 'My orders')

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
<div class="container py-5">
    <h1 class="h3 mb-4">My orders</h1>

    <ul class="nav nav-pills pd-pills mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $current ? '' : 'active' }}" href="{{ route('orders.index') }}">All</a>
        </li>
        @foreach ($statuses as $s)
            <li class="nav-item">
                <a class="nav-link {{ $current === $s ? 'active' : '' }}" href="{{ route('orders.index', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
            </li>
        @endforeach
    </ul>

    @if ($orders->isEmpty())
        <div class="border border-2 rounded text-center py-5" style="border-style: dashed !important;">
            <p class="fw-semibold mb-2">{{ $current ? 'No ' . $current . ' orders.' : "You haven't placed any orders yet." }}</p>
            <a href="{{ url('/') }}">Browse the shop</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th><span class="visually-hidden">View</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="fw-semibold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->created_at->format('j M Y') }}</td>
                            <td>{{ $order->items_sum_quantity ?? 0 }}</td>
                            <td>@include('orders._status', ['status' => $order->status])</td>
                            <td class="text-end">RM {{ number_format($order->total, 2) }}</td>
                            <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="pd-link">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    @endif
</div>
@endsection
