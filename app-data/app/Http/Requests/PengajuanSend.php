<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class PengajuanSend extends FormRequest
{
    public function authorize()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->where('user_id', Auth::user()->id)
        ->withCount('lampiran')
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->first();
        if ($p->status == 'ditolak' || $p->status == 'revisi') {
            $response = response()->json([
                'message' => 'Unauthorized',
                'errors' => array('message' => 'Gagal. Perbaiki pengajuan sebelum mengirim ulang.')
            ], 422);
            throw new HttpResponseException($response);
        } elseif ($p->status != 'draft') {
            $response = response()->json([
                'message' => 'Unauthorized',
                'errors' => array('message' => 'Gagal. Pengajuan sudah dikirim.')
            ], 422);
            throw new HttpResponseException($response);
        } elseif ($p->lampiran_count == 0) {
            $response = response()->json([
                'message' => 'Unauthorized',
                'errors' => array('message' => 'Gagal. Tidak ada lampiran.')
            ], 422);
            throw new HttpResponseException($response);
        } elseif ($p->tolak != 0) {
            $response = response()->json([
                'message' => 'Unauthorized',
                'errors' => array('message' => 'Gagal. Ada lampiran yang belum diperbaiki.')
            ], 422);
            throw new HttpResponseException($response);
        }
        return true;
    }

    public function kirim()
    {
        Pengajuan::where('uuid', $this->uuid)->first()->update(['status' => 'dikirim', 'notif' => 'in']);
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
            'uuid.required' => "Data tidak ditemukan.",
            'uuid.exists' => "Data tidak ditemukan.",
        ];
    }
}
