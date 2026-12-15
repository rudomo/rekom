<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OperatorStore extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'exists:users,uuid'],
            'template.*' => ['required', 'exists:sumberdanas,uuid']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => "Nama user harus dipilih",
            'name.exists' => "Nama user tidak ditemukan",
            'template.required' => "Sumber dana harus diisi",
            'template.*' => "Sumberdana tidak ditemukan",
        ];
    }
}
