<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('Admin.users.index', compact('users'));
    }

    public function toggleBlock(Request $request, User $user)
    {
        if ($user->role === 'admin' || $user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot block an admin account.']);
        }

        $user->is_blocked = ! $user->is_blocked;
        $user->save();

        return back()->with('success', $user->is_blocked ? 'User blocked.' : 'User unblocked.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->role === 'admin' || $user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot delete an admin account.']);
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}