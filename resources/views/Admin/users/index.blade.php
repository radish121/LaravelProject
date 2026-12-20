@extends('layouts.app')

@section('title', 'User Management - UTHM MerchHub')

@section('content')
  <div class="container py-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">User Management</h2>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Back to dashboard</a>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @error('user')
      <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Status</th>
            <th>Joined</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($users as $user)
            <tr>
              <td>{{ $user->id }}</td>
              <td>{{ $user->name ?? '—' }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->phone ?? '—' }}</td>
              <td>{{ ucfirst($user->role) }}</td>
              <td>
                @if ($user->is_blocked)
                  <span class="badge text-bg-danger">Blocked</span>
                @else
                  <span class="badge text-bg-success">Active</span>
                @endif
              </td>
              <td>{{ optional($user->created_at)->format('d M Y') ?? '—' }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-dark">Edit</a>

                  @if ($user->role !== 'admin')
                    <form action="{{ route('admin.users.toggle-block', $user) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-sm {{ $user->is_blocked ? 'btn-outline-success' : 'btn-outline-warning' }}">
                        {{ $user->is_blocked ? 'Unblock' : 'Block' }}
                      </button>
                    </form>

                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                          data-email="{{ $user->email }}"
                          onsubmit="return confirm(`Delete ${this.dataset.email}? This cannot be undone.`)">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No users found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $users->links() }}
  </div>
@endsection