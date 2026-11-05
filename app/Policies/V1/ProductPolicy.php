<?php

namespace App\Policies\V1;

use App\Models\Product;
use App\Models\User;
use App\Permissions\V1\Abilities;

class ProductPolicy
{
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateProduct)
            || $user->tokenCan(Abilities::CreateOwnProduct);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        if ($user->tokenCan(Abilities::UpdateProduct)) {
            return true;
        }

        if ($user->tokenCan(Abilities::UpdateOwnProduct)) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    public function replace(User $user, Product $product): bool
    {
        return $user->tokenCan(Abilities::ReplaceProduct);
    }

    public function delete(User $user, Product $product): bool
    {
        if ($user->tokenCan(Abilities::DeleteProduct)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DeleteOwnProduct)) {
            return $user->id === $product->user_id;
        }

        return false;
    }
}