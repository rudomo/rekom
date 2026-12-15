<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

use App\Models\User;

class KecamatanUserDesaCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'unit_uuid' => ['required',
                        Rule::exists('units', 'uuid')->where(function (Builder $query) {
                            return $query->where('tipe', 'desa');
                        }),],
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'hp' =>  ['required', 'digits_between:8,14'],
            'jabatan' => ['required',
                         Rule::exists('jabatans', 'nama')->where(function (Builder $query) {
                             return $query->where('tipe', 'desa');
                         }),],
            'role' => ['required','in:admin-desa,operator-desa'],
            'password' => ['required', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'unit_uuid.required' => 'Desa harus dipilih',
            'unit_uuid.exists' => 'Desa tidak ditemukan',
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'email.unique' => 'Email sudah digunakan',
            'hp.required' => 'Nomor HP harus diisi',
            'hp.digits_between' => 'Nomor HP tidak benar',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.exists' => 'Jabatan tidak ditemukan',
            'role.required' => 'Hak akses harus dipilih',
            'role.in' => 'Hak akses tidak benar',
            'password.required' => 'Password harus diisi',
            'password.regex' => 'Password tidak benar',
        ];
    }
}
