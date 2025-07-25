<?php

namespace App\Http\Controllers;

use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="InvoiceItem",
 *     description="Invoice item management"
 * )
 */
class InvoiceItemController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/invoice-item",
     *     tags={"InvoiceItem"},
     *     summary="Get all invoice items",
     *     @OA\Response(
     *         response=200,
     *         description="List of invoice items"
     *     )
     * )
     */
    public function lists()
    {
        $items = InvoiceItem::all();
        return response()->json([
            'data' => $items,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice-item/add",
     *     tags={"InvoiceItem"},
     *     summary="Create a new invoice item",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"invoice_id","product_id","qty","price"},
     *             @OA\Property(property="invoice_id", type="integer", example=1),
     *             @OA\Property(property="product_id", type="integer", example=1),
     *             @OA\Property(property="qty", type="integer", example=2),
     *             @OA\Property(property="price", type="number", format="float", example=2.80)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice item created successfully"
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
            'invoice_id' => 'required|integer|exists:invoice,id',
            'product_id' => 'required|integer|exists:product,id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $item = InvoiceItem::create($request->only(['invoice_id', 'product_id', 'qty', 'price']));

        return response()->json([
            'new_data' => $item,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice-item/update",
     *     tags={"InvoiceItem"},
     *     summary="Update an invoice item",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="invoice_id", type="integer", example=1),
     *             @OA\Property(property="product_id", type="integer", example=1),
     *             @OA\Property(property="qty", type="integer", example=3),
     *             @OA\Property(property="price", type="number", format="float", example=3.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice item updated successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Invoice item not found"
     *     )
     * )
     */
    public function update(Request $request)
    {
        $item = InvoiceItem::find($request->id);
        if (!$item) {
            return response()->json([
                'message' => 'Invoice item not found',
                'status_code' => 404,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'invoice_id' => 'sometimes|required|integer|exists:invoice,id',
            'product_id' => 'sometimes|required|integer|exists:product,id',
            'qty' => 'sometimes|required|integer|min:1',
            'price' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }

        $item->update($request->only(['invoice_id', 'product_id', 'qty', 'price']));

        return response()->json([
            'updated_data' => $item,
            'status_code' => 200,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/invoice-item/delete",
     *     tags={"InvoiceItem"},
     *     summary="Delete an invoice item",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Invoice item deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Invoice item not found"
     *     )
     * )
     */
    public function delete(Request $request)
    {
        $item = InvoiceItem::find($request->id);
        if (!$item) {
            return response()->json([
                'message' => 'Invoice item not found',
                'status_code' => 404,
            ], 404);
        }

        $item->delete();

        return response()->json([
            'deleted_data' => $item,
            'status_code' => 200,
        ]);
    }
}