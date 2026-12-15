<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Syarat;

class TemplateUpdate extends FormRequest
{
    public function ifSyaratExist($id): bool
    {
        if (Syarat::where('id', $id)->count() == 0) {
            return false;
        }
        return true;
    }

    public function rules(): array
    {
        return [
            // 'sumberdana' => ['required', 'unique:templates,sumberdana_id', 'exists:sumberdanas,uuid'],
            'paragrafatas' => ['required'],
            'paragrafbawah' => ['required'],
            'file' => ['required', 'exists:masters,uuid'],
            'nama_laporan.*' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            // 'sumberdana.required' => "Sumber dana harus diisi",
            // 'sumberdana.unique' => "Template sudah ada",
            'paragrafatas.required' => "Paragraf harus diisi",
            'paragrafbawah.required' => "Paragraf harus diisi",
            'file.required' => "Master template harus dipilih",
            'nama_laporan.required' => "Dokumen lampiran harus diisi",
        ];
    }
}
