<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Invoice",
 *     description="Invoice management"
 * )
 */
class InvoiceController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/invoice",
     *     tags={"Invoice"},
     *     summary="Get all invoices",
     *     @OA\Response(
     *         response=200,
     *         description="List of invoices"
     *     )
     * )
     */
    public function lists()
    {
        $invoices = Invoice::all();
        return response()->json([
            'data' => $invoices,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice/add",
     *     tags={"Invoice"},
     *     summary="Create a new invoice",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id","total"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="total", type="number", format="float", example=10.30)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice created successfully"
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
            'user_id' => 'required|integer|exists:users,id',
            'total' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $invoice = Invoice::create($request->only(['user_id', 'total']));

        return response()->json([
            'new_data' => $invoice,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice/update",
     *     tags={"Invoice"},
     *     summary="Update an invoice",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="total", type="number", format="float", example=12.50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Invoice not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $invoice = Invoice::find($request->id);
        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found',
                'status_code' => 404,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|required|integer|exists:users,id',
            'total' => 'sometimes|required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $invoice->update($request->only(['user_id', 'total']));

        return response()->json([
            'updated_data' => $invoice,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice/delete",
     *     tags={"Invoice"},
     *     summary="Delete an invoice",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Invoice not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $invoice = Invoice::find($request->id);
        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found',
                'status_code' => 404,
            ], 404);
        }

        $invoice->delete();

        return response()->json([
            'deleted_data' => $invoice,
            'status_code' => 200,
        ]);
    }
}