<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return UserResource::collection(User::has('products')->paginate());
    }

    /**
     * Display the specified resource.
     */
    public function show(User $author)
    {
        return new UserResource($author);
    }
}