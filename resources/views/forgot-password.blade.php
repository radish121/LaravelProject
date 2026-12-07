@extends('layouts.app')

@section('title', 'Forgot Password - UTHM MerchHub')

@push('styles')
  @vite('resources/css/auth.css')
@endpush

@section('content')
  <div class="d-flex flex-grow-1 align-items-center justify-content-center">
    <div class="forgot-container">
      <img src="{{ asset('images/mail.svg')}}" alt="Mail" width="40" height="40">
      <h3>Forgot Password?</h3>

      <form action="/forgot-password" method="POST">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="text" value="{{ old('email') }}" required>
        @error('email')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

          <button class="btn-reset" type="submit">Reset Password</button>
      </form>

      <div class="links" style="text-align: center;">
          <a href=" {{ route('login') }}">Back to Login</a>
      </div>
    </div>
  </div>
  @endsection