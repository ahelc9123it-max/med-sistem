<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HoneyBatchUpdateRequest extends FormRequest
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
            'batch_code' => ['required', 'string', 'max:40', 'unique:honey_batches,batch_code'],
            'honey_type' => ['required', 'string', 'max:100'],
            'apiary_location' => ['required', 'string', 'max:150'],
            'harvested_at' => ['required', 'date'],
            'quantity_kg' => ['required', 'numeric', 'between:-999999.99,999999.99'],
            'status' => ['required', 'string', 'max:30'],
        ];
    }
}
