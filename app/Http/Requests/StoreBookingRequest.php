<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $earliest = now()->addHours(2)->format('Y-m-d H:i:s');
        $latest = now()->addDays(60)->format('Y-m-d H:i:s');

        return [
            'scheduled_at' => ['required', 'date', 'after_or_equal:'.$earliest, 'before_or_equal:'.$latest],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'scheduled_at.required' => 'Choose a date and time for the job.',
            'scheduled_at.date' => 'Enter a valid date and time.',
            'scheduled_at.after_or_equal' => 'The date and time must be at least 2 hours from now. Past dates are not allowed.',
            'scheduled_at.before_or_equal' => 'You can book up to 60 days ahead.',
            'address.required' => 'Enter the address where the job will be done.',
            'address.min' => 'The address is too short. Include the barangay and street.',
            'description.required' => 'Describe the problem so the provider can prepare.',
            'description.min' => 'The description is too short. Please write at least 10 characters.',
            'description.max' => 'The description may not be longer than 1000 characters.',
        ];
    }
}
