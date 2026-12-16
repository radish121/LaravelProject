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
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'string', 'min:10', 'max:15', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $request->user()->update($data);

        return redirect()->route('profile')->with('success', 'Profile updated.');
    }
}
