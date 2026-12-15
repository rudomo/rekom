<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Unit;

class KecamatanUserCreateRequest extends FormRequest
{
    // public function authorize(): bool
    // {
    //     $r = (Unit::where('id', $this->unit_id)->first()->id == Auth::user()->unit_id) ? true : false;
    //     return $r;
    // }

    public function rules(): array
    {
        return [
            // 'unit_id' => ['required',
            //              Rule::exists('units', 'id')->where(function (Builder $query) {
            //                  return $query->where('tipe', 'kecamatan');
            //              }),],
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'hp' =>  ['required', 'digits_between:8,14'],
            'jabatan' => ['required',
                         Rule::exists('jabatans', 'nama')->where(function (Builder $query) {
                             return $query->where('tipe', 'kecamatan');
                         })],
            'role' => ['required','in:admin-kecamatan,operator-kecamatan'],
            'password' => ['required', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$/']
        ];
    }

    public function messages(): array
    {
        return [
            // 'unit_id.required' => 'Unit tidak ditemukan',
            // 'unit_id.exists' => 'Unit tidak ditemukan',
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'email.unique' => 'Email sudah digunakan',
            'hp.required' => 'Nomor HP harus diisi',
            'hp.digits_between' => 'Nomor HP tidak benar',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.exists' => 'Jabatan tidak ditemukan',
            'role.required' => 'Hak akses harus dipilihan',
            'role.in' => 'Hak akses tidak benar',
            'password.required' => 'Password harus diisi',
            'password.regex' => 'Password tidak benar',
        ];
    }
}
