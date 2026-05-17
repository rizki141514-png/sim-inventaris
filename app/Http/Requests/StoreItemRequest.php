<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku'         => 'required|string|max:100|unique:items,sku',
            'unit'        => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Nama item wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'sku.required'         => 'SKU wajib diisi.',
            'sku.unique'           => 'SKU sudah digunakan oleh item lain.',
            'unit.required'        => 'Satuan wajib diisi.',
            'price.required'       => 'Harga wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'price.min'            => 'Harga tidak boleh negatif.',
        ];
    }
}
