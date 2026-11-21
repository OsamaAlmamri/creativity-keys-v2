<?php

namespace App\Policies;

use App\Models\User;

/**
 * Shared rules for site content managed in the admin panel.
 *
 * Admins are allowed everything by the Gate::before hook in
 * AppServiceProvider. Managers (and any other active staff role) may view,
 * create and edit content, but deleting is reserved for admins.
 */
abstract class StaffContentPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function update(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function delete(User $user): bool
    {
        return false;
    }
}
