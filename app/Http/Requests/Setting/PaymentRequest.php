<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'midtrans' => 'boolean',
            'midtrans_server_key' => [
                'nullable',
                Rule::requiredIf($this->boolean('midtrans')),
                'string'
            ],
            'midtrans_client_key' => [
                'nullable',
                Rule::requiredIf($this->boolean('midtrans')),
                'string'
            ],
            'midtrans_production' => 'boolean',
            'xendit' => 'boolean',
            'xendit_secret_key' => [
                'nullable',
                Rule::requiredIf($this->boolean('xendit')),
                'string'
            ],
            'xendit_public_key' => [
                'nullable',
                Rule::requiredIf($this->boolean('xendit')),
                'string'
            ],
            'xendit_production' => 'boolean',
        ];
    }

    public function attributes()
    {
        return [
            'midtrans_server_key' => 'server key',
            'midtrans_client_key' => 'client key',
            'midtrans_production' => 'production mode',
            'xendit_secret_key' => 'secret key',
            'xendit_public_key' => 'public key',
            'xendit_production' => 'production mode',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'midtrans' => $this->boolean('midtrans'),
            'midtrans_production' => $this->boolean('midtrans_production'),
            'xendit' => $this->boolean('xendit'),
            'xendit_production' => $this->boolean('xendit_production'),
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'icon' => 'warning',
            'title' => 'Invalid Form!',
            'message' => 'Sorry, it seems there are some errors detected, please try again.',
            'errors' => $validator->errors(),
        ]));
    }
}
