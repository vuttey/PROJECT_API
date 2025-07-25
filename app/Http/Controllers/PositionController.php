<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Position",
 *     description="Position operations"
 * )
 */
class PositionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/position",
     *     tags={"Position"},
     *     summary="Get all positions",
     *     @OA\Response(
     *         response=200,
     *         description="List of positions"
     *     )
     * )
     */
    public function lists()
    {
        $data = Position::all();
        return response()->json([
            'data' => $data,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/position/add",
     *     tags={"Position"},
     *     summary="Create a new position",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"branch_id","name"},
     *             @OA\Property(property="branch_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Manager"),
     *             @OA\Property(property="description", type="string", example="Oversees operations and staff.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position created successfully"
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
            'id'          => 'nullable|integer|unique:position,id',
            'branch_id'   => 'required|integer',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422
            ], 422);
        }

        $data = $request->only(['branch_id', 'name', 'description']);
        if ($request->filled('id')) {
            $data['id'] = $request->id;
        }

        $position = Position::create($data);

        return response()->json([
            'new_data' => $position,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/position/update",
     *     tags={"Position"},
     *     summary="Update a position",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="branch_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Updated Manager"),
     *             @OA\Property(property="description", type="string", example="Updated description")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Position not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $position = Position::find($request->id);
        if (!$position) {
            return response()->json([
                'message' => 'Position not found',
                'status_code' => 404,
            ], 404);
        }

        $position->update($request->only(['branch_id', 'name', 'description']));

        return response()->json([
            'updated_data' => $position,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/position/delete",
     *     tags={"Position"},
     *     summary="Delete a position",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Position not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $position = Position::find($request->id);
        if (!$position) {
            return response()->json([
                'message' => 'Position not found',
                'status_code' => 404,
            ], 404);
        }

        $position->delete();

        return response()->json([
            'deleted_data' => $position,
            'status_code' => 200,
        ]);
    }
}