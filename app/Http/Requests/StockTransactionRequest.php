<?php

namespace App\Http\Requests;

use App\Models\Lamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StockTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lamp_id' => ['required', 'integer', 'exists:lamps,id'],
            'type' => ['required', Rule::in(['in', 'out', 'adjustment'])],
            'quantity' => ['required_if:type,in,out', 'nullable', 'integer', 'min:1', 'max:1000000'],
            'new_stock' => ['required_if:type,adjustment', 'nullable', 'integer', 'min:0', 'max:1000000'],
            'description' => ['nullable', 'string', 'max:500'],
            'transaction_date' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'lamp_id.required' => 'Lampu wajib dipilih.',
            'type.in' => 'Jenis transaksi tidak valid.',
            'quantity.required_if' => 'Jumlah stok wajib diisi.',
            'new_stock.required_if' => 'Stok akhir wajib diisi untuk penyesuaian.',
        ];
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('type') !== 'out' || ! $this->filled('lamp_id') || ! $this->filled('quantity')) {
                return;
            }

            $stock = Lamp::whereKey($this->input('lamp_id'))->value('stock');

            if ($stock !== null && (int) $this->input('quantity') > $stock) {
                $validator->errors()->add('quantity', 'Jumlah keluar melebihi stok tersedia.');
            }
        });
    }
}
