<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Template;
use App\Models\Master;
use App\Http\Requests\TemplateRequestCreate;
use App\Http\Requests\TemplateRequestUpdate;
use App\Http\Requests\MchkRequest;

class KecamatanMasterController extends Controller
{
    public function index()
    {
        return view('kecamatan.master');
    }

    public function show()
    {
        $d = DB::select("SELECT uuid AS DT_RowId, id, nama, file, url FROM masters");
        return response()->json([
            'data' => collect($d)->values()
        ]);
    }

    public function create(TemplateRequestCreate $request)
    {
        if ($request->validated()['file']->getClientOriginalExtension() != 'docx') {
            return response()->json([
                'message' => 'Mime type and extension mismatch.',
                'errors' => array('file' => 'Mime type and extension mismatch. Tipe file harus Microsoft Word (.docx)')
            ], 422);
        }

        $uuid = Str::uuid();
        $filename =  $uuid.'.docx';
        $path = $request->validated()['file']->storeAs('/', $filename);
        $url = route('gview', ['file' => $path]);

        $master = ['nama' => $request->nama, 'uuid' => $uuid, 'tipe' => 'master', 'file' => $filename, 'url' => $url];

        Master::create($master);

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil disimpan',
        ]);
    }

    public function update(TemplateRequestUpdate $request)
    {
        $template = Master::where('uuid', $request->uuid)->first();

        if (array_key_exists('file', $request->validated())) {
            if ($request->validated()['file']->getClientOriginalExtension() != 'docx') {
                return response()->json([
                    'message' => 'Mime type and extension mismatch.',
                    'errors' => array('file' => 'Mime type and extension mismatch. Tipe file harus Microsoft Word (.docx)')
                ], 422);
            } else {
                Storage::delete($template->file);
                $uuid = Str::uuid();
                $filename =  $uuid.'.docx';
                $path = $request->validated()['file']->storeAs('/', $filename);
                $url = route('gview', ['file' => $path]);
                $master = ['nama' => $request->nama, 'file' => $filename, 'url' => $url];
            }
        } else {
            $master = ['nama' => $request->nama];
        }
        $template->update($master);
        return response()->json([
            'success' => true,
            'message' => 'Template berhasil disimpan',
        ]);
    }

    public function delete(Request $request)
    {

        $request->validate([
            'uuid' => 'required|exists:masters,uuid',
        ], [
            'uuid.required' => "Data tidak ditemukan",
            'uuid.exists' => "Data tidak ditemukan",
        ]);

        $t = Master::where('uuid', $request->uuid)->first();
        DB::beginTransaction();
        try {
            Storage::delete($t->file);
            $t->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil dihapus',
        ]);
    }
    // -----------------------------------------------------------------


    public function masterchecklist()
    {
        return view('kecamatan.masterchecklist');
    }

    public function mscshow()
    {
        $d = DB::select('SELECT id AS DT_RowId, id, list, ROW_NUMBER() OVER (ORDER BY (SELECT 1)) AS number FROM masterchecklists');
        $data = collect($d);
        return response()->json([
            'data' => $data->values()
        ]);
    }

    public function msccreate(MchkRequest $post)
    {
        $post->simpan();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ]);
    }

    public function mscupdate(MchkRequest $post)
    {
        $post->update();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ]);
    }

    public function mscdelete(MchkRequest $post)
    {
        $post->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
