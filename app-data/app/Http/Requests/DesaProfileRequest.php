<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Unit;

class DesaProfileRequest extends FormRequest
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
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable'],
            'kepala' => ['required'],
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
            'email.email' => 'Email tidak benar',
            'kepala.required' => 'Nama lengkap Camat harus diisi',
        ];
    }



}
