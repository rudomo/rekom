<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Template;
use App\Models\Master;
use App\Models\Sumberdana;
use App\Models\User;
use App\Models\Unit;
use App\Models\Syarat;
use App\Http\Requests\TemplateCreateRequest;
use App\Http\Requests\TemplateUpdate;

class KecamatanTemplateController extends Controller
{
    public function index()
    {
        $sd = Sumberdana::all();
        $ms = Master::all();
        $us = User::where('unit_id', Auth::user()->unit_id)->get();

        return view('kecamatan.template', compact('sd', 'ms', 'us'));
    }

    public function show()
    {
        // $d = DB::select("SELECT uuid AS DT_RowId, id, nama, file, url FROM templates WHERE tipe = 'template'");
        $d = Template::select('uuid as DT_RowId', 'id', 'nama', 'file', 'url', 'paragrafatas', 'paragrafbawah', 'sumberdana_id', 'master_id')->with('syarat')->with('sumber')->with('master')->get();

        return response()->json([
            'data' => collect($d)->values()
        ]);
    }

    // public function create(TemplateRequestCreate $request)
    public function create(TemplateCreateRequest $request)
    {
        // dd($request->all());

        $master = Master::where('uuid', $request->file)->first();
        $sumberdana = Sumberdana::where('id', $request->sumberdana)->first();
        // $temp_storage = "temp/temp.docx";
        // $template = storage_path("app/".$master->file);
        // $tmp_file = storage_path("app/".$temp_storage);


        // $phpword = new \PhpOffice\PhpWord\TemplateProcessor($template);

        // foreach (explode("\n", $request->paragrafatas) as $i => $p) {
        //     $p1[] = array('paragraf_1' => $p, 'no_paragraf1' => $i + 1);
        // }

        // foreach (explode("\n", $request->paragrafbawah) as $i => $p) {
        //     $p2[] = array('paragraf_2' => $p, 'no_paragraf2' => $i + 1);
        // }

        // $phpword->cloneRowAndSetValues('paragraf_1', $p1);
        // $phpword->cloneRowAndSetValues('paragraf_2', $p2);

        // $phpword->saveAs($tmp_file);

        //-------------------
        // $kecamatan = Unit::where('id', Auth::user()->unit_id)->with('atr')->first();
        // $phpword = new \PhpOffice\PhpWord\TemplateProcessor($tmp_file);
        // $phpword->setValue('kec_nama_kapital', strtoupper($kecamatan->nama));
        // $phpword->setValue('kec_nama', ucfirst(strtolower($kecamatan->nama)));
        // $phpword->setValue('kec_alamat', $kecamatan->atr->alamat);
        // $phpword->setValue('kec_kodepos', $kecamatan->atr->kodepos);
        // $phpword->setValue('kec_telepon', $kecamatan->atr->telp);
        // $phpword->setValue('kec_website', $kecamatan->atr->website);
        // $phpword->setValue('kec_email', $kecamatan->atr->email);
        // $phpword->setValue('kec_email', $kecamatan->atr->email);
        // $phpword->setValue('pangkat_camat', $kecamatan->atr->pangkat);

        //var srikandi
        // $phpword->setValue('jabatan_pengirim', 'Camat '.ucfirst(strtolower($kecamatan->nama)));
        // $phpword->setValue('nama_pengirim', $kecamatan->atr->kepala);
        // $phpword->setValue('nip_pengirim', $kecamatan->atr->nip);

        $uuid = Str::uuid();
        // $filename = $uuid.".docx";

        // $phpword->saveAs(storage_path("app/".$filename));

        // $url = route('gview', $filename);


        $data = [   'nama' => $sumberdana->nama,
                    'uuid' => $uuid,
                    // 'file' => $filename,
                    // 'url' => $url,
                    'sumberdana_id' => $sumberdana->id,
                    'master_id' => $master->id,
                    'paragrafatas' => $request->paragrafatas,
                    'paragrafbawah' => $request->paragrafbawah,
                ];

        $new = Template::create($data);
        foreach ($request->nama_laporan as $d) {
            Syarat::create(['template_id' => $new->id, 'nama' => $d]);
        }



        // dd($new->id);


        // Storage::delete($temp_storage);

        // dd($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Template berhasil disimpan',
        ]);
    }

    public function update(TemplateUpdate $request)
    {
        // dd($request->all());
        $template = Template::uuid($request->uuid)->first();
        $master = Master::uuid($request->file)->first();
        // $tmp_storage = "temp/temp.docx";
        // $master_template = storage_path("app/".$master->file);
        // $tmp_file = storage_path("app/".$tmp_storage);

        // $phpword = new \PhpOffice\PhpWord\TemplateProcessor($master_template);

        // foreach (explode("\n", $request->paragrafatas) as $i => $p) {
        //     $p1[] = array('paragraf_1' => $p, 'no_paragraf1' => $i + 1);
        // }

        // foreach (explode("\n", $request->paragrafbawah) as $i => $p) {
        //     $p2[] = array('paragraf_2' => $p, 'no_paragraf2' => $i + 1);
        // }

        // $phpword->cloneRowAndSetValues('paragraf_1', $p1);
        // $phpword->cloneRowAndSetValues('paragraf_2', $p2);

        // $phpword->saveAs($tmp_file);

        // $kecamatan = Unit::where('id', Auth::user()->unit_id)->with('atr')->first();
        // $phpword = new \PhpOffice\PhpWord\TemplateProcessor($tmp_file);
        // $phpword->setValue('kec_nama_kapital', strtoupper($kecamatan->nama));
        // $phpword->setValue('kec_nama', ucfirst(strtolower($kecamatan->nama)));
        // $phpword->setValue('kec_alamat', $kecamatan->atr->alamat);
        // $phpword->setValue('kec_kodepos', $kecamatan->atr->kodepos);
        // $phpword->setValue('kec_telepon', $kecamatan->atr->telp);
        // $phpword->setValue('kec_website', $kecamatan->atr->website);
        // $phpword->setValue('kec_email', $kecamatan->atr->email);
        // $phpword->setValue('kec_email', $kecamatan->atr->email);
        // $phpword->setValue('pangkat_camat', $kecamatan->atr->pangkat);

        $uuid = Str::uuid();
        // $filename = $uuid.".docx";

        // $phpword->saveAs(storage_path("app/".$filename));
        // Storage::delete($template->file);

        // $url = route('gview', $filename);


        $data = [   //'file' => $filename,
                    // 'nama' => 'dfghn',
                    // 'url' => $url,
                    'master_id' => $master->id,
                    'paragrafatas' => $request->paragrafatas,
                    'paragrafbawah' => $request->paragrafbawah,
                ];

        $template->update($data);
        Syarat::where('template_id', $template->id)->delete();
        foreach ($request->nama_laporan as $i => $v) {
            if ($request->ifSyaratExist($i)) {
                Syarat::create(['template_id' => $template->id, 'nama' => $v]);
            } else {
                Syarat::create(['id' => $i, 'template_id' => $template->id, 'nama' => $v]);
            }
        }

        // Storage::delete($tmp_storage);

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil diupdate',
        ]);
    }

    public function delete(Request $request)
    {

        $request->validate([
            'uuid' => 'required|exists:templates,uuid',
        ], [
            'uuid.required' => "Data tidak ditemukan",
            'uuid.exists' => "Desa tidak ditemukan",
        ]);

        $t = Template::where('uuid', $request->uuid)->first();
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
}
