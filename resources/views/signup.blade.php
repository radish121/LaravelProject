@extends('layouts.app')

@section('title', 'Login - UTHM MerchHub')

@section('content')

  @vite('resources/css/signup.css')

  <div class="signup-container">
        <img src="images/user-pen.svg" alt="Sign Up" width="40" height="40">

        <h2>Sign Up</h2>

        <form action="" method="post">
          <label for="email" >Email</label>
          <input type="text" id="email" name="email" required>
      
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          

          <label for="confirmPassword">Confirm Password</label>
          <input type="password" id="confirmPassword" name="confirmPassword" required>
          <div class="text-danger small" id="passwordError"></div>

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