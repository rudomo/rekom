<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use App\Models\Sumberdana;

class SumberDURequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', Rule::unique(Sumberdana::class)->ignore($this->uuid, 'uuid')],
            'singkat' => ['required', Rule::unique(Sumberdana::class)->ignore($this->uuid, 'uuid')],
            'bg' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Sumber dana harus diisi",
            'nama.unique' => "Sumber dana sudah ada",
            'singkat.required' => "Singkatan harus diisi",
            'singkat.unique' => "Singkatan sudah ada",
        ];
    }
}
