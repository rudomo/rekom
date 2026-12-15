<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use App\Models\Operator;
use App\Models\Lampiran;
use App\Models\Pengajuan;

class TerimaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        $l = Lampiran::where('uuid', $this->uuid);
        if ($l->count() == 1) {
            $lampiran = $l->first();
            $pengajuan = $lampiran->pengajuan;
            if (Operator::where('user_id', Auth::user()->id)->where('sumberdana_id', $pengajuan->sumberdana_id)->count() == 1) {
                return true;
            }
        }
        return false;
    }

    public function cekPengajuan()
    {
        $l = Lampiran::where('uuid', $this->uuid)->first()->pengajuan->status;
        if ($l == 'disetujui' || $l == 'selesai') {
            $response = response()->json([
                'message' => 'Invalid data send',
                'errors' => array('fail' => 'Pengajuan sudah disetujui, status lampiran tidak bisa diubah.')
            ], 422);
            throw new HttpResponseException($response);
        }
    }

    public function terima()
    {
        $lampiran = Lampiran::where('uuid', $this->uuid)->first();
        $lampiran->update(['catatan' => null,'status' => 'diterima']);
    }

    public function reset()
    {
        $lampiran = Lampiran::where('uuid', $this->uuid)->first();
        $lampiran->update(['catatan' => null,'status' => 'ada']);
    }

    public function rules(): array
    {
        return [
            'uuid' => ['required', 'exists:lampirans,uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid' => "Data lampiran tidak ditemukan",
        ];
    }
}
