<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login(Request $request){ // to receive request data from login form
        $incomingFields = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);   

        if(Auth::attempt($incomingFields)){ // check if user exists in database{
            $request->session()->regenerate(); // regenerate session to prevent session fixation attacks
            return redirect('/'); // redirect to home after successful login
        }

        // return redirect('/login'); // redirect to login page after failed login
        // return back with error message if no account found or incorrect password
        return back()->withErrors([
            'login' => 'Invalid email or password.',
        ])->onlyInput('email');

    }

    public function signup(Request $request){ // to receive request data from register form
        $incomingFields =  $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']); // hash the password before saving to database
        $user = User::create($incomingFields); // create new user in the database

        Auth::login($user); // log the user in after successful signup
        return redirect('/');
    }

    // to handle forgot password request
    public function forgotPassword(Request $request){
        $incomingFields = $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        if(Auth::attempt($incomingFields)){ // check if user exists in database{
            $request->session()->regenerate(); // regenerate session to prevent session fixation attacks
            // return redirect('/'); // redirect to reset password page after successful login
        }

        // return redirect('/login'); // redirect to login page after failed login
        // return back with error message if no account found
        return back()->withErrors([
            'email' => 'No account found with that email address.',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();
        return redirect('/');
    }
    
}
