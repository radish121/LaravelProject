
@extends('layouts.app')

@section('title', 'Admin Dashboard - UTHM MerchHub')

@push('styles')
<style>
    body {
        background: #f5f7fb;
    }

    .admin-wrap {
        max-width: 1200px;
        margin: auto;
    }

    /* Header */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .dashboard-header h2 {
        font-weight: 750;
        color: #172554;
        letter-spacing: -1px;
    }

    .dashboard-subtitle {
        color: #7b8497;
        font-size: .95rem;
    }

    .admin-tag {
        background: #e8efff;
        color: #315cbb;
        padding: 6px 13px;
        border-radius: 30px;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .06em;
    }

    /* Statistics */
    .stat-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 1.4rem;
        height: 100%;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .07);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.2rem;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.1rem;
    }

    .icon-blue {
        background: #e8efff;
        color: #4169d8;
    }

    .icon-purple {
        background: #f1eaff;
        color: #8756d6;
    }

    .icon-orange {
        background: #fff1df;
        color: #e79432;
    }

    .icon-green {
        background: #e3f8ed;
        color: #28a46a;
    }

    .stat-label {
        color: #8490a3;
        font-size: .88rem;
        font-weight: 500;
        margin: 0;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 750;
        color: #172554;
        margin: 0;
        line-height: 1.3;
    }

    /* Section heading */
    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 2.5rem 0 1rem;
    }

    .section-heading h5 {
        font-weight: 700;
        color: #172554;
        margin: 0;
    }

    .section-heading p {
        font-size: .85rem;
        color: #8490a3;
        margin: 4px 0 0;
    }

    /* Module cards */
    .module-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.5rem;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        background: #fff;
        color: inherit;
        text-decoration: none;
        transition: all .2s ease;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    a.module-card:hover {
        transform: translateY(-4px);
        border-color: #b7caff;
        box-shadow: 0 10px 25px rgba(49, 92, 187, .09);
        color: inherit;
    }

    .module-icon {
        flex: 0 0 54px;
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #edf2ff;
        color: #4169d8;
        font-size: 1.35rem;
    }

    .module-card h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #243454;
        margin: 0 0 .4rem;
    }

    .module-card p {
        font-size: .85rem;
        color: #8490a3;
        margin: 0;
        line-height: 1.5;
    }

    .module-arrow {
        margin-left: auto;
        color: #aab5c8;
        transition: .2s;
    }

    a.module-card:hover .module-arrow {
        color: #4169d8;
        transform: translateX(4px);
    }

    .module-card.disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .dashboard-header {
            align-items: flex-start;
        }

        .dashboard-header h2 {
            font-size: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-value {
            font-size: 1.6rem;
        }

        .module-card {
            padding: 1.1rem;
        }
    }
</style>
@endpush

@section('content')

@php
    $modules = [
        [
            'title' => 'Dashboard',
            'desc' => 'View sales analytics, orders, and stock levels.',
            'icon' => 'fa-chart-line',
            'route' => 'admin.dashboard.index',
        ],
        [
            'title' => 'Product Management',
            'desc' => 'Add, update, view and manage your products.',
            'icon' => 'fa-box-open',
            'route' => 'admin.products.index',
        ],
        [
            'title' => 'Order Management',
            'desc' => 'Monitor orders and manage customer purchases.',
            'icon' => 'fa-receipt',
            'route' => 'admin.orders.index',
        ],
        [
            'title' => 'User Management',
            'desc' => 'View users, update details and manage accounts.',
            'icon' => 'fa-users',
            'route' => 'admin.users.index',
        ],
    ];
@endphp

<div class="admin-wrap py-5 px-4">

    {{-- Dashboard Header --}}
    <div class="dashboard-header">
        <div>
            <span class="admin-tag">ADMIN PANEL</span>
            <h2 class="mt-3 mb-1">Dashboard Overview</h2>
            <p class="dashboard-subtitle mb-0">
                Welcome back, {{ auth()->user()->name ?: auth()->user()->email }}.
                Here's what's happening with your store.
            </p>
        </div>

        <div class="d-none d-sm-block text-secondary">
            <i class="fa-regular fa-calendar me-2"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3">

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Customers</p>
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <p class="stat-value">{{ $stats['users'] }}</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Total Orders</p>
                    <div class="stat-icon icon-purple">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>
                <p class="stat-value">{{ $stats['orders'] }}</p>
            </div>
        </div>

      {{--  <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Pending Orders</p>
                    <div class="stat-icon icon-orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <p class="stat-value">{{ $stats['pending'] }}</p>
            </div>
        </div> --}}

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Products</p>
                    <div class="stat-icon icon-green">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>
                <p class="stat-value">{{ $stats['products'] }}</p>
            </div>
        </div>

    </div>

    {{-- Management Modules --}}
    <div class="section-heading">
        <div>
            <h5>Store Management</h5>
            <p>Manage your store operations and activities.</p>
        </div>
    </div>

    <div class="row g-3">

        @foreach ($modules as $m)
            <div class="col-md-6">
                @if (Route::has($m['route']))
                    <a href="{{ route($m['route']) }}" class="module-card">
                        <div class="module-icon">
                            <i class="fa-solid {{ $m['icon'] }}"></i>
                        </div>

                        <div>
                            <h5>{{ $m['title'] }}</h5>
                            <p>{{ $m['desc'] }}</p>
                        </div>

                        <i class="fa-solid fa-chevron-right module-arrow"></i>
                    </a>
                @else
                    <div class="module-card disabled" title="Coming soon">
                        <div class="module-icon">
                            <i class="fa-solid {{ $m['icon'] }}"></i>
                        </div>

                        <div>
                            <h5>{{ $m['title'] }}</h5>
                            <p>{{ $m['desc'] }}</p>
                            <span class="badge text-bg-secondary mt-2">
                                Coming soon
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach

    </div>

</div>

@endsection
