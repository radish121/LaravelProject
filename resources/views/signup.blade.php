@extends('layouts.app')

@section('title', 'Signup - UTHM MerchHub')


@push('styles')
  @vite('resources/css/auth.css')
@endpush

@section('content')


  <div class="signup-container">
        <img src="images/user-pen.svg" alt="Sign Up" width="40" height="40">

        <h2>Sign Up</h2>

        <form action="/signup" method="POST">
            @csrf
            <label for="email" >Email</label>
            <input type="text" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            @error('password')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <button class="btn-signup" type="submit">Sign Up</button>
        </form>

        <div class="links">
            <p>Have an account? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>


    <!--  client-side validation -->
    {{-- <script>
        document.querySelector("form").addEventListener("submit", function (e) {
            const pw = document.getElementById("password").value;
            const confirm = document.getElementById("confirmPassword").value;
            const error = document.getElementById("passwordError");

            if (pw !== confirm) {
                e.preventDefault();
                error.textContent = "Passwords do not match.";
            } else {
                error.textContent = "";
            }
        });
    </script> --}}

@endsection