<?php

namespace App\Policies;

use App\Models\Laundry;
use App\Models\User;

class LaundryPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Laundry $laundry): bool
    {
        return $user->isAdmin() || $user->id === $laundry->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Laundry $laundry): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Laundry $laundry): bool
    {
        return $user->isAdmin();
    }
}
