<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class DesaUserPasswordRequest extends FormRequest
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
            'password' => ['required', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'User tidak ditemukan',
            'uuid.exists' => 'User tidak ditemukan',
            'password.required' => 'Password harus diisi',
            'password.regex' => 'Password harus minimal 8 karakter, harus berisi huruf dan angka',
        ];
    }
}
