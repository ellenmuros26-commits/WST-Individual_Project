<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * @group Authors
 *
 * Read-only list of users who have products.
 */
class AuthorsController extends APIController
{
    /**
     * List authors
     *
     * Returns the users who have at least one product, with the filters and sorting from the URL.
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::has('products')->filter($filters)->paginate()
        );
    }

    /**
     * Show an author
     *
     * Shows one author. ?include=products also loads the author's products.
     */
    public function show(User $author)
    {
        if ($this->include('products')) {
            return new UserResource($author->load('products'));
        }

        return new UserResource($author);
    }
}