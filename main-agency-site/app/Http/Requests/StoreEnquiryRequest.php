<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validation for the international contact form (/contact). */
class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $services = collect(config('content.services'))->pluck('slug')->push('other')->implode(',');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'country' => ['nullable', 'string', 'in:UAE,Australia,Other'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service' => ['nullable', 'string', 'in:'.$services],
            'budget' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'source' => ['nullable', 'string', 'max:120'],
            // Spam check: minimum time on the page (the hidden "website" honeypot is checked in the controller).
            'started_at' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please tell us your name.',
            'email.required' => 'Please add your email so we can reply.',
            'email.email' => 'That email address doesn’t look right.',
            'message.required' => 'Please tell us a little about your project.',
            'message.min' => 'A couple of sentences about your project helps us reply properly.',
        ];
    }
}
