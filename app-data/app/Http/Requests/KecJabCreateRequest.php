<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

class KecJabCreateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'regex:/^[a-zA-Z ,]*$/',
                         Rule::unique('jabatans', 'nama')->where(function (Builder $query) {
                             return $query->where('tipe', $this->tipe);
                         }),],
            'tipe' => ['required','in:desa,kecamatan']
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama jabatan harus diisi",
            'nama.unique' => "Nama jabatan sudah ada",
            'nama.regex' => "Nama jabatan tidak benar",
        ];
    }
}
