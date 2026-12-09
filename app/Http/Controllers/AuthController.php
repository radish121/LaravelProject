<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login(Request $request){ // to receive request data from login form
        $incomingFields = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);   

        if(Auth::attempt($incomingFields)){ // check if user exists in database{
            $request->session()->regenerate(); // regenerate session to prevent session fixation attacks
            return redirect('/')->with('success', 'Logged in successfully!'); // redirect to home after successful login

        }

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

        $incomingFields['password'] = Hash::make($incomingFields['password']); // hash the pass before saving to db
        $user = User::create($incomingFields); // create new user in the database

        return redirect()->route('login')
            ->with('success', 'Signup successfull! Please login to continue.');
        
    }

    // to handle forgot password request
    public function forgotPassword(Request $request){
        $incomingFields = $request->validate([
            'email' => 'required|email',
        ]);

         // Check if email exists in database
        $user = User::where('email', $incomingFields['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with that email address.',
            ])->onlyInput('email');
        }

        // Redirect to reset password page
        $request->session()->put('reset_email', $user->email);

        return redirect()->route('reset.password');
    }

    // to handle reset password request
    public function resetPassword(Request $request) {
        // Retrieve email stored during forgot password, if not exist, direct back to forgot pass page
        $email = session('reset_email');
        if (! $email) {
            return redirect()->route('forgot.password')
            ->withErrors(['email' => 'Please enter your email first to reset your password.']);
        }
    
        $incomingFields = $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        // Find the user
        $user = User::where('email', $email)->first();

        // Check whether reset session is valid
        if (!$user) {
            return redirect()->route('forgot.password')
                ->withErrors([
                    'email' => 'Please try the password reset process again.',
                ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($incomingFields['password']),
        ]);

        // Clear temporary reset email from session
        $request->session()->forget('reset_email');

        return redirect()->route('login')
            ->with('success', 'Password successfully reset!');

    }

    public function cancelPasswordReset(Request $request) {

        $request->session()->forget('reset_email');

        return redirect()->route('login');
    }

    public function logout(){
        Auth::logout();
        return redirect('/')->with('success', 'You have successfully logged out!');
    }
        
    
    
}
