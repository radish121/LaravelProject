@extends('layouts.app')

@section('title', 'Admin Dashboard - UTHM MerchHub')

@section('content')
<div class="container py-5 px-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Admin Dashboard</h2>

    <form action="/logout" method="POST">
      @csrf
      <button type="submit" class="btn btn-outline-secondary">Logout</button>
    </form>
  </div>

  <p>Welcome, {{ auth()->user()->name ?? auth()->user()->email }}.</p>

  <div class="row g-3">
  <!-- BELUM SIAP DASHBOARD-->

    <div class="col-md-6">
      <!-- <a href="{{ route('admin.dashboard.index') }}" class="card h-100 text-decoration-none text-dark p-4"> -->
        <h5>Dashboard</h5>
        <p class="text-muted mb-0">View sales analytics, orders, and stock level.</p>
      </a>
    </div>

    <!-- Product Management-->
    <div class="col-md-6">
      <a href="{{ route('admin.products.index') }}" class="card h-100 text-decoration-none text-dark p-4">
        <h5>Product Management</h5>
        <p class="text-muted mb-0">Add, update, view and delete product.</p>
      </a>
    </div>

    <div class="col-md-6">
      <a href="{{ route('admin.orders.index') }}" class="card h-100 text-decoration-none text-dark p-4">
        <h5>Order management</h5>
        <p class="text-muted mb-0">View orders and update status (Pending, Paid, Shipped, Completed).</p>
      </a>
    </div>
    <div class="col-md-6">
      <a href="{{ route('admin.users.index') }}" class="card h-100 text-decoration-none text-dark p-4">
        <h5>User management</h5>
        <p class="text-muted mb-0">View users, and block or delete accounts.</p>
      </a>
    </div>

  </div>
</div>
@endsection