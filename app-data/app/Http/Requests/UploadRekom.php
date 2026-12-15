<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Pengajuan;
use App\Models\Operator;

class UploadRekom extends FormRequest
{
    public function authorize(): bool
    {
        $p = Pengajuan::where('uuid', $this->uuid);
        if ($p->count() == 1) {
            if (Operator::where('user_id', Auth::user()->id)->where('sumberdana_id', $p->first()->sumberdana_id)->count() == 1) {
                if ($p->first()->status == 'disetujui' || $p->first()->status == 'selesai') {
                    return true;
                }
            }
        }
        return false;
    }

    public function isPDF()
    {
        if ($this->validated()['file']->getClientOriginalExtension() != 'pdf') {
            return response()->json([
                'message' => 'Mime type and extension mismatch.',
                'errors' => array('file' => 'Mime type and extension mismatch. Tipe file harus PDF (.pdf)')
            ], 422);
        }
    }

    public function getFilename($p)
    {
        $filename = "rekomendasi-".$p->unit->nama."-".str_replace(" ", "-", $p->judul)."-".$this->uuid.".pdf";
        return $filename;
    }

    public function uploadFile($p)
    {
        if ($p->file != null) {
            File::delete(storage_path("app/rekomendasi/").$p->file);
        }
        $filename = $this->getFilename($p);
        $this->file->storeAs("rekomendasi/", $filename);
        $p->update(['file' => $filename]);
        // return $filename;
    }
    // public function updateStatus($p)
    // {
    //     if ($this->has('status')) {
    //         $p->update(['status' => 'selesai']);
    //     }
    // }

    public function rules(): array
    {
        return [
            'file' => ['required','mimes:pdf','mimetypes:application/pdf']
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => "File harus diisi",
            'file.mimes' => "Tipe file harus Portable Document Format (.pdf)",
            'file.mimetypes' => "Tipe file harus Portable Document Format (.pdf)",
        ];
    }
}
