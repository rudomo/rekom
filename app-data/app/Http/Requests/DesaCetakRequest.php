<?php

namespace App\Http\Requests;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Pengajuan;
use App\Models\Unit;

class DesaCetakRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (Pengajuan::where('uuid', $this->uuid)->where('unit_id', $this->user()->unit_id)->count() == 1) {
            return true;
        }
        return false;
    }

    public function ambilData()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->where('unit_id', $this->user()->unit_id)->first();
        $k = Unit::where('tipe', 'kecamatan')->first();
        $u = $this->user()->unit;
        $a = $this->user()->unit->atr;
        $m = "app/PERMOHONAN.docx";
        $s = "permohonan-rekom-".$this->uuid.".docx";
        
        if ($a == null) {
            $response = response()->json([
                'message' => 'Missing data.',
                'errors' => array('data' => 'Data profil desa tidak ditemukan. Lengkapi data desa.')
            ], 422);
            throw new HttpResponseException($response);
        }
        return (object)['data' => $p,  'desa' => $u, 'atr' => $a, 'kecamatan' => $k, 'master' => $m, 'file' => $s];
    }

}
