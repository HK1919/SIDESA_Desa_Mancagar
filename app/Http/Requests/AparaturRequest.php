<?php

namespace App\Http\Requests;

use App\Models\AparaturDesa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AparaturRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:120'],
            'posisi' => ['required', Rule::in(array_keys(AparaturDesa::POSISI_OPTIONS))],
            'urutan' => ['required', 'integer', 'min:1', 'max:99'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
