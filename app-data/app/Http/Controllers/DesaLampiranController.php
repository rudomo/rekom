<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Syarat;
use App\Models\Lampiran;
use App\Http\Requests\LampiranUpload;
use App\Http\Requests\LampiranUpdate;
use App\Http\Requests\LampiranDelete;

class DesaLampiranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect()->route('pengajuan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LampiranUpload $request)
    {
        $p = Pengajuan::where('uuid', $request->uuid)->first();

        $uuid = Str::uuid();
        $filename =  Auth::user()->unit->nama."-".substr(preg_replace("/[^a-z0-9_\.\-]/i", "-", $request->nama), 0, 100)."-".$uuid.'.pdf';
        $path = $request->validated()['file']->storeAs('public/', $filename);

        $new = Lampiran::create([
            'nama' => $request->nama,
            'uuid' => $uuid,
            'pengajuan_id' => $p->id,
            'file' => $filename,
            'status' => 'ada',
            'syarat_id' => $request->sid]);

        $p =  Pengajuan::where('uuid', $request->uuid)
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->first();

        if ($p->tolak == 0) {
            $p->update(['status' => 'draft']);
        }


        $json = [
            'success' => true,
            'message' => 'Lampiran berhasil disimpan',
            'data' => [
                'status' => 'update',
                'nama' => $new->nama,
                'sid' => $new->syarat_id,
                'uuid' => $new->uuid,
                'file' => $new->file,
                'tolak' => $p->tolak,
            ]
        ];
        if ($request->sid == null) {
            $json['data']['status'] = 'create';
        }


        return response()->json($json);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $p = Pengajuan::where('uuid', $id)->where('user_id', Auth::user()->id)->first();

        $data = Pengajuan::where('uuid', $id)
        ->with('sumberdana')
        ->with('syarat')
        ->with('lampiran')
        ->with('bidang')
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->withCount(['lampiran as ada' => function ($query) {
            $query->where('status', '=', 'ada');
        }])
        ->first();

        if ($p != null && ($p->status == "draft" || $p->status == "revisi")) {
            return view('desa.lampiran', compact('data'));
        } else {
            return view('desa.detail', compact('data'));
        }
        // }
        // return redirect()->route('pengajuan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) //api
    {
        $data = Pengajuan::where('uuid', $id)->with('sumberdana')->with('syarat')->with('lampiran')->first();
        return response()->json([
            'data'    => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LampiranUpdate $request, string $id)
    {
        $uuid = Str::uuid();
        $filename =  Auth::user()->unit->nama."-".substr(preg_replace("/[^a-z0-9_\.\-]/i", "-", $request->nama), 0, 100)."-".$uuid.'.pdf';
        $path = $request->validated()['file']->storeAs('public', $filename);
        $l = Lampiran::where('uuid', $request->luuid)->first();

        DB::beginTransaction();
        try {
            Storage::delete('public/'.$l->file);
            $l->update([
                'file' => $filename,
                'status' => 'ada',
            ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        $p =  Pengajuan::where('uuid', $request->uuid)
        ->withCount(['lampiran as tolak' => function ($query) {
            $query->where('status', '=', 'ditolak');
        }])
        ->first();

        if ($p->tolak == 0) {
            $p->update(['status' => 'draft']);
        }

        $json = [
            'success' => true,
            'message' => 'Lampiran berhasil disimpan',
            'data' => [
                'status' => 'update',
                'uuid' => $request->luuid,
                'file' => $filename,
                'tolak' => $p->tolak
            ]
        ];
        return response()->json($json);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(LampiranDelete $request)
    {
        $o = Lampiran::where('uuid', $request->uuid)->first();
        DB::beginTransaction();
        try {
            Storage::delete('public/'.$o->file);
            $o->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Lampiran berhasil dihapus',
            'id' => $o->uuid,
            'sid' => $o->syarat_id,
        ]);
    }
}
