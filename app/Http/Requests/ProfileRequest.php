<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/[\s-]/', '', (string) $this->input('phone')),
            'notify_email' => $this->boolean('notify_email'),
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^(09|\+639)\d{9}$/'],
            'notify_email' => ['boolean'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'service_area' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Enter a Philippine mobile number such as 09171234567 or +639171234567.'];
    }
}
