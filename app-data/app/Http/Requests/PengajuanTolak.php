<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class PengajuanTolak extends FormRequest
{
    public function authorize(): bool
    {
        if (Auth::user()->role == 'admin-kecamatan' || Auth::user()->role == 'operator-kecamatan') {
            return true;
        }
        return false;
    }

    public function cekPengajuan()
    {
        // $l = Lampiran::where('uuid', $this->uuid)->first()->pengajuan->status;
        $l = Pengajuan::where('uuid', $this->uuid)->first()->status;
        if ($l == 'disetujui' || $l == 'selesai') {
            $response = response()->json([
                'message' => 'Invalid data send',
                'errors' => array('fail' => 'Gagal, pengajuan sudah '.$l)
            ], 422);
            throw new HttpResponseException($response);
        }
    }

    public function tolak()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        $p->update(['status' => 'ditolak', 'catatan' => $this->catatan, 'file' => null]);
    }

    public function rules(): array
    {
        return [
            'uuid' => ['required', 'exists:pengajuans,uuid'],
            'catatan' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid' => 'Gagal. Pengajuan tidak ditemukan.',
            'catatan' => 'Alasan penolakan harus diisi.',
        ];
    }
}
