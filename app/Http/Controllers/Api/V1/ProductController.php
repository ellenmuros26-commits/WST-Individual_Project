<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ProductFilter;
use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;

class ProductController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProductFilter $filters)
    {
        return ProductResource::collection(
            Product::filter($filters)->paginate()
        );
    }

    public function show(Product $product)
    {
        if ($this->include('author')) {
            return new ProductResource($product->load('author'));
        }

        return new ProductResource($product);
    }

    public function store(StoreProductRequest $request)
    {
        return new ProductResource(
            Product::create($request->mappedAttributes())
        );
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return $this->ok('Product successfully deleted');
    }

    public function replace(ReplaceProductRequest $request, Product $product)
    {
        $product->update($request->mappedAttributes());

        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}