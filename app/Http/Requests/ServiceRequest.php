<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['required', 'exists:service_categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'base_price' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'base_price.gt' => 'The price must be more than PHP 0.',
            'base_price.max' => 'The price may not be more than PHP 100,000.',
            'description.min' => 'The description is too short. Please write at least 10 characters.',
        ];
    }
}
