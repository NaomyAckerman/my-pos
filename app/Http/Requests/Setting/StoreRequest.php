<?php

namespace App\Http\Requests\Setting;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreRequest extends FormRequest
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
            'store_name' => 'required',
            'store_phone' => 'required',
            'store_address' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'store_name' => 'nama',
            'store_phone' => 'no telp',
            'store_address' => 'alamat',
        ];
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
