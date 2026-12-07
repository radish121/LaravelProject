@extends('layouts.app')

@section('title', 'Login - UTHM MerchHub')

@push('styles')
  @vite('resources/css/auth.css')
@endpush

@section('content')


  <div class="login-container">
    <img src="{{ asset('images/log-in.svg')}}" alt="Login" width="40" height="40">

    <h2>Login</h2>

    <form action="/login" method="POST">
      {{-- Laravel protects every POST, PUT, PATCH, and DELETE request with a hidden token --}}
      {{-- csrf token to prevent CSRF attacks --}}
      @csrf   
      <label for="email">Email</label>
      <input id="email" name="email" type="text" value="{{ old('email') }}" required>
      @error('email')
          <div class="text-danger small">{{ $message }}</div>
      @enderror

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
       @error('password')
          <div class="text-danger small">{{ $message }}</div>
      @enderror

      <button class="btn-login" type="submit" name="login">Login</button>

      @error('login')
          <div class="text-danger small text-center pt-2">{{ $message }}</div>
      @enderror

      <div class="links" style="text-align: center;">
          <a href="{{ route('forgot.password') }}">Forgot Password?</a>

          <br><br><br>

          <p>Don't have an account?
              <a href="{{ route('signup') }}">Sign up</a>
          </p>
      </div>
    </form>
  </div>

@endsection