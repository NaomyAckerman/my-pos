<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
                Rule::unique('products', 'name')->ignore($this->product?->id),
            ],
            'category_id' => 'required',
            'base_unit_id' => [
                Rule::requiredIf(!$this->product)
            ],
            'cost_price' => 'required|integer|min:0',
            'sell_price' => 'required|integer|min:0',
            'stock' => 'nullable|integer|min:0',
            'units' => 'nullable|array',
            'units.*.unit_id' => 'required|integer',
            'units.*.multiplier' => 'required|integer|min:1',
            'units.*.sell_price' => 'required|integer|min:0',
            'image' => 'nullable|mimes:png,jpg,jpeg',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nama',
            'image' => 'gambar',
            'category_id' => 'kategori',
            'base_unit_id' => 'satuan dasar',
            'cost_price' => 'harga beli',
            'sell_price' => 'harga jual',
            'stock' => 'stok',
            'units.*.unit_id' => 'satuan',
            'units.*.multiplier' => 'nilai',
            'units.*.sell_price' => 'harga',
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
