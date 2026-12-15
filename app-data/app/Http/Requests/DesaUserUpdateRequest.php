<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class DesaUserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $r = (User::where('uuid', $this->uuid)->first()->unit_id == Auth::user()->unit_id) ? true : false;
        return $r;
    }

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
                         }),]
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
            'hp.required' => 'Harus diisi',
            'hp.digits_between' => 'Angka tanpa spasi',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.exists' => 'Jabatan tidak ditemukan',
        ];
    }
}
