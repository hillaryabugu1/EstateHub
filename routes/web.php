<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SuperAdminController;

use App\Http\Controllers\Admin\PropertyManagementController as AdminPropertyController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;

use App\Http\Controllers\SuperAdmin\AdminManagementController;
use App\Http\Controllers\SuperAdmin\UserManagementController;
use App\Http\Controllers\SuperAdmin\PropertyManagementController as SuperAdminPropertyController;


// ==========================================
// PUBLIC HOMEPAGE
// ==========================================

Route::get('/', [PropertyController::class, 'index'])
    ->name('home');


// ==========================================
// USER DASHBOARD
// ==========================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role:user'])->name('dashboard');


// ==========================================
// PROFILE ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// USER PROPERTY ROUTES
// ==========================================

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {

    Route::get('/my-properties', [PropertyController::class, 'myProperties'])
        ->name('properties.my-properties');

    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->name('properties.create');

    Route::post('/properties', [PropertyController::class, 'store'])
        ->name('properties.store');

    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->name('properties.edit');

    Route::put('/properties/{property}', [PropertyController::class, 'update'])
        ->name('properties.update');

    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])
        ->name('properties.destroy');

});


// ==========================================
// PUBLIC PROPERTY LISTINGS
// ==========================================

Route::get('/properties', [PropertyController::class, 'index'])
    ->name('properties.index');

Route::get('/properties/{property}', [PropertyController::class, 'show'])
    ->name('properties.show');


// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // Registered User Management

        Route::get('/users', [AdminUserManagementController::class, 'index'])
            ->name('users');

        Route::get('/users/{user}', [AdminUserManagementController::class, 'show'])
            ->name('users.show');


        // Property Management

        Route::get('/properties', [AdminPropertyController::class, 'index'])
            ->name('properties.index');

        Route::get('/properties/pending', [AdminPropertyController::class, 'pending'])
            ->name('properties.pending');

        Route::get('/properties/approved', [AdminPropertyController::class, 'approved'])
            ->name('properties.approved');

        Route::get('/properties/rejected', [AdminPropertyController::class, 'rejected'])
            ->name('properties.rejected');

        Route::post('/properties/{property}/approve', [AdminPropertyController::class, 'approve'])
            ->name('properties.approve');

        Route::post('/properties/{property}/reject', [AdminPropertyController::class, 'reject'])
            ->name('properties.reject');

        Route::get('/properties/{property}/edit', [AdminPropertyController::class, 'edit'])
            ->name('properties.edit');

        Route::put('/properties/{property}', [AdminPropertyController::class, 'update'])
            ->name('properties.update');

        Route::delete('/properties/{property}', [AdminPropertyController::class, 'destroy'])
            ->name('properties.destroy');

    });


// ==========================================
// SUPER ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'verified', 'role:super_admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Super Admin Dashboard

        Route::get('/dashboard', [SuperAdminController::class, 'index'])
            ->name('dashboard');


        // Admin Management

        Route::get('/admins', [AdminManagementController::class, 'index'])
            ->name('admins.index');

        Route::get('/admins/create', [AdminManagementController::class, 'create'])
            ->name('admins.create');

        Route::post('/admins', [AdminManagementController::class, 'store'])
            ->name('admins.store');

        Route::get('/admins/{admin}/edit', [AdminManagementController::class, 'edit'])
            ->name('admins.edit');

        Route::put('/admins/{admin}', [AdminManagementController::class, 'update'])
            ->name('admins.update');

        Route::delete('/admins/{admin}', [AdminManagementController::class, 'destroy'])
            ->name('admins.destroy');


        // User Management

        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}', [UserManagementController::class, 'show'])
            ->name('users.show');

        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserManagementController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');


        // Super Admin Property Management

        Route::get('/properties', [SuperAdminPropertyController::class, 'index'])
            ->name('properties.index');

        Route::get('/properties/pending', [SuperAdminPropertyController::class, 'pending'])
            ->name('properties.pending');

        Route::get('/properties/approved', [SuperAdminPropertyController::class, 'approved'])
            ->name('properties.approved');

        Route::get('/properties/rejected', [SuperAdminPropertyController::class, 'rejected'])
            ->name('properties.rejected');

        Route::post('/properties/{property}/approve', [SuperAdminPropertyController::class, 'approve'])
            ->name('properties.approve');

        Route::post('/properties/{property}/reject', [SuperAdminPropertyController::class, 'reject'])
            ->name('properties.reject');

        Route::get('/properties/{property}/edit', [SuperAdminPropertyController::class, 'edit'])
            ->name('properties.edit');

        Route::put('/properties/{property}', [SuperAdminPropertyController::class, 'update'])
            ->name('properties.update');

        Route::delete('/properties/{property}', [SuperAdminPropertyController::class, 'destroy'])
            ->name('properties.destroy');


        // Statistics

        Route::get('/statistics', [SuperAdminController::class, 'statistics'])
            ->name('statistics');

    });


// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

require __DIR__.'/auth.php';