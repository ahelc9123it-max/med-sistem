<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'honey_batch_id' => ['required', 'integer', 'exists:honey_batches.id,id'],
            'name' => ['required', 'string', 'max:150'],
            'weight_grams' => ['required', 'integer', 'gt:0'],
            'price' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'stock_quantity' => ['required', 'integer', 'gt:0'],
            'is_active' => ['required'],
        ];
    }
}
