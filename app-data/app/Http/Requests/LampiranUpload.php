<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class LampiranUpload extends FormRequest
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
        $p = Pengajuan::where('uuid', $this->uuid)->where('user_id', Auth::user()->id);
        if ($p->count() != 1) {
            $response = response()->json([
                'message' => 'Unauthorized.',
                'errors' => array('message' => 'Gagal. Pengajuan tidak ditemukan.')
            ], 401);
            throw new HttpResponseException($response);
        }
        if ($p->first()->status != "draft" && $p->first()->status != "revisi") {
            $response = response()->json([
                'message' => 'Unauthorized.',
                'errors' => array('message' => 'Gagal. Lampiran sudah tidak dapat ditambahkan.')
            ], 401);
            throw new HttpResponseException($response);
        }
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required',
            Rule::unique('lampirans', 'nama')->where(function (Builder $query) {
                return $query->where('pengajuan_id', Pengajuan::where('uuid', $this->uuid)->first()->id);
            })
        ],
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
