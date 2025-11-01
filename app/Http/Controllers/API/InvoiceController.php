<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Http\Requests\InvoiceStoreRequest; // Will create this
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the invoices.
     * Includes pagination, searching, and customer filter.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Invoice::with('customer', 'user'); // Eager load customer and user who created it

        // Filter by customer
        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        // Filter by date range (e.g., from_date, to_date)
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }
        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        // Simple search (e.g., by customer name - requires join or eager loading and filtering)
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('customer', function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%');
            });
        }

        $invoices = $query->latest()->paginate(10); // Adjust pagination limit and sort order

        return response()->json($invoices);
    }

    /**
     * Store a newly created invoice in storage.
     * Handles total calculation and stock deduction.
     */
    public function store(InvoiceStoreRequest $request): JsonResponse
    {
        // Use a database transaction to ensure atomicity
        DB::beginTransaction();

        try {
            $total = 0;
            $invoiceItemsData = [];

            // Calculate total and prepare invoice items
            foreach ($request->input('items') as $item) {
                $product = Product::find($item['product_id']);

                if (!$product || $product->quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json(['message' => 'Insufficient stock for product: ' . ($product ? $product->name : 'ID ' . $item['product_id'])], 400);
                }

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $invoiceItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price, // Store current price
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Deduct stock
                $product->decrement('quantity', $item['quantity']);
            }

            // Create the invoice
            $invoice = Invoice::create([
                'customer_id' => $request->input('customer_id'),
                'total' => $total,
                'created_by' => $request->user()->id, // Assign the authenticated user
            ]);

            // Attach invoice items
            $invoice->invoiceItems()->createMany($invoiceItemsData);

            DB::commit();

            return response()->json(['message' => 'Invoice created successfully', 'invoice' => $invoice->load('customer', 'invoiceItems.product')], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create invoice', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json($invoice->load('customer', 'invoiceItems.product', 'user'));
    }
}