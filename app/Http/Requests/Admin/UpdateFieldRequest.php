<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:100'],
            'type'          => ['required', 'in:indoor,outdoor'],
            'description'   => ['nullable', 'string'],
            'open_time'     => ['required', 'date_format:H:i'],
            'close_time'    => ['required', 'date_format:H:i', 'after:open_time'],
            'weekday_price' => ['required', 'numeric', 'min:0'],
            'weekend_price' => ['required', 'numeric', 'min:0'],
            'photos'        => ['nullable', 'array'],
            'photos.*'      => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'close_time.after' => 'Jam tutup harus setelah jam buka.',
            'photos.*.max'     => 'Ukuran foto maksimal 2MB.',
            'photos.*.mimes'   => 'Format foto harus JPG atau PNG.',
        ];
    }
}
