<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Masterchecklist;

class MchkRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'list' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'list.required' => "Nama desa harus diisi",
        ];
    }

    public function simpan()
    {
        Masterchecklist::updateOrCreate(['list' => $this->list], ['list' => $this->list]);
    }

    public function update()
    {
        $data = Masterchecklist::where('id', $this->id);
        $duplicate = Masterchecklist::where('id', '!=', $this->id)->where('list', $this->list);

        if ($duplicate->count() == 1) {
            $duplicate->first()->delete();
        }
        if ($data->count() == 1) {
            $data->first()->update(['list' => $this->list]);
        }
    }

    public function delete()
    {
        $count = Masterchecklist::where('id', $this->id)->count();
        if ($count != 1) {
            $response = response()->json([
                'message' => 'Invalid Request.',
                'errors' => array('message' => 'Gagal. Data tidak ditemukan')
            ], 422);
            throw new HttpResponseException($response);
        }
        Masterchecklist::where('id', $this->id)->first()->delete();
    }
}
