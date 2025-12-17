<?php

namespace App\Policies;

use App\Models\User;

class SettingPolicy
{
    /**
     * Determine if user can view admin
     */
    public function viewAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if user can edit admin settings
     */
    public function editAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }
}
