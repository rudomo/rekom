<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanStore extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required'],
            'nomor' => ['required', 'unique:pengajuans,nomor'],
            'nilai' => ['required', 'numeric'],
            // 'dlmhuruf' => ['required'],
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
            'dlmhuruf.required' => "Nilai dalam huruf harus diisi",
        ];
    }
}
