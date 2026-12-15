<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Models\User;

class KecamatanUserDesaPassRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'exists:users'],
            'password' => ['required', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'User tidak ditemukan',
            'uuid.exists' => 'User tidak ditemukan',
            'password.required' => 'Password harus diisi',
            'password.regex' => 'Password tidak benar',
        ];
    }
}
