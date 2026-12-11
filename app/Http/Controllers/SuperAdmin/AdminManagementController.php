<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminManagementController extends Controller
{
    // Display all administrators
    public function index()
    {
        $admins = User::where('role', 'admin')
            ->latest()
            ->paginate(10);

        return view('superadmin.admins.index', compact('admins'));
    }

    // Show create administrator form
    public function create()
    {
        return view('superadmin.admins.create');
    }

    // Save a new administrator
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'status' => 'active',
        ]);

        return redirect()
            ->route('superadmin.admins.index')
            ->with('success', 'Administrator created successfully.');
    }

    // Show edit administrator form
    public function edit(User $admin)
    {
        abort_unless($admin->role === 'admin', 404);

        return view('superadmin.admins.edit', compact('admin'));
    }

    // Update administrator details
    public function update(Request $request, User $admin)
    {
        abort_unless($admin->role === 'admin', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($admin->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        $admin->update($validated);

        return redirect()
            ->route('superadmin.admins.index')
            ->with('success', 'Administrator updated successfully.');
    }

    // Delete an administrator
    public function destroy(User $admin)
    {
        abort_unless($admin->role === 'admin', 404);

       if ((int) $admin->getKey() === (int) auth()->id()) {
    return back()->with('error', 'You cannot delete your own account.');
        }

        $admin->delete();

        return redirect()
            ->route('superadmin.admins.index')
            ->with('success', 'Administrator deleted successfully.');
    }
}