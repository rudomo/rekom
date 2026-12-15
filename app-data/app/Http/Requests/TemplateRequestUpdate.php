<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

use App\Models\Master;

class TemplateRequestUpdate extends FormRequest
{
    //master template
    public function rules(): array
    {
        return [
            'uuid' => ['required','exists:masters'],
            'nama' => ['required', Rule::unique(Master::class)->ignore($this->uuid, 'uuid')],
            'file' => ['mimes:docx','mimetypes:application/vnd.openxmlformats-officedocument.wordprocessingml.document']
        ];
    }

    public function messages(): array
    {
        return [
            'uuid' => "Template tidak ditemukan",
            'nama.required' => "Nama template harus diisi",
            'nama.unique' => "Nama template sudah ada",
            'file.mimes' => "Tipe file harus Microsoft Word (.docx)",
            'file.mimetypes' => "Tipe file harus Microsoft Word (.docx)",
        ];
    }
}
