<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('products')) {
            return UserResource::collection(User::has('products')->with('products')->paginate());
        }

        return UserResource::collection(User::has('products')->paginate());
    }

    /**
     * Display the specified resource.
     */
    public function show(User $author)
    {
        if ($this->include('products')) {
            return new UserResource($author->load('products'));
        }

        return new UserResource($author);
    }
}