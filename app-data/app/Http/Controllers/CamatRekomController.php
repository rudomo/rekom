<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Unit;

class CamatRekomController extends Controller
{
    public function index(Request $request)
    {
        $for = $request->for;
        $uuid = $request->uuid;
        $desa = Unit::where('uuid', $uuid)->first();
        return view('camat.rekom', compact('for', 'uuid', 'desa'));
    }

    public function show(string $for, string $uuid) //api
    {
        if ($for == 'all') {
            $s = '';
        }
        if ($for == 'desa') {
            $desa = Unit::where('uuid', $uuid)->first();
            $s = "unit_id = '".$desa->id."' AND ";
        }
        $d = Pengajuan::select('*', 'uuid as DT_RowId')
                ->whereRaw($s." (status = 'diperiksa' OR status = 'disetujui')")
                ->with('user', function ($query) {
                    $query->select('id', 'unit_id', 'name', 'hp', 'jabatan', 'photo', 'email');
                })
                ->with('unit', function ($query) {
                    $query->select('id', 'nama');
                })
                ->with('sumberdana', function ($query) {
                    $query->select('id', 'nama', 'singkat', 'bg');
                })
                ->with('lampiran', function ($query) {
                    $query->select('id', 'pengajuan_id', 'nama', 'file', 'status', 'catatan', 'syarat_id');
                })
                ->with('bidang', function ($query) {
                    $query->select('id', 'nama');
                })
                ->withCount('lampiran')
                ->withCount(['lampiran as tolak' => function ($query) {
                    $query->where('status', '=', 'ditolak');
                }])
                ->withCount(['lampiran as perbaikan' => function ($query) {
                    $query->where('catatan', '!=', null);
                }])
                ->orderBy('id', 'desc')
                ->get();

        return response()->json([
            'data'    => $d->values()
        ]);
    }
}
