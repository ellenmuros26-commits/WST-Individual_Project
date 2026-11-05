<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    public const CreateProduct = 'product:create';
    public const CreateOwnProduct = 'product:own:create';
    public const UpdateProduct = 'product:update';
    public const UpdateOwnProduct = 'product:own:update';
    public const ReplaceProduct = 'product:replace';
    public const DeleteProduct = 'product:delete';
    public const DeleteOwnProduct = 'product:own:delete';

    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    public static function getAbilities(User $user): array
    {
        if ($user->is_manager) {
            return [
                self::CreateProduct,
                self::UpdateProduct,
                self::ReplaceProduct,
                self::DeleteProduct,
                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        return [
            self::CreateOwnProduct,
            self::UpdateOwnProduct,
            self::DeleteOwnProduct,
        ];
    }
}