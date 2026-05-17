<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStockRequest extends FormRequest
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
            'item_id'  => 'required|exists:items,id',
            'type'     => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note'     => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required'  => 'Item wajib dipilih.',
            'item_id.exists'    => 'Item yang dipilih tidak valid.',
            'type.required'     => 'Tipe transaksi wajib dipilih.',
            'type.in'           => 'Tipe transaksi harus "Masuk" atau "Keluar".',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer'  => 'Jumlah harus berupa bilangan bulat.',
            'quantity.min'      => 'Jumlah minimal adalah 1.',
        ];
    }
}
