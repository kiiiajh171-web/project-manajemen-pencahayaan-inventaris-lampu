<?php

namespace App\Http\Requests;

use App\Models\Lamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('customer_name'))) {
            $this->merge(['customer_name' => trim($this->input('customer_name'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['nullable', 'string', 'max:150'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.lamp_id' => ['required', 'integer', 'exists:lamps,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'method' => ['required', Rule::in(array_keys(config('payments.methods', [])))],
            'provider' => [
                Rule::requiredIf($this->input('method') === 'ewallet'),
                'nullable',
                Rule::in(array_keys(config('payments.ewallets', []))),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Minimal satu lampu harus ditambahkan.',
            'method.required' => 'Metode pembayaran wajib dipilih.',
            'method.in' => 'Metode pembayaran tidak valid.',
            'provider.required_if' => 'Penyedia e-wallet wajib dipilih.',
        ];
    }

    /**
     * @param  Validator<mixed>  $validator
     */
    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $discount = (float) ($this->input('discount') ?? 0);
            $subtotal = 0;

            foreach ($this->input('items', []) as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $price = Lamp::query()
                    ->whereKey((int) ($item['lamp_id'] ?? 0))
                    ->value('selling_price');

                $subtotal += (float) $price * (int) ($item['quantity'] ?? 0);
            }

            if ($discount > $subtotal) {
                $validator->errors()->add('discount', 'Diskon tidak boleh melebihi subtotal.');
            }
        });
    }
}
