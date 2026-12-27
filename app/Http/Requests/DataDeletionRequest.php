<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DataDeletionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'platform' => ['nullable', 'string', 'max:150'],
            'data_requested' => ['required', 'string', 'max:255'],
            'details' => ['required', 'string', 'max:5000'],
            'authorization' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'data_requested' => 'data to be deleted',
            'authorization' => 'authorization confirmation',
        ];
    }
}
