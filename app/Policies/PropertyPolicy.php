<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Determine whether the user can view any properties.
     */
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    /**
     * Determine whether the user can view a property.
     */
    public function view(User $user, Property $property): bool
    {
        return $user->isActive() &&
            (
                $property->status === 'approved' ||
                $property->user_id === $user->id ||
                $user->isAdmin() ||
                $user->isSuperAdmin()
            );
    }

    /**
     * Determine whether the user can create properties.
     */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->role === 'user';
    }

    /**
     * Determine whether the user can update a property.
     */
    public function update(User $user, Property $property): bool
    {
        return $user->isActive() &&
            (
                $property->user_id === $user->id ||
                $user->isAdmin() ||
                $user->isSuperAdmin()
            );
    }

    /**
     * Determine whether the user can delete a property.
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->isActive() &&
            (
                $property->user_id === $user->id ||
                $user->isAdmin() ||
                $user->isSuperAdmin()
            );
    }

    public function restore(User $user, Property $property): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Property $property): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }
}