<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SumberDCRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'unique:sumberdanas'],
            'singkat' => ['required', 'unique:sumberdanas'],
            'bg' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama sumber dana harus diisi",
            'nama.unique' => "Nama sumber dana sudah ada",
            'singkat.required' => "Singkatan harus diisi",
            'singkat.unique' => "Singkatan sudah ada",
        ];
    }
}
