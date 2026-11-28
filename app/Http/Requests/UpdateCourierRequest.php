<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20', Rule::unique('couriers')->ignore($this->route('courier'))],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
        ];
    }
}
