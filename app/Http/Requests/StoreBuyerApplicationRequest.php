<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuyerApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        $phone = 'regex:/^(?=(?:\D*\d){6})[0-9+() .-]{6,40}$/';

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', $phone],
            'whatsapp' => ['nullable', 'string', $phone],
            'location' => ['required', 'string', 'max:255'],
            'application' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ];
    }
}
