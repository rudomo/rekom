<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengajuan;

class PengajuanStatus extends FormRequest
{
    public function authorize(): bool
    {
        if (Auth::user()->role == 'admin-kecamatan' || Auth::user()->role == 'operator-kecamatan') {
            return true;
        }
        return false;
    }

    public function cekLampiran()
    {
        $p = Pengajuan::where('uuid', $this->uuid)
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->first();
        if ($p->tolak != 0) {
            $response = response()->json([
                'message' => 'Invalid data send',
                'errors' => array('fail' => 'Gagal, ada dokumen lampiran yang ditolak.')
            ], 403);
            throw new HttpResponseException($response);
        }
    }

    public function alasan()
    {
        if ($this->catatan == "" || $this->catatan == null) {
            $response = response()->json([
                'message' => 'Invalid data send',
                'errors' => array('catatan' => 'Alasan penolakan harus diisi.')
            ], 403);
            throw new HttpResponseException($response);
        }
    }

    public function ongoing()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        if ($p->status != 'selesai') {
            return true;
        }
        $response = response()->json([
            'message' => 'Request forbidden',
            'errors' => array('fail' => 'Pengajuan sudah selesai, status tidak dapat diubah.')
        ], 403);
        throw new HttpResponseException($response);
    }

    public function periksa()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        $p->update(['status' => 'diperiksa', 'catatan' =>  $this->catatan, 'notif' => 'out']);
    }

    public function setuju()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        $p->update(['status' => 'disetujui', 'catatan' =>  $this->catatan, 'notif' => 'out']);
    }

    public function selesai()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        $p->update(['status' => 'selesai', 'notif' => 'out']);
    }

    public function tolak()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        if (Storage::exists("rekomendasi/".$p->file)) {
            Storage::delete("rekomendasi/".$p->file);
        }
        $p->update(['status' => 'ditolak', 'catatan' => $this->catatan, 'file' => null, 'notif' => 'out']);
    }

    public function perbaikan()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        if (Storage::exists("rekomendasi/".$p->file)) {
            Storage::delete("rekomendasi/".$p->file);
        }
        $p->update(['status' => 'revisi', 'catatan' => $this->catatan, 'file' => null, 'notif' => 'out']);
    }

    public function reset()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        if ($p->file != null) {
            if (Storage::exists("rekomendasi/".$p->file)) {
                Storage::delete("rekomendasi/".$p->file);
            }
        }
        $p->update(['status' => 'diperiksa', 'file' => null, 'notif' => null]);
    }

    public function rules(): array
    {
        return [
            'uuid' => ['required', 'exists:pengajuans,uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid' => 'Gagal. Pengajuan tidak ditemukan.',
        ];
    }
}
