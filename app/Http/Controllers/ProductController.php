<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Product",
 *     description="Product management"
 * )
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/product",
     *     tags={"Product"},
     *     summary="Get all products",
     *     @OA\Response(
     *         response=200,
     *         description="List of products"
     *     )
     * )
     */
    public function lists()
    {
        $products = Product::all();
        return response()->json([
            'data' => $products,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/product/add",
     *     tags={"Product"},
     *     summary="Create a new product",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","cost","price","category_id"},
     *             @OA\Property(property="name", type="string", example="Green Tea Latte"),
     *             @OA\Property(property="cost", type="number", format="float", example=1.50),
     *             @OA\Property(property="price", type="number", format="float", example=2.80),
     *             @OA\Property(property="image", type="string", example="green-tea-latte.jpg"),
     *             @OA\Property(property="description", type="string", example="A smooth blend of matcha green tea and milk."),
     *             @OA\Property(property="category_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product created successfully"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation failed"
     *     )
     * )
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:category,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $product = Product::create($request->only([
            'name', 'cost', 'price', 'image', 'description', 'category_id'
        ]));

        return response()->json([
            'new_data' => $product,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/product/update",
     *     tags={"Product"},
     *     summary="Update a product",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Green Tea Latte"),
     *             @OA\Property(property="cost", type="number", format="float", example=1.50),
     *             @OA\Property(property="price", type="number", format="float", example=2.80),
     *             @OA\Property(property="image", type="string", example="green-tea-latte.jpg"),
     *             @OA\Property(property="description", type="string", example="A smooth blend of matcha green tea and milk."),
     *             @OA\Property(property="category_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Product not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $product = Product::find($request->id);
        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
                'status_code' => 404,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'cost' => 'sometimes|required|numeric',
            'price' => 'sometimes|required|numeric',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|required|integer|exists:category,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $product->update($request->only([
            'name', 'cost', 'price', 'image', 'description', 'category_id'
        ]));

        return response()->json([
            'updated_data' => $product,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/product/delete",
     *     tags={"Product"},
     *     summary="Delete a product",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Product not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $product = Product::find($request->id);
        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
                'status_code' => 404,
            ], 404);
        }

        $product->delete();

        return response()->json([
            'deleted_data' => $product,
            'status_code' => 200,
        ]);
    }
}

