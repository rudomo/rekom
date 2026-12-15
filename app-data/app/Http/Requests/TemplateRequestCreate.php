<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateRequestCreate extends FormRequest
{
    //master template

    public function rules(): array
    {
        return [
            'nama' => ['required', 'unique:masters'],
            'file' => ['required','mimes:docx','mimetypes:application/vnd.openxmlformats-officedocument.wordprocessingml.document']
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama template harus diisi",
            'nama.unique' => "Nama template sudah ada",
            'file.required' => "File harus diisi",
            'file.mimes' => "Tipe file harus Microsoft Word (.docx)",
            'file.mimetypes' => "Tipe file harus Microsoft Word (.docx)",
        ];
    }
}
