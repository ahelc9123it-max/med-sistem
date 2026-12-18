<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderUpdateRequest extends FormRequest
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
            'user_id' => ['required', 'integer', 'exists:users.id,id'],
            'order_number' => ['required', 'string', 'max:40', 'unique:orders,order_number'],
            'status' => ['required', 'string', 'max:30'],
            'total_amount' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'shipping_address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
