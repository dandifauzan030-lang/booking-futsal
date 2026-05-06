<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['nullable', 'string', 'in:transfer,cash'],
            'proof_image' => ['required_unless:payment_method,cash', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'proof_image.required_unless' => 'Bukti pembayaran wajib diupload jika memilih transfer.',
            'proof_image.mimes'    => 'File harus berformat JPG, PNG, atau PDF.',
            'proof_image.max'      => 'Ukuran file maksimal 5MB.',
        ];
    }
}
