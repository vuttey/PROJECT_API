<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="FakeStore API",
 *     version="1.0.0"
 * )
 *
 * @OA\Tag(
 *     name="Branch",
 *     description="Branch operations"
 * )
 *
 * @OA\Schema(
 *     schema="Branch",
 *     type="object",
 *     required={"id","name","location","contact_number","created_at"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Branch Norodom"),
 *     @OA\Property(property="location", type="string", example="Phnom Penh"),
 *     @OA\Property(property="contact_number", type="string", example="010100100"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-01-01T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", nullable=true, example="2025-02-02T12:00:00Z")
 * )
 */
class BranchController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/branch",
     *     tags={"Branch"},
     *     summary="Get all branches",
     *     @OA\Response(
     *         response=200,
     *         description="List of branches",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/Branch")
     *             ),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     )
     * )
     */
    public function lists(Request $request)
    {
        $data = Branch::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/branch/add",
     *     tags={"Branch"},
     *     summary="Create a new branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","location","contact_number"},
     *             @OA\Property(property="name", type="string", example="Branch Preah Monyvong"),
     *             @OA\Property(property="location", type="string", example="Phnom Penh"),
     *             @OA\Property(property="contact_number", type="string", example="010200200")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="new_data", ref="#/components/schemas/Branch"),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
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
            'name'           => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
        ]);

        $flatErrors = collect($validator->errors()->messages())->mapWithKeys(function ($messages, $field) {
            return [$field => $messages[0]];
        })->toArray();

        if ($validator->fails()) {
            return response()->json([
                'status'      => 'error',
                'errors'      => $flatErrors,
                'status_code' => 422,
            ], 422);
        }

        $branch = new Branch();
        $branch->name = $request->name;
        $branch->location = $request->location;
        $branch->contact_number = $request->contact_number;
        $branch->save();

        return response()->json([
            'status' => 'success',
            'new_data' => $branch,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/branch/update",
     *     tags={"Branch"},
     *     summary="Update a branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=3),
     *             @OA\Property(property="name", type="string", example="Branch Toulkork"),
     *             @OA\Property(property="location", type="string", example="Phnom Penh"),
     *             @OA\Property(property="contact_number", type="string", example="010300300")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch updated successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="updated_data", ref="#/components/schemas/Branch"),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Branch not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $branch = Branch::find($request->id);
        if (!$branch) {
            return response()->json([
                'status' => 'error',
                'message' => 'Branch not found',
                'status_code' => 404,
            ], 404);
        }

        if ($request->has('name')) {
            $branch->name = $request->name;
        }
        if ($request->has('location')) {
            $branch->location = $request->location;
        }
        if ($request->has('contact_number')) {
            $branch->contact_number = $request->contact_number;
        }
        $branch->save();

        return response()->json([
            'status' => 'success',
            'updated_data' => $branch,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/branch/delete",
     *     tags={"Branch"},
     *     summary="Delete a branch",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=4)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Branch deleted successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="deleted_data", ref="#/components/schemas/Branch"),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Branch not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $branch = Branch::find($request->id);
        if (!$branch) {
            return response()->json([
                'status' => 'error',
                'message' => 'Branch not found',
                'status_code' => 404,
            ], 404);
        }

        $branch->delete();

        return response()->json([
            'status' => 'success',
            'deleted_data' => $branch,
            'status_code' => 200,
        ]);
    }
}