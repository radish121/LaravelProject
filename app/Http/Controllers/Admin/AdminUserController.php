<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->when(in_array($role, ['customer', 'admin']), fn($query) => $query->where('role', $role))
            ->when($status === 'blocked', fn($query) => $query->where('is_blocked', true))
            ->when($status === 'active', fn($query) => $query->where('is_blocked', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('Admin.users.index', compact('users', 'q', 'role', 'status'));
    }
    public function toggleBlock(Request $request, User $user)
    {
        if ($user->role === 'admin' || $user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot block an admin account.']);
        }

        $user->is_blocked = !$user->is_blocked;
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
    public function edit(User $user)
    {
        return view('Admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'role' => ['required', Rule::in(['customer', 'admin'])],
        ]);

        // an admin cannot change their own role, so the system never ends up with no admin
        if ($user->id === $request->user()->id) {
            $data['role'] = $user->role;
        }

        // forceFill because role is not in #[Fillable] on purpose
        $user->forceFill($data)->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }
}