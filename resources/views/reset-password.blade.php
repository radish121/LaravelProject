@extends('layouts.app')

@section('title', 'Reset Password - UTHM MerchHub')


@push('styles')
  @vite('resources/css/auth.css')
@endpush

@section('content')
  <div class="d-flex flex-grow-1 align-items-center justify-content-center">
    <div class="reset-container">
      <img src="{{ asset('images/lock-keyhole.svg')}}" alt="Mail" width="40" height="40">
      <h3>Reset Password</h3>

      <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
        @error('password')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        <button class="btn-reset" type="submit">Reset Password</button>
      </form>

      <div class="links" style="text-align: center;">
         <a href="{{ route('login') }}">Back to Login</a>
      </div>
    </div>
  </div>
@endsection