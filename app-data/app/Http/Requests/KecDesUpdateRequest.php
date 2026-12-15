<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

use App\Models\Unit;

class KecDesUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        // dd($this->uuid);
        return [
            // 'nama' => ['required', 'regex:/^[a-zA-Z ]*$/', Rule::unique(Unit::class)->ignore($this->id)]
            'nama' => ['required', 'regex:/^[a-zA-Z ]*$/', Rule::unique(Unit::class)->ignore($this->uuid, 'uuid')]
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama desa harus diisi",
            'nama.unique' => "Nama desa sudah ada",
            'nama.regex' => "Nama desa tidak benar"
        ];
    }
}
