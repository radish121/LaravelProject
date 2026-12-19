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

            <p>Welcome, {{ auth()->user()->name }}.</p>
        </div>
@endsection