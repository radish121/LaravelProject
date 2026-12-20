@extends('layouts.app')

@section('title', 'Edit User - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4" style="max-width: 640px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Edit user #{{ $user->id }}</h2>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="name" class="form-label">Full name</label>
        <input type="text" id="name" name="name" class="form-control"
               value="{{ old('name', $user->name) }}">
        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control"
               value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone number</label>
        <input type="text" id="phone" name="phone" class="form-control"
               value="{{ old('phone', $user->phone) }}">
        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
        @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-select"
                @disabled($user->id === auth()->id())>
          <option value="customer" @selected(old('role', $user->role) === 'customer')>Customer</option>
          <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
        @if ($user->id === auth()->id())
          <div class="form-text">You cannot change your own role.</div>
        @endif
        @error('role') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn btn-dark w-100">Save changes</button>
    </form>
  </div>
@endsection