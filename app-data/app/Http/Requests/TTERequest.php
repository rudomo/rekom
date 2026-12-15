<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Pengajuan;
use App\Models\Operator;
use App\Models\Template;
use App\Models\Verifikator;
use App\Models\Checklist;
use App\Models\Masterchecklist;

class TTERequest extends FormRequest
{
    public function authorize(): bool
    {
        $p = Pengajuan::where('uuid', $this->uuid);
        if ($p->count() == 1) {
            if (Operator::where('user_id', Auth::user()->id)->where('sumberdana_id', $p->first()->sumberdana_id)->count() == 1) {
                return true;
            }
        }
        return false;
    }

    public function checkArrayNull()
    {
        foreach ($this->data as $data) {
            if (in_array(null, $data)) {
                $response = response()->json([
                    'message' => 'Invalid Request.',
                    'errors' => array('message' => 'Nama dan jabatan verifikator ada yang kosong.')
                ], 422);
                throw new HttpResponseException($response);
            }
        }
    }

    public function getVerifikator($sumberdana_id)
    {
        $v = Verifikator::where('user_id', $this->user()->id)->where('sumberdana_id', $sumberdana_id);
        if ($v->count() == 1) {
            $v->first()->update(['data' => $this->data]);
        } else {
            Verifikator::create(['user_id' => $this->user()->id, 'sumberdana_id' => $sumberdana_id, 'data' => $this->data]);
        }
        $p = Verifikator::where('user_id', $this->user()->id)->where('sumberdana_id', $sumberdana_id)->first();
        return $p->data;
    }

    public function status()
    {
        $p = Pengajuan::where('uuid', $this->uuid)->first();
        $valid = array('disetujui', 'selesai', 'diperiksa');
        if (in_array($p->status, $valid)) {
            return true;
        } else {
            $response = response()->json([
                'message' => 'Invalid Request.',
                'errors' => array('message' => 'Pengajuan belum disetujui.')
            ], 422);
            throw new HttpResponseException($response);
        }
    }

    public function getLampiran($id)
    {
        $lampiran = DB::select('SELECT
        nama as dokumen
        FROM lampirans
        WHERE pengajuan_id = '.$id.'
        AND status = "diterima"');
        $i = 1;
        $data = [];
        foreach ($lampiran as $k => $v) {
            $data[] = array('no' => $i, 'dokumen' => $v->dokumen);
            $i++;
        }
        return $data;
    }

    public function getChecklist($id)
    {
        if (Checklist::where('pengajuan_id', $id)->count() == 0) {
            $mc = Masterchecklist::select(DB::raw('list, 0 as status'))->get();
            Checklist::create(['pengajuan_id' => $id, 'checklist' => $mc]);
        }
        $r = Checklist::where('pengajuan_id', $id)->first();
        $i = 1;
        foreach ($r->checklist as $data) {
            switch ($data['status']) {
                case 1:
                    $s = 'Ada';
                    break;
                case 0:
                    $s = '';
                    break;
                default:
                    $s = '';
            }
            $d[] = array('i' => $i, 'lampiran' => $data['list'], 's' => $s);
            $i++;
        }

        $data = array('list' => $d, 'note' => $r->catatan);

        return $data;
    }

    public function getMaster($sumberdana_id)
    {
        $t = Template::where('sumberdana_id', $sumberdana_id)->first();
        return storage_path("app/".$t->master->file);
    }

    public function getTemplate($sumberdana_id)
    {
        $t = Template::where('sumberdana_id', $sumberdana_id)->first();
        return $t;
    }

    public function getSaveLocation($data, $tt, $type)
    {
        $filename = str_replace(array(" ",":","-"), "", $data->created_at)."-".$data->unit->nama."-".str_replace(array(" ",":","/","."), "-", $data->nomor)."-".$tt.".docx";
        if ($type == "storage") {
            return storage_path("app/temp/".$filename);
        } elseif ($type == "filename") {
            return $filename;
        }
    }


    // public function filename($data)
    // {
    //     $filename = str_replace('app/temp/', "", $data);

    //     return $filename;
    // }



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
