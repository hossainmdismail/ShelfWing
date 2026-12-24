<?php

namespace App\Http\Requests;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^(?=.*\d)[0-9+(). \-]+$/'],
            'interest' => ['required', 'string', Rule::in(array_keys(ContactSubmission::interests()))],
            'listing' => ['nullable', 'string', 'max:2048', 'regex:~^(?:[a-z0-9]{10}|https?://[^\s]+)$~i'],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'listing.regex' => 'Enter a 10-character ASIN or a listing URL starting with https:// or http://.',
            'consent.accepted' => 'Please confirm that we may contact you about this enquiry.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('contact').'#contact-form';
    }
}
