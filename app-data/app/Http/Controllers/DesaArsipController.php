<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use App\Models\Bidang;
use App\Models\Template;
use App\Models\Lampiran;

class DesaArsipController extends Controller
{
    public function index(Request $request)
    {
        if ($request->spp != null) {
            Pengajuan::where('user_id', Auth::user()->id)->where('nomor', $request->spp)->first()->update(['notif' => null]);
        }
        $tahun = $request->tahun;
        return view('desa.arsip', compact('tahun'));
    }

    public function api(Request $request)
    {
        $d = Pengajuan::where('user_id', Auth::user()->id)
        ->where('unit_id', Auth::user()->unit_id)
        ->where('status', 'selesai')
        ->where('tahun_anggaran', $request->tahun)
        ->select('*', 'uuid as DT_RowId')
        ->with('unit')->with('sumberdana')
        ->with('lampiran')
        ->with('bidang')
        ->withCount('lampiran')
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->orderBy('id', 'desc')
        ->get();
        return response()->json([
            'data'    => $d->values()
        ]);

    }
}
