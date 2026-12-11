<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    // Super Admin Dashboard
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalProperties = Property::count();

        $pendingProperties = Property::where('status', 'pending')->count();

        $approvedProperties = Property::where('status', 'approved')->count();

        $rejectedProperties = Property::where('status', 'rejected')->count();

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalProperties',
            'pendingProperties',
            'approvedProperties',
            'rejectedProperties'
        ));
    }

    // View All Administrators
    public function admins()
    {
        $admins = User::where('role', 'admin')
            ->latest()
            ->paginate(10);

        return view('superadmin.admins.index', compact('admins'));
    }

    // View All Registered Users
    public function users()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->paginate(10);

        return view('superadmin.users.index', compact('users'));
    }

    // View All Properties
    public function properties()
    {
        $properties = Property::with('user')
            ->latest()
            ->paginate(10);

        return view('superadmin.properties.index', compact('properties'));
    }

    // Platform Statistics
    public function statistics()
    {
        $statistics = [
            'total_users' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_super_admins' => User::where('role', 'super_admin')->count(),
            'total_properties' => Property::count(),
            'pending_properties' => Property::where('status', 'pending')->count(),
            'approved_properties' => Property::where('status', 'approved')->count(),
            'rejected_properties' => Property::where('status', 'rejected')->count(),
        ];

        return response()->json($statistics);
    }
}