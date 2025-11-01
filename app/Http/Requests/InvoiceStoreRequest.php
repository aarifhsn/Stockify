<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Validate the customer ID exists in the database
            'customer_id' => ['required', 'integer', 'exists:customers,id'],

            // Validate the array of items
            'items' => ['required', 'array', 'min:1'],

            // Validate each item object within the array
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],

            // Note: price and subtotal are typically calculated and NOT validated 
            // from the frontend, as this could lead to fraud. We rely on the 
            // backend (InvoiceController) to fetch the true price.
        ];
    }

    /**
     * Custom error messages for clarity.
     */
    public function messages(): array
    {
        return [
            'customer_id.exists' => 'The selected customer does not exist.',
            'items.min' => 'You must include at least one item on the invoice.',
            'items.*.product_id.exists' => 'One of the selected products does not exist.',
            'items.*.quantity.min' => 'The quantity for a product must be at least 1.',
        ];
    }
}