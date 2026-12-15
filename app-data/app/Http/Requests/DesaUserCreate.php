<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class DesaUserCreate extends FormRequest
{
    public function limit($n)
    {
        $jml = User::where('unit_id', Auth::user()->unit_id)->count();
        if ($jml >= $n) {
            $response = response()->json([
                'message' => 'Invalid data send',
                'errors' => array(
                    'fail' => 'Gagal. Tiap desa hanya bisa memiliki '.$n.' pengguna.',
                    'mesage' => 'Hubungi admin kecamatan untuk menambah pengguna.')
            ], 422);
            throw new HttpResponseException($response);
        }
        return $this;
    }

    public function create_user()
    {
        $data = array_merge($this->validated(), ['uuid' => Str::uuid(), 'unit_id' => Auth::user()->unit_id, 'status' => '1', 'role' => 'operator-desa']);
        $new = User::create($data);
        // return $new;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'hp' =>  ['required', 'digits_between:8,14'],
            'jabatan' => ['required',
                         Rule::exists('jabatans', 'nama')->where(function (Builder $query) {
                             return $query->where('tipe', 'desa');
                         }),],
            'password' => ['required', 'confirmed', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak benar',
            'email.unique' => 'Email sudah digunakan',
            'hp.required' => 'Harus diisi',
            'hp.digits_between' => 'Angka tanpa spasi',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.exists' => 'Jabatan tidak ditemukan',
            'password.required' => 'Password harus diisi',
            'password.confirmed' => 'Password tidak sama',
            'password.regex' => 'Password minimal 8 karakter, huruf dan angka',
        ];
    }
}
