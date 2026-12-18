<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemUpdateRequest extends FormRequest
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
            'order_id' => ['required', 'integer', 'exists:orders.id,id'],
            'product_id' => ['required', 'integer', 'exists:products.id,id'],
            'quantity' => ['required', 'integer', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'subtotal' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
        ];
    }
}
