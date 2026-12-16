@extends('layouts.app')

@section('title', 'My profile - UTHM MerchHub')

{{-- Loads in the <head>. Needs @stack('styles') in layouts/app.blade.php and profile.css in vite.config.js --}}
@push('styles')
  @vite('resources/css/profile.css')
@endpush

@section('content')
<div class="profile-wrap py-5 px-4">

  {{-- Page heading and edit button --}}
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
      <p class="eyebrow mb-1">Account</p>
      <h2 class="mb-0">My profile</h2>
    </div>
    {{-- Later: href="{{ route('profile.edit') }}" --}}
    <a class="edit-btn" href="#">
      <i class="fa-regular fa-pen-to-square"></i>
      {{-- <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg> --}}
      Edit profile
    </a>
  </div>

  <section class="profile-card">

    {{-- Dark header: avatar and email --}}
    <div class="profile-head d-flex align-items-center gap-3 gap-sm-4">
      <div class="avatar">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
      </div>
      <div class="min-w-0">
        <p class="eyebrow mb-0">Signed in as</p>
        <p class="profile-email text-break">{{ $user->email }}</p>
        <span class="profile-note">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
          Email can’t be changed
        </span>
      </div>
    </div>

    {{-- Details --}}
    <dl class="profile-body mb-0">

      <div class="row profile-row align-items-center">
        <dt class="col-sm-3 profile-label">Full name</dt>
        <dd class="col-sm-9 profile-value">
          @if ($user->name) 
            {{ $user->name }}
          @else 
            <a class="add-link" href="#">
              <span class="add-icon">
                  <i class="fa-solid fa-plus"></i>
              </span>
              Add a name
            </a>
          @endif
        </dd>
      </div>

      <div class="row profile-row align-items-center">
        <dt class="col-sm-3 profile-label">Phone number</dt>
        <dd class="col-sm-9 profile-value">
          @if  ($user->phone)
            {{ $user->phone}}
          @else
          {{-- Later: @if ($user->phone) {{ $user->phone }} @else (the link below) @endif --}}
            <a class="add-link" href="#">
              <span class="add-icon">
                  <i class="fa-solid fa-plus"></i>
              </span>
              Add a phone number
            </a>
          @endif
        </dd>
      </div>

      <div class="row profile-row align-items-center">
        <dt class="col-sm-3 profile-label">Address</dt>
        {{-- Later: {{ $user->address }} --}}
        <dd class="col-sm-9 profile-value">
           @if ($user->address) 
              {{ $user->address }}
            @else 
              <a class="add-link" href="#">
                <span class="add-icon">
                    <i class="fa-solid fa-plus"></i>
                </span>
                Add an address
              </a>
            @endif
          </dd>
      </div>

    </dl>

    {{-- <div class="profile-foot">Name, phone, and address are editable</div> --}}

  </section>
</div>
@endsection