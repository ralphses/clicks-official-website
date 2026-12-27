<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service' => ['required', 'string', 'in:Custom Software Development,Web & Mobile App Development,API & Systems Integration,AI & Business Automation,Cloud, DevOps & Infrastructure,Technology Consulting & Digital Transformation,General Enquiry'],
            'message' => ['required', 'string', 'max:5000'],
            'privacy_consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'privacy_consent' => 'privacy consent',
        ];
    }
}
