<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Unit;

class KecamatanArsipController extends Controller
{
    public function all(Request $request)
    {
        if (session('ta') == $request->tahun) {
            $tahun = $request->tahun;
            return view('kecamatan.arsip', compact('tahun'));
        }
        abort(403);
    }

    public function api(Request $request)
    {
        if (session('ta') == $request->tahun) {
            $d = Pengajuan::where('status', '=', 'selesai')->where('tahun', $request->tahun)
            ->select('*', 'uuid as DT_RowId')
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
            ->whereHas('operator', function ($query) {
                $query->where('user_id', '=', Auth::user()->id);
            })
            ->orderBy('id', 'desc')
            ->get();
            return response()->json([
                'data'    => $d->values()
            ]);
        }
        abort(403);
    }

    public function desa(Request $request)
    {
        if (session('ta') == $request->tahun) {
            $u = Unit::where('uuid', $request->uuid);
            if ($u->count() != 1) {
                return redirect()->route('kecamatan.arsip');
            }
            $unit = $u->first();
            $tahun = $request->tahun;
            return view('kecamatan.arsip-desa', compact('tahun', 'unit'));
        }
        abort(403);


    }

    public function api2(Request $request)
    {
        if (session('ta') == $request->tahun) {
            $u = Unit::where('uuid', $request->uuid)->first();
            $d = Pengajuan::where('status', '=', 'selesai')->where('tahun', $request->tahun)->where('unit_id', $u->id)
            ->select('*', 'uuid as DT_RowId')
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
            ->whereHas('operator', function ($query) {
                $query->where('user_id', '=', Auth::user()->id);
            })
            ->orderBy('id', 'desc')
            ->get();

            return response()->json([
                'data'    => $d->values()
            ]);
        }
        abort(403);
    }
}
