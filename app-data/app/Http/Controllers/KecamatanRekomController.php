<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
//---------------------------------------
use App\Models\User;
use App\Models\Unit;
use App\Models\Operator;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use App\Models\Bidang;
use App\Models\Template;
use App\Models\Lampiran;
use App\Models\Verifikator;
use App\Models\Masterchecklist;
use App\Models\Checklist;
//-------------
use App\Http\Requests\TerimaRequest;
use App\Http\Requests\TolakRequest;
use App\Http\Requests\PengajuanStatus;
use App\Http\Requests\UploadRekom;
use App\Http\Requests\ChecklistRequest;

// --------------------
class KecamatanRekomController extends Controller
{
    public function index(Request $request)
    {
        // $ver = Verifikator::where('user_id', Auth::user()->id)->latest()->first();
        // if ($request->spp != null) {
        //     Pengajuan::where('nomor', $request->spp)->first()->update(['notif' => null]);
        // }
        return view('kecamatan.rekom');
        // return view('kecamatan.rekom', compact('ver'));
    }

    public function desa(string $uuid)
    {
        $u = Unit::where('uuid', $uuid);
        if ($u->count() != 1) {
            return redirect()->route('kecamatan.rekom');
        }
        $unit = $u->first();
        return view('kecamatan.rekom-desa', compact('unit'));
    }

    public function show() //api
    {
        $tahun = session('ta');
        $d = Pengajuan::where('status', '<>', 'draft')
                ->where('status', '<>', 'selesai')
                ->where('tahun', $tahun)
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

    public function show2(string $uuid)
    {
        $tahun = session('ta');
        $unit = Unit::where('uuid', $uuid)->first();
        $d = Pengajuan::where('status', '<>', 'draft')->where('status', '<>', 'selesai')
                ->where('unit_id', $unit->id)
                ->where('tahun', $tahun)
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
        // return view('kecamatan.rekom');
    }

    public function terima(TerimaRequest $request)
    {
        $request->cekPengajuan();
        $request->terima();
        return response()->json([
            'success' => true,
            'message' => 'Lampiran diterima',
        ]);
    }

    public function tolak(TolakRequest $request)
    {
        $request->cekPengajuan();
        $request->tolak();
        return response()->json([
            'success' => true,
            'message' => 'Lampiran ditolak',
            'uuid' => $request->uuid,
            'catat' => $request->catatan,
        ]);
    }

    public function l_reset(TerimaRequest $request)
    {
        $request->cekPengajuan();
        $request->reset();
        return response()->json([
            'success' => true,
            'message' => 'Status lampiran berhasil direset.',
        ]);
    }

    public function test($uuid)
    {
        $p = Pengajuan::where('uuid', $uuid)
        ->whereHas('operator', function ($query) {
            $query->where('user_id', '=', Auth::user()->id);
        });
        if ($p->count() == 1 && $p->first()->status != 'selesai') {
            $p_id = $p->first()->id;
            $data = $p
            ->with('user')
            ->with('sumberdana')
            ->with('bidang')
            ->with('unit')
            ->with('syarat.lampiran', function ($query) use ($p_id) {
                $query->where('lampirans.pengajuan_id', '=', $p_id);
            })
            ->with('lampiran', function ($query) {
                $query->where('syarat_id', '=', null);
            })->first();
            return response()->json([
                'data' => $data
            ]);
        }
    }


    public function check(string $uuid)
    {
        $p = Pengajuan::where('uuid', $uuid)
        ->whereHas('operator', function ($query) {
            $query->where('user_id', '=', Auth::user()->id);
        });
        if ($p->count() == 1) {

            if ($p->first()->status == 'draft') {
                return redirect()->route('kecamatan.rekom');
            }
            // if ($p->first()->status == 'dikirim') {
            //     $p->first()->update(['status' => 'diperiksa', 'notif' => null]);
            // }
            $p_id = $p->first()->id;
            $data = $p
            ->with('user')
            ->with('unit')
            ->with('sumberdana')
            ->with('bidang')
            ->with('syarat.lampiran', function ($query) use ($p_id) {
                $query->where('lampirans.pengajuan_id', '=', $p_id);
            })
            ->with('lampiran', function ($query) {
                $query->where('syarat_id', '=', null);
            })->first();

            // checklist
            $mc = Masterchecklist::select(DB::raw('list, 0 as status'))->get();
            $chk = Checklist::where('pengajuan_id', $data->id);
            if ($chk->count() != 1) {
                Checklist::create(['pengajuan_id' => $data->id, 'checklist' => $mc]);
            }
            $dc = Checklist::where('pengajuan_id', $data->id)->first()->checklist;

            return view('kecamatan.rekom-periksa', compact('data', 'dc'));
        }
        return redirect()->route('kecamatan.rekom');
    }

    public function checklist(ChecklistRequest $request)
    {
        dd($request->all());
    }

    public function action(PengajuanStatus $request)
    {
        $request->ongoing();

        switch ($request->status) {
            case "diperiksa":
                // $request->alasa();
                $request->periksa();
                return response()->json([
                    'success' => true,
                    'status' => 'diperiksa',
                    'message' => 'Pengajuan rekomendasi diperiksa!',
                    'uuid' => $request->uuid,
                    'spp' => Pengajuan::where('uuid', $request->uuid)->first()->nomor
                    ]);
                break;
            case "setuju":
                $request->cekLampiran();
                $request->setuju();
                return response()->json([
                    'success' => true,
                    'status' => 'disetujui',
                    'message' => 'Pengajuan rekomendasi disetujui!',
                    'uuid' => $request->uuid,
                    'spp' => Pengajuan::where('uuid', $request->uuid)->first()->nomor
                    ]);
                break;
            case "tolak":
                $request->alasan();
                $request->tolak();
                return response()->json([
                    'success' => true,
                    'status' => 'ditolak',
                    'message' => 'Pengajuan rekomendasi ditolak!',
                    'uuid' => $request->uuid,
                    'spp' => Pengajuan::where('uuid', $request->uuid)->first()->nomor
                    ]);
                break;
            case "revisi":
                $request->alasan();
                $request->perbaikan();
                return response()->json([
                    'success' => true,
                    'status' => 'revisi',
                    'message' => 'Pengajuan rekomendasi dikembalikan!',
                    'uuid' => $request->uuid,
                    'spp' => Pengajuan::where('uuid', $request->uuid)->first()->nomor
                    ]);
                break;
        }


    }



    public function reset(PengajuanStatus $request)
    {
        $request->reset();
        return response()->json([
            'success' => true,
            'message' => 'Status pengajuan direset!',
            'uuid' => $request->uuid,
            'catatan' => $request->catatan,
            ]);
    }

    public function selesai(PengajuanStatus $request)
    {
        $request->selesai();
        return response()->json([
            'success' => true,
            'status' => 'selesai',
            'message' => 'Pengajuan pengajuan selesai!',
            'uuid' => $request->uuid,
            'spp' => Pengajuan::where('uuid', $request->uuid)->first()->nomor
            ]);
    }

    public function upload(UploadRekom $request)
    {
        $request->isPDF();
        $pengajuan = Pengajuan::where('uuid', $request->uuid)->first();
        $request->uploadFile($pengajuan);
        // $request->updateStatus($pengajuan);
        return response()->json([
            'success' => true,
            'message' => 'File surat rekomendasi berhasil diupload!',
            ]);
    }
}
