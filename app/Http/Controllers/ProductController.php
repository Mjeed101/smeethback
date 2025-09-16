<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductInfo;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{

public function index()
{
    try {
        $products = Product::with('productInfo')->get();
        // wrap in a resource collection:
        return ProductResource::collection($products);
    } catch (\Exception $e) {
        return response()
            ->json(['message'=>'Failed to fetch products', 'error'=>$e->getMessage()], 500);
    }
}

public function show($id)
{
    try {
        $item = Product::with('productInfo')->findOrFail($id);
        return new ProductResource($item);
    } catch (\Exception $e) {
        return response()
            ->json(['message'=>'Product not found', 'error'=>$e->getMessage()], 404);
    }
}


    public function store(Request $request)
    {
        try {
            $item = Product::create($request->all());
            return response()->json(['message' => 'Product created', 'product' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create product', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Product::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Product updated', 'product' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update product', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Product::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Product deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete product', 'error' => $e->getMessage()], 500);
        }
    }


}
