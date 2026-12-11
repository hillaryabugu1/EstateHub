<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Display all registered users
    public function index()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->paginate(10);

        return view('superadmin.users.index', compact('users'));
    }

    // View individual user details
    public function show(User $user)
    {
        abort_unless($user->role === 'user', 404);

        return view('superadmin.users.show', compact('user'));
    }

    // Show edit user form
    public function edit(User $user)
    {
        abort_unless($user->role === 'user', 404);

        return view('superadmin.users.edit', compact('user'));
    }

    // Update user details
    public function update(Request $request, User $user)
    {
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],

            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->getKey()),
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user->update($validated);

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'User updated successfully.');
    }

    // Delete a registered user
    public function destroy(User $user)
    {
        abort_unless($user->role === 'user', 404);

        $user->delete();

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}