<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserManagementController extends Controller
{
    /**
     * Display registered users.
     */
    public function index()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * Display a single user's details.
     */
    public function show(User $user)
    {
        abort_unless($user->role === 'user', 404);

        return view('admin.user-details', compact('user'));
    }
}