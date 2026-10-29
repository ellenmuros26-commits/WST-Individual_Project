<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\ProductResource;
use App\Models\Product;

class ProductController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('author')) {
            return ProductResource::collection(Product::with('author')->paginate());
        }

        return ProductResource::collection(Product::paginate());
    }

    public function show(Product $product)
    {
        if ($this->include('author')) {
            return new ProductResource($product->load('author'));
        }

        return new ProductResource($product);
    }
}