<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function login(Request $request){ // to receive request data from login form
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        return 'Hello from login controller';
    }

    public function signup(Request $request){ // to receive request data from register form
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);
        return 'Hello from signup controller';
    }
    
}
