<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Every ability name in one place, plus the rule that decides who receives which.
 * Format: resource:action. "own" means "only for things I own".
 */
final class Abilities
{
    // Court abilities
    public const CreateCourt = 'court:create';
    public const CreateOwnCourt = 'court:own:create';
    public const UpdateCourt = 'court:update';
    public const UpdateOwnCourt = 'court:own:update';
    public const ReplaceCourt = 'court:replace';
    public const DeleteCourt = 'court:delete';
    public const DeleteOwnCourt = 'court:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives. The list is written into the
     * JWT at login, so the policies can read it without querying the database.
     */
    public static function getAbilities(User $user): array
    {
        // Managers may act on anything
        if ($user->is_manager) {
            return [
                self::CreateCourt,
                self::UpdateCourt,
                self::ReplaceCourt,
                self::DeleteCourt,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own courts
        return [
            self::CreateOwnCourt,
            self::UpdateOwnCourt,
            self::DeleteOwnCourt,
        ];
    }
}