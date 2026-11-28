<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20', 'unique:couriers'],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'level' => ['required', 'integer', 'between:1,5'],
        ];
    }
}