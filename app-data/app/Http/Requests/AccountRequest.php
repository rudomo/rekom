<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AccountRequest extends FormRequest
{
    public function update()
    {
        $user = Auth::user();
        $user->update(['name' => $this->name, 'email' => $this->email, 'hp' => $this->hp]);
    }
    public function passwordUpdate()
    {
        $user = Auth::user();
        $user->update(['password' => $this->password]);
    }

    public function profileValidation()
    {
        $rules = [
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore(Auth::user()->id, 'id')],
            'hp' =>  ['required', 'digits_between:8,14'],
        ];

        $customMessages = [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'email.unique' => 'Email sudah digunakan',
            'hp.required' => 'Harus diisi',
            'hp.digits_between' => 'Angka tanpa spasi',
        ];

        $this->validate($rules, $customMessages);
    }

    public function passwordValidation()
    {
        $rules = [
            'old_password' => ['required','current_password'],
            'password' => ['required','confirmed', Password::min(8)->letters()->numbers()]
        ];

        $customMessages = [
            'old_password.required' => 'Password harus diisi',
            'old_password.current_password' => 'Password salah',
            'password.required' => 'Password harus diisi',
            'password.confirmed' => 'Password tidak sama',
            'password.min' => 'Password minimal 8 karakter',
            'password.letters' => 'Password harus menggunakan minimal 1 huruf',
            'password.numbers' => 'Password harus menggunakan minimal 1 angka',
        ];

        $this->validate($rules, $customMessages);
    }

    // public function rules(): array
    // {
    //     return [
    //         'name' => ['required'],
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore(Auth::user()->id, 'id')],
    //         'hp' =>  ['required', 'digits_between:8,14'],
    //     ];
    // }

    // public function messages(): array
    // {
    //     return [
    //         'name.required' => 'Nama harus diisi',
    //         'email.required' => 'Email harus diisi',
    //         'email.email' => 'Email tidak benar',
    //         'email.unique' => 'Email sudah digunakan',
    //         'hp.required' => 'Harus diisi',
    //         'hp.digits_between' => 'Angka tanpa spasi',
    //     ];
    // }
}
