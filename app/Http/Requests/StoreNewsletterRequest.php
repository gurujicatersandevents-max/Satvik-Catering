<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mail' => ['required', 'email', 'max:254'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'mail.required' => 'Please enter a valid email address.',
            'mail.email' => 'Please enter a valid email address.',
            'website.max' => 'Unable to process this request.',
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'ok' => false,
                'message' => $validator->errors()->first() ?: 'Please enter a valid email address.',
            ], 422));
        }

        parent::failedValidation($validator);
    }
}
