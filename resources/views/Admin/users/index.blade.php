@extends('layouts.app')

@section('title', 'User Management - UTHM MerchHub')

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

  .users-table { margin: 0; }
  .users-table thead th {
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
  .users-table tbody td { padding: .9rem 1.25rem; vertical-align: middle; }
  .users-table tbody tr:hover { background: #f4f8ff; }

  .avatar-sm {
    width: 40px; height: 40px; flex: 0 0 40px;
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
  .badge-admin    { background: #e9e3ff; color: #5b3fc4; }
  .badge-customer { background: #D7E8FF; color: #364457; }
  .badge-active   { background: #dcf5e6; color: #167a45; }
  .badge-blocked  { background: #fde2e2; color: #b42323; }

  .icon-action {
    width: 34px; height: 34px;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid #dfe3ea; border-radius: 8px;
    background: #fff; color: #364457;
    transition: background .12s, border-color .12s;
  }
  .icon-action:hover { background: #f1f5fb; border-color: #A2BCDE; }
  .icon-action.warn:hover   { background: #fff6e0; border-color: #e0a800; color: #946c00; }
  .icon-action.ok:hover     { background: #dcf5e6; border-color: #167a45; color: #167a45; }
  .icon-action.danger:hover { background: #fde2e2; border-color: #b42323; color: #b42323; }
</style>
@endpush

@section('content')
  <div class="admin-wrap py-5 px-4">

    {{-- header --}}
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <p class="text-secondary small text-uppercase mb-1" style="letter-spacing:.08em;">Admin</p>
        <h2 class="mb-0">User management</h2>
      </div>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
      </a>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @error('user')
      <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="panel">

      {{-- search and filters --}}
      <form method="GET" action="{{ route('admin.users.index') }}" class="panel-toolbar">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-5">
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" name="q" value="{{ $q }}" class="form-control"
                     placeholder="Search name, email or phone" maxlength="50">
            </div>
          </div>
          <div class="col-6 col-md-2">
            <select name="role" class="form-select" onchange="this.form.submit()">
              <option value="">All roles</option>
              <option value="customer" @selected($role === 'customer')>Customer</option>
              <option value="admin" @selected($role === 'admin')>Admin</option>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
              <option value="">All status</option>
              <option value="active" @selected($status === 'active')>Active</option>
              <option value="blocked" @selected($status === 'blocked')>Blocked</option>
            </select>
          </div>
          <div class="col-12 col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-dark">Search</button>
            @if ($q !== '' || $role || $status)
              <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
          </div>
        </div>
      </form>

      {{-- table --}}
      <div class="table-responsive">
        <table class="table users-table align-middle">
          <thead>
            <tr>
              <th>User</th>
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
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm">
                      {{ strtoupper(mb_substr($user->name ?: $user->email, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <div class="fw-semibold">
                        {{ $user->name ?: 'No name yet' }}
                        @if ($user->id === auth()->id())
                          <span class="badge text-bg-light border ms-1">You</span>
                        @endif
                      </div>
                      <div class="text-secondary small text-break">{{ $user->email }}</div>
                    </div>
                  </div>
                </td>

                <td>{{ $user->phone ?: '—' }}</td>

                <td>
                  <span class="badge-soft {{ $user->role === 'admin' ? 'badge-admin' : 'badge-customer' }}">
                    {{ ucfirst($user->role) }}
                  </span>
                </td>

                <td>
                  <span class="badge-soft {{ $user->is_blocked ? 'badge-blocked' : 'badge-active' }}">
                    {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                  </span>
                </td>

                <td class="text-nowrap">{{ $user->created_at->format('d M Y') }}</td>

                <td class="text-end">
                  <div class="d-inline-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="icon-action"
                       title="Edit" aria-label="Edit {{ $user->email }}">
                      <i class="fa-solid fa-pen"></i>
                    </a>

                    @if ($user->role !== 'admin')
                      <form action="{{ route('admin.users.toggle-block', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="icon-action {{ $user->is_blocked ? 'ok' : 'warn' }}"
                                title="{{ $user->is_blocked ? 'Unblock' : 'Block' }}"
                                aria-label="{{ $user->is_blocked ? 'Unblock' : 'Block' }} {{ $user->email }}">
                          <i class="fa-solid {{ $user->is_blocked ? 'fa-lock-open' : 'fa-ban' }}"></i>
                        </button>
                      </form>

                      <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                            onsubmit="return confirm(@js('Delete ' . $user->email . '? This cannot be undone.'))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-action danger"
                                title="Delete" aria-label="Delete {{ $user->email }}">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-5">
                  <i class="fa-regular fa-face-frown fa-lg mb-2 d-block"></i>
                  No users found.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- footer --}}
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3 border-top">
        <span class="text-secondary small">
          Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
        </span>
        {{ $users->links() }}
      </div>
    </div>
  </div>
@endsection