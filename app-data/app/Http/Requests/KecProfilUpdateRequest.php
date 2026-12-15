<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Unit;

class KecProfilUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // 'uuid' => ['required', 'exists:units,uuid'],
            'nama' => ['required'],
            'kode' => ['required'],
            'alamat' => ['required'],
            'kodepos' => ['required', 'digits:5'],
            'telp' =>  ['required'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'website' => ['required'],
            'kepala' => ['required'],
            'nip' => ['required'],
            'pangkat' => ['required'],
            'st_kepala' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'uuid.required' => 'User tidak ditemukan',
            'uuid.exists' => 'User tidak ditemukan',
            'nama.required' => 'Nama kecamatan harus diisi',
            'kode.required' => 'Kode perangkat daerah harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'kodepos.required' => 'Kodepos harus diisi',
            'kodepos.digits' => 'Kodepos harus 6 angka',
            'telp.required' => 'Nomor telepon harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'website.required' => 'Website harus diisi',
            'kepala.required' => 'Nama lengkap Camat harus diisi',
            'nip.required' => 'NIP Camat harus diisi',
            'pangkat.required' => 'Pangkat/golongan Camat harus diisi',
            'st_kepala.required' => 'Status jabatan Camat harus diisi',
        ];
    }
}
