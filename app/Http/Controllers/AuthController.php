<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request) // to receive request data from login form
    {
        $incomingFields = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($incomingFields)) { // check if user exists in database
            if (Auth::user()->is_blocked) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Your account has been blocked. Please contact the admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate(); // regenerate session to prevent session fixation attacks

            // admins go to the dashboard, everyone else goes to home
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Logged in successfully!');
            }

            return redirect('/')->with('success', 'Logged in successfully!');
        }

        // return back with error message if no account found or incorrect password
        return back()->withErrors([
            'login' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function signup(Request $request) // to receive request data from register form
    {
        $incomingFields = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $incomingFields['password'] = Hash::make($incomingFields['password']); // hash the pass before saving to db
        User::create($incomingFields); // create new user in the database

        return redirect()->route('login')
            ->with('success', 'Signup successfull! Please login to continue.');
    }

    // send a reset link by email
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink($request->only('email'));

        // same message whether or not the email exists, so nobody can discover registered emails
        return back()->with('success', 'If that email is registered, a password reset link has been sent.');
    }

    // reset the password using the token from the email
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                // the model's 'hashed' cast hashes this for us
                $user->forceFill([
                    'password'       => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PasswordReset) {
            return redirect()->route('login')
                ->with('success', 'Password successfully reset!');
        }

        return back()->withErrors([
            'password' => 'This reset link is invalid or has expired. Please request a new one.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();      // destroy the old session
        $request->session()->regenerateToken(); // new CSRF token

        return redirect('/')->with('success', 'You have successfully logged out!');
    }
}