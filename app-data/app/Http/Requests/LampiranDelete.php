<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Pengajuan;
use App\Models\Lampiran;

class LampiranDelete extends FormRequest
{
    public function authorize(): bool
    {
        $l = Lampiran::where('uuid', $this->uuid)->with('pengajuan')->whereRelation('pengajuan', 'user_id', '=', Auth::user()->id);
        if ($l->count() != 1) {
            $response = response()->json([
                'message' => 'Unauthorized #1',
                'errors' => array('message' => 'Data lampiran tidak ditemukan.')
            ], 401);
            throw new HttpResponseException($response);
        }
        if ($l->first()->pengajuan->status != 'draft') {
            $response = response()->json([
                'message' => 'Unauthorized #2',
                // 'message' =>  ,
                'errors' => array('message' => 'Pengajuan sudah dikirim, lampiran tidak dapat dihapus.')
            ], 401);
            throw new HttpResponseException($response);
        }


        return true;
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
            'uuid.required' => "Data tidak ditemukan.",
            'uuid.exists' => "Data tidak ditemukan.",
        ];
    }
}
