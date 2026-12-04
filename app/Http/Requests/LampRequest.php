<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LampRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => is_string($this->input('sku')) ? strtoupper(trim($this->input('sku'))) : $this->input('sku'),
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'brand' => is_string($this->input('brand')) ? trim($this->input('brand')) : $this->input('brand'),
        ]);
    }

    public function rules(): array
    {
        $lampId = $this->route('lamp')?->id;

        return [
            'sku' => [
                'required', 'string', 'max:50',
                'regex:/^[A-Z0-9._-]+$/',
                Rule::unique('lamps', 'sku')->ignore($lampId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'lamp_type' => ['nullable', 'string', 'max:100'],
            'watt' => ['required', 'integer', 'min:0', 'max:10000'],
            'kelvin' => ['nullable', 'integer', 'min:1000', 'max:12000'],
            'light_color' => ['nullable', 'string', 'max:100'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'gte:purchase_price'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'Kode SKU wajib diisi.',
            'sku.unique' => 'Kode SKU sudah digunakan lampu lain.',
            'sku.regex' => 'SKU hanya boleh berisi huruf, angka, titik, dan tanda "-".',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'supplier_id.exists' => 'Supplier yang dipilih tidak valid.',
            'selling_price.gte' => 'Harga jual tidak boleh lebih rendah dari harga beli.',
            'kelvin.min' => 'Suhu warna minimal 1000K.',
            'kelvin.max' => 'Suhu warna maksimal 12000K.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
