@extends('layouts.app')

@section('title', 'Admin Dashboard - UTHM MerchHub')

@push('styles')
<style>
  .admin-wrap { max-width: 1100px; margin: 0 auto; }

  .stat-card {
    background: #D7E8FF;
    border-radius: 14px;
    padding: 1.1rem 1.25rem;
    height: 100%;
  }
  .stat-card .stat-label { font-size: .85rem; color: #364457; margin: 0; }
  .stat-card .stat-value { font-size: 1.9rem; font-weight: 700; margin: 0; line-height: 1.2; }

  .module-card {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    height: 100%;
    padding: 1.5rem;
    border: 1px solid #e3e7ee;
    border-radius: 14px;
    background: #fff;
    color: inherit;
    text-decoration: none;
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  }
  a.module-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(33, 37, 41, .10);
    border-color: #A2BCDE;
    color: inherit;
  }
  .module-icon {
    flex: 0 0 52px;
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #D7E8FF;
    color: #364457;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
  }
  .module-card h5 { margin: 0 0 .25rem; font-weight: 700; }
  .module-card p { margin: 0; color: #6b7280; font-size: .92rem; }
  .module-card.disabled { opacity: .55; cursor: not-allowed; }
  .module-arrow { margin-left: auto; align-self: center; color: #A2BCDE; }
</style>
@endpush

@section('content')
  @php
    $modules = [
      [
        'title' => 'Dashboard',
        'desc'  => 'View sales analytics, orders, and stock level.',
        'icon'  => 'fa-chart-line',
        'route' => 'admin.dashboard.index',
      ],
      [
        'title' => 'Product management',
        'desc'  => 'Add, update, view and delete products.',
        'icon'  => 'fa-box-open',
        'route' => 'admin.products.index',
      ],
      [
        'title' => 'Order management',
        'desc'  => 'View orders and update status (Pending, Paid, Shipped, Completed).',
        'icon'  => 'fa-receipt',
        'route' => 'admin.orders.index',
      ],
      [
        'title' => 'User management',
        'desc'  => 'View users, edit details, and block or delete accounts.',
        'icon'  => 'fa-users',
        'route' => 'admin.users.index',
      ],
    ];
  @endphp

  <div class="admin-wrap py-5 px-4">

    {{-- header --}}
    <div class="mb-4">
      <p class="text-secondary small text-uppercase mb-1" style="letter-spacing:.08em;">Admin</p>
      <h2 class="mb-1">Admin Dashboard</h2>
      <p class="text-secondary mb-0">
        Welcome back, {{ auth()->user()->name ?: auth()->user()->email }}.
      </p>
    </div>

    {{-- summary numbers --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <p class="stat-label">Customers</p>
          <p class="stat-value">{{ $stats['users'] }}</p>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <p class="stat-label">Total orders</p>
          <p class="stat-value">{{ $stats['orders'] }}</p>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <p class="stat-label">Pending orders</p>
          <p class="stat-value">{{ $stats['pending'] }}</p>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <p class="stat-label">Products</p>
          <p class="stat-value">{{ $stats['products'] }}</p>
        </div>
      </div>
    </div>

    {{-- modules --}}
    <div class="row g-3">
      @foreach ($modules as $m)
        <div class="col-md-6">
          @if (Route::has($m['route']))
            <a href="{{ route($m['route']) }}" class="module-card">
              <div class="module-icon"><i class="fa-solid {{ $m['icon'] }}"></i></div>
              <div>
                <h5>{{ $m['title'] }}</h5>
                <p>{{ $m['desc'] }}</p>
              </div>
              <i class="fa-solid fa-chevron-right module-arrow"></i>
            </a>
          @else
            {{-- page not built yet: shown greyed out instead of crashing --}}
            <div class="module-card disabled" title="Coming soon">
              <div class="module-icon"><i class="fa-solid {{ $m['icon'] }}"></i></div>
              <div>
                <h5>{{ $m['title'] }}</h5>
                <p>{{ $m['desc'] }}</p>
                <span class="badge text-bg-secondary mt-2">Coming soon</span>
              </div>
            </div>
          @endif
        </div>
      @endforeach
    </div>
  </div>
@endsection