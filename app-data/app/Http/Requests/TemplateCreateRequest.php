<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateCreateRequest extends FormRequest
{
    //pengajuan template

    public function rules(): array
    {
        return [
            'sumberdana' => ['required', 'unique:templates,sumberdana_id', 'exists:sumberdanas,id'],
            'paragrafatas' => ['required'],
            'paragrafbawah' => ['required'],
            'file' => ['required', 'exists:masters,uuid'],
            'nama_laporan.*' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'sumberdana.required' => "Sumber dana harus diisi",
            'sumberdana.unique' => "Template sudah ada",
            'sumberdana.exists' => "exists",
            'paragrafatas.required' => "Paragraf harus diisi",
            'paragrafbawah.required' => "Paragraf harus diisi",
            'file.required' => "Master template harus dipilih",
            'nama_laporan.required' => "Dokumen lampiran harus diisi",
        ];
    }
}
