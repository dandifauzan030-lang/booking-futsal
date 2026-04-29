<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'field_id'   => ['required', 'exists:fields,id'],
            'date'       => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . now()->addDays(30)->toDateString()],
            'slots'      => ['required', 'array', 'min:1', 'max:4'],
            'slots.*'    => ['required', 'integer', 'min:0', 'max:23'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.after_or_equal'  => 'Tanggal booking tidak boleh di masa lalu.',
            'date.before_or_equal' => 'Booking maksimal 30 hari ke depan.',
            'slots.required'       => 'Pilih minimal 1 slot waktu.',
            'slots.min'            => 'Pilih minimal 1 slot waktu.',
            'slots.max'            => 'Maksimal booking 4 jam per transaksi.',
        ];
    }
}
