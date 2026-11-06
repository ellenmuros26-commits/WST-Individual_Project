<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ProductFilter;
use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use App\Models\User;

/**
 * @group User Products
 *
 * Manage the products that belong to one user.
 */
class UserProductsController extends APIController
{
    /**
     * List a user's products
     *
     * Returns a paginated list of the products of one user.
     */
    public function index(User $user, ProductFilter $filters)
    {
        return ProductResource::collection(
            Product::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }

    /**
     * Create a product for a user
     *
     * Creates a product whose author is the user in the URL.
     */
    public function store(StoreProductRequest $request, User $user)
    {
        if ($this->isAble('store', Product::class)) {
            return new ProductResource(
                Product::create($request->mappedAttributes(['user' => 'user_id']))
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Replace a user's product
     *
     * Replaces the whole product, but only if the policy allows it.
     */
    public function replace(ReplaceProductRequest $request, User $user, Product $product)
    {
        if ($this->isAble('replace', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * Update a user's product
     *
     * Updates only the fields that were sent, but only if the policy allows it.
     */
    public function update(UpdateProductRequest $request, User $user, Product $product)
    {
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * Delete a user's product
     *
     * Deletes the product, but only if the policy allows it.
     */
    public function destroy(User $user, Product $product)
    {
        if ($this->isAble('delete', $product)) {
            $product->delete();

            return $this->ok('Product successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}