<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class LampiranUpdate extends FormRequest
{
    public function authorize()
    {
        if ($this->file->getClientOriginalExtension() != 'pdf') {
            $response = response()->json([
                'message' => 'Mime type and extension mismatch.',
                'errors' => array('file' => 'Mime type and extension mismatch. Tipe file harus Portable Document Format (.pdf)')
            ], 422);
            throw new HttpResponseException($response);
        }
        $p = Pengajuan::where('uuid', $this->uuid)->where('user_id', Auth::user()->id)->first();
        if ($p->status != "draft" && $p->status != "revisi") {
            return false;
        }
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required'],
            'file' => ['required','mimes:pdf','mimetypes:application/pdf']
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama dokumen harus diisi",
            'nama.unique' => "Dokumen dengan nama ini sudah ada",
            'file.required' => "File harus diisi",
            'file.mimes' => "Tipe file harus Portable Document Format (.pdf)",
            'file.mimetypes' => "Tipe file harus Portable Document Format (.pdf)",
        ];
    }
}
