<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use App\Models\Bidang;
use App\Models\Template;
use App\Models\Lampiran;
use App\Http\Requests\PengajuanStore;
use App\Http\Requests\PengajuanUpdate;
use App\Http\Requests\PengajuanDelete;
use App\Http\Requests\PengajuanSend;

class DesaPengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->spp != null) {
            Pengajuan::where('user_id', Auth::user()->id)
            ->where('nomor', $request->spp)
            ->first()
            ->update(['notif' => null]);
        }
        return view('desa.rekom');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sumberdana = Template::with('sumber')->get();
        $bidang = Bidang::all();
        return view('desa.resource.pengajuan.create', compact('sumberdana', 'bidang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PengajuanStore $request)
    {
        $input = [
            'uuid' => Str::uuid(),
            'user_id' => Auth::user()->id,
            'unit_id' => Auth::user()->unit_id,
            'sumberdana_id' => Sumberdana::where('uuid', $request->sumberdana)->first()->id,
            'bidang_id' => Bidang::where('uuid', $request->bidang)->first()->id,
            'judul' => $request->nama,
            'nomor' => $request->nomor,
            'nilai' => $request->nilai,
            // 'dlmhuruf' => ucwords(strtolower($request->dlmhuruf)),
            'dlmhuruf' => Number::spell($request->nilai, locale: 'id')." Rupiah",
            'tahun_anggaran' => date('Y'),
            'status' => 'draft',
        ];

        $save = Pengajuan::create($input);

        return response()->json([
            'success' => true,
            'uuid' => $save->uuid,
            'message' => 'Pengajuan berhasil disimpan',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ta = session('ta');
        switch ($id) {
            case 'api':
                $d = Pengajuan::where('user_id', Auth::user()->id)
                ->where('unit_id', Auth::user()->unit_id)
                ->where('status', '<>', 'selesai')
                ->where('tahun', $ta)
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
                break;
            default:
                abort(404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $p = Pengajuan::where('uuid', $id)->where('user_id', Auth::user()->id)->first();
        if ($p->status == "draft" ||  $p->status == "revisi") {
            $data = $p;
            $sumberdana = Template::with('sumber')->get();
            $bidang = Bidang::all();
            return view('desa.resource.pengajuan.edit', compact('data', 'sumberdana', 'bidang'));
        }
        // else
        return redirect()->route('pengajuan.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PengajuanUpdate $request, string $id)
    {
        $p = Pengajuan::where('uuid', $id)
        ->withCount(['lampiran as revisi' => function ($query) {
            $query->where('status', '=', 'revisi');
        }])
        ->first();
        $data = [
            'judul' => $request->nama,
            'nomor' => $request->nomor,
            'nilai' => $request->nilai,
            // 'dlmhuruf' => ucwords(strtolower($request->dlmhuruf)),
            'dlmhuruf' => Number::spell($request->nilai, locale: 'id')." Rupiah",
            'sumberdana_id' => Sumberdana::where('uuid', $request->sumberdana)->first()->id,
            'bidang_id' => Bidang::where('uuid', $request->bidang)->first()->id
        ];

        if ($p->revisi == 0) {
            $data['status'] = 'draft';
        }

        $p->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Data pengajuan berhasil disimpan',
            'uuid' => $id
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function delete(PengajuanDelete $request)
    {
        $p = Pengajuan::where('uuid', $request->uuid)->where('user_id', Auth::user()->id)->first();

        if ($p->status != "draft") {
            return response()->json([
                'message' => 'Gagal menghapus pengajuan.',
                'errors' => array('file' => 'Pengajuan rekomendasi yang sudah dikirim tidak bisa dihapus.')
            ], 422);
        }

        $l = Lampiran::where('pengajuan_id', $p->id)->get();

        DB::beginTransaction();
        try {
            if ($l->count() > 0) {
                foreach ($l as $value) {
                    Storage::delete('public/'.$value->file);
                    $value->delete();
                }
            }
            $p->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dihapus',
            'id' => $p->uuid,
        ]);
    }

    public function send(PengajuanSend $request)
    {
        $request->kirim();
        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dikirim',
        ]);
    }
}
