<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Staff",
 *     description="Staff operations"
 * )
 */
class StaffController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/staff",
     *     tags={"Staff"},
     *     summary="Get all staff",
     *     @OA\Response(
     *         response=200,
     *         description="List of staff"
     *     )
     * )
     */
    public function lists()
    {
        $data = Staff::all();
        return response()->json([
            'data' => $data,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/staff/add",
     *     tags={"Staff"},
     *     summary="Create new staff",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"position_id","name","dob","pob","address","phone","nation_id_card"},
     *             @OA\Property(property="position_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Keo Mengkheang"),
     *             @OA\Property(property="gender", type="string", example="male"),
     *             @OA\Property(property="dob", type="string", format="date", example="2000-10-10"),
     *             @OA\Property(property="pob", type="string", example="Phnom Penh"),
     *             @OA\Property(property="address", type="string", example="No.12, Street 200, Phnom Penh"),
     *             @OA\Property(property="phone", type="string", example="010100000"),
     *             @OA\Property(property="nation_id_card", type="string", example="ID000000001")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Staff created successfully"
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
            'position_id'    => 'required|integer',
            'name'           => 'required|string|max:255',
            'gender'         => 'nullable|string|in:male,female',
            'dob'            => 'required|date',
            'pob'            => 'required|string',
            'address'        => 'required|string',
            'phone'          => 'required|string',
            'nation_id_card' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $staff = Staff::create($request->only([
            'position_id',
            'name',
            'gender',
            'dob',
            'pob',
            'address',
            'phone',
            'nation_id_card',
        ]));

        return response()->json([
            'new_data' => $staff,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/staff/update",
     *     tags={"Staff"},
     *     summary="Update staff",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="position_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Keo Mengkheang"),
     *             @OA\Property(property="gender", type="string", example="male"),
     *             @OA\Property(property="dob", type="string", format="date", example="2000-10-10"),
     *             @OA\Property(property="pob", type="string", example="Phnom Penh"),
     *             @OA\Property(property="address", type="string", example="No.12, Street 200, Phnom Penh"),
     *             @OA\Property(property="phone", type="string", example="010100000"),
     *             @OA\Property(property="nation_id_card", type="string", example="ID000000001")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Staff updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Staff not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $staff = Staff::find($request->id);
        if (!$staff) {
            return response()->json([
                'message' => 'Staff not found',
                'status_code' => 404,
            ], 404);
        }

        $staff->update($request->only([
            'position_id',
            'name',
            'gender',
            'dob',
            'pob',
            'address',
            'phone',
            'nation_id_card',
        ]));

        return response()->json([
            'updated_data' => $staff,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/staff/delete",
     *     tags={"Staff"},
     *     summary="Delete staff",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Staff deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Staff not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $staff = Staff::find($request->id);
        if (!$staff) {
            return response()->json([
                'message' => 'Staff not found',
                'status_code' => 404,
            ], 404);
        }

        $staff->delete();

        return response()->json([
            'deleted_data' => $staff,
            'status_code' => 200,
        ]);
    }
}