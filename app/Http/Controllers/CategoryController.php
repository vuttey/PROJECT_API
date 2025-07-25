<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Category",
 *     description="Category management"
 * )
 */
class CategoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/category",
     *     tags={"Category"},
     *     summary="Get all categories",
     *     @OA\Response(
     *         response=200,
     *         description="List of categories"
     *     )
     * )
     */
    public function lists()
    {
        try {
            $data = Category::all();
            return response()->json([
                'data' => $data,
                'status_code' => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'status_code' => 500,
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/category/add",
     *     tags={"Category"},
     *     summary="Create a new category",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","description"},
     *             @OA\Property(property="name", type="string", example="Beverages"),
     *             @OA\Property(property="description", type="string", example="All kinds of drinkable products such as tea, coffee, juice, and soft drinks.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Category created successfully"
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
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $category = Category::create($request->only(['name', 'description']));

        return response()->json([
            'new_data' => $category,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/category/update",
     *     tags={"Category"},
     *     summary="Update a category",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Snacks"),
     *             @OA\Property(property="description", type="string", example="All types of quick bites including chips, pastries, cookies, and light food items.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Category updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Category not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $category = Category::find($request->id);
        if (!$category) {
            return response()->json([
                'message' => 'Category not found',
                'status_code' => 404,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $category->update($request->only(['name', 'description']));

        return response()->json([
            'updated_data' => $category,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/category/delete",
     *     tags={"Category"},
     *     summary="Delete a category",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=3)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Category deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Category not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $category = Category::find($request->id);
        if (!$category) {
            return response()->json([
                'message' => 'Category not found',
                'status_code' => 404,
            ], 404);
        }

        $category->delete();

        return response()->json([
            'deleted_data' => $category,
            'status_code' => 200,
        ]);
    }
}