<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Pengajuan;

class PengajuanUpdate extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->where('user_id', Auth::user()->id)->first();
        if ($p->status == "draft" || $p->status == "revisi") {
            return true;
        }
        return false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required'],
            'nomor' => ['required', Rule::unique(Pengajuan::class)->ignore($this->uuid, 'uuid')],
            'nilai' => ['required', 'numeric'],
            'sumberdana' => ['required', 'exists:sumberdanas,uuid'],
            'bidang' => ['required', 'exists:bidangs,uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => "Nama/uraian pengajuan harus diisi",
            'nomor.required' => "Nomor SPP harus diisi",
            'nomor.unique' => "Nomor SPP sudah diajukan",
            'nilai.required' => "Nilai pencairan harus diisi",
            'nilai.numeric' => "Nilai pencairan harus angka, tanpa titik koma",
            'nama.unique' => "Nama sumber dana sudah ada",
            'sumberdana' => "Sumber dana harus diisi",
            'bidang' => "Bidang kegiatan harus diisi",
        ];
    }
}
