<?php

namespace App\Http\Requests\Acl;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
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
            'name' => [
                "required",
                Rule::unique('features', 'name')->ignore($this->feature?->id),
            ],
            'code' => [
                "required",
                Rule::unique('features', 'code')->ignore($this->feature?->id),
            ],
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nama',
            'code' => 'kode',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'icon' => 'warning',
            'title' => 'Form Tidak Valid!',
            'message' => 'Maaf, sepertinya ada beberapa kesalahan yang terdeteksi, silakan coba lagi.',
            'errors' => $validator->errors(),
        ]));
    }
}
