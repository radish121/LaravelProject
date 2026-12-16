<?php

namespace App\Http\Controllers;

// use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
     // Display profile page
    public function profile(Request $request)
    {
        return view('profile', ['user' => $request->user()]);
    }

    // Display edit profile page
    public function edit(Request $request)
    {
        return view('profile-edit', ['user' => $request->user()]);
    }

    // Update profile
    public function update(Request $request)
    {
        // Handle profile update logic here
    }
}
