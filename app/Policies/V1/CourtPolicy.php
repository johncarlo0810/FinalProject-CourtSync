<?php

namespace App\Policies\V1;

use App\Models\Court;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for courts. Each method returns true (allowed) or false (denied).
 * The rules read the abilities stored in the user's JWT.
 */
class CourtPolicy
{
    /**
     * May this user create a court? Needs the broad or the "own" create ability.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateCourt)
            || $user->tokenCan(Abilities::CreateOwnCourt);
    }

    /**
     * May this user update this court (PATCH)?
     */
    public function update(User $user, Court $court): bool
    {
        // Broad ability: any court
        if ($user->tokenCan(Abilities::UpdateCourt)) {
            return true;
        }

        // "Own" ability: only a court the user owns
        if ($user->tokenCan(Abilities::UpdateOwnCourt)) {
            return $user->id === $court->user_id;
        }

        return false;
    }

    /**
     * May this user replace this court (PUT)? Managers only.
     */
    public function replace(User $user, Court $court): bool
    {
        return $user->tokenCan(Abilities::ReplaceCourt);
    }

    /**
     * May this user delete this court?
     */
    public function delete(User $user, Court $court): bool
    {
        // Broad ability: any court
        if ($user->tokenCan(Abilities::DeleteCourt)) {
            return true;
        }

        // "Own" ability: only a court the user owns
        if ($user->tokenCan(Abilities::DeleteOwnCourt)) {
            return $user->id === $court->user_id;
        }

        return false;
    }
}