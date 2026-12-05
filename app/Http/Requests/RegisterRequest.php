<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^(09|\+639)\d{9}$/'],
            // Only customers and providers can self-register. Admins are seeded.
            'role' => ['required', Rule::in([User::ROLE_CUSTOMER, User::ROLE_PROVIDER])],
            'business_name' => ['nullable', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:100', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered.',
            'phone.regex' => 'Enter a Philippine mobile number such as 09171234567 or +639171234567.',
            'role.in' => 'Choose Customer or Service Provider.',
        ];
    }
}
