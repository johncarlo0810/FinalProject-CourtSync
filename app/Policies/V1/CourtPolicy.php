<?php

namespace App\Policies\V1;

use App\Models\Court;
use App\Models\User;

/**
 * Authorization rules for courts. Each method returns true (allowed) or false (denied).
 */
class CourtPolicy
{
    /**
     * May this user update this court? Only its owner may (for now).
     */
    public function update(User $user, Court $court): bool
    {
        return $user->id === $court->user_id;
    }
}