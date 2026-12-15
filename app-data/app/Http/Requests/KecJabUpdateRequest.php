<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Models\Jabatan;

class KecJabUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'regex:/^[a-zA-Z ,]*$/', Rule::unique(Jabatan::class)->ignore($this->uuid, 'uuid')]
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama jabatan harus diisi",
            'nama.unique' => "Nama jabatan sudah ada",
            'nama.regex' => "Nama jabatan tidak benar"
        ];
    }
}
