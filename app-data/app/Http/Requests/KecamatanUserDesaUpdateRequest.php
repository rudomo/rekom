<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class KecamatanUserDesaUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'exists:users'],
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->uuid, 'uuid')],
            'hp' =>  ['required', 'digits_between:8,14'],
            'jabatan' => ['required',
                         Rule::exists('jabatans', 'nama')->where(function (Builder $query) {
                             return $query->where('tipe', 'desa');
                         }),],
            // 'unit_id' => ['required', 'exists:units,id'],
            'unit_uuid' => ['required',
                         Rule::exists('units', 'uuid')->where(function (Builder $query) {
                             return $query->where('tipe', 'desa');
                         }),],
            'role' => ['required','in:admin-desa,operator-desa']
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'User tidak ditemukan',
            'uuid.exists' => 'User tidak ditemukan',

            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'email.unique' => 'Email sudah digunakan',
            'hp.required' => 'Nomor HP harus diisi',
            'hp.digits_between' => 'Nomor HP tidak benar',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.exists' => 'Jabatan tidak ditemukan',
            'unit_uuid.required' => 'Desa tidak ditemukan',
            'unit_uuid.exists' => 'Desa tidak ditemukan',
            'role.in' => 'Hak akses harus dipilih',
        ];
    }
}
