<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Element\TextRun;
use App\Http\Requests\DesaCetakRequest;

class DesaCetakController extends Controller
{
    public function index(DesaCetakRequest $request)
    {
        $x = $request->ambilData();

        // dd($x);

        $doc = new TemplateProcessor(storage_path($x->master));
        $doc->setValue('kec_nama_kapital', strtoupper($x->kecamatan->nama));
        $doc->setValue('kec_nama', ucfirst(strtolower($x->kecamatan->nama)));
        $doc->setValue('desa_nama_kapital', strtoupper($x->desa->nama));
        $doc->setValue('desa_nama', ucfirst(strtolower($x->desa->nama)));
        $doc->setValue('desa_alamat', $x->atr->alamat);
        $doc->setValue('desa_kodepos', $x->atr->kodepos);
        $doc->setValue('desa_telepon', $x->atr->telp);
        if ($x->atr->website != null && $x->atr->email != null) {
            $doc->setValue('desa_website', "Laman ".$x->atr->website.", ");
            $doc->setValue('desa_email', "Pos-el ".$x->atr->email);
        } elseif ($x->atr->website != null && $x->atr->email == null) {
            $doc->setValue('desa_website', "Laman ".$x->atr->website);
            $doc->setValue('desa_email', '');
        } elseif ($x->atr->website == null && $x->atr->email != null) {
            $doc->setValue('desa_email', "Pos-el ".$x->atr->email);
            $doc->setValue('desa_website', '');
        } else {
            $doc->setValue('desa_website', '');
            $doc->setValue('desa_email', '');
        }
        $doc->setValue('tanggal_naskah', dateId(date("Y-m-j")));
        $doc->setValue('nomor_naskah', '400.10.2.4/KH/          /'.$x->atr->kode.'/'.date("Y"));
        $doc->setValue('nomor_spp', $x->data->nomor);
        $doc->setValue('judul', $x->data->judul);
        $doc->setValue('nilai', "Rp.".number_format($x->data->nilai, 0, ',', '.').",-");
        $doc->setValue('nilai_huruf', ucwords(strtolower($x->data->dlmhuruf)));
        $doc->setValue('kepala_desa', $x->atr->kepala);
        $doc->setValue('ttd_pengirim', '');
        // $doc->setValue('kec_alamat', $admin->unit->atr->alamat);

        $doc->saveAs(storage_path("app/temp/".$x->file));
        return response()->json([
            'success' => true,
            'message' => "Dokumen berhasil dibuat",
            'file' => $x->file
            ]);
    }

    public function download(DesaCetakRequest $request)
    {
        if (Storage::exists("temp/".$request->file)) {
            $save_location = storage_path("app/temp/".$request->file);
            return response()->download($save_location)->deleteFileAfterSend(true);
        }
        return abort(404);

    }
}
