<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class PengajuanDelete extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        if (Pengajuan::where('uuid', $this->uuid)->where('user_id', Auth::user()->id)->count() == 0) {
            return false;
        }
        return true;
    }

    public function rules(): array
    {
        return [

            'uuid' => ['required', 'exists:pengajuans,uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => "Data tidak ditemukan.",
            'uuid.exists' => "Data tidak ditemukan.",
        ];
    }
}
