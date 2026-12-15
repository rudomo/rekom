<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Jabatan;
use App\Http\Requests\KecJabUpdateRequest;
use App\Http\Requests\KecJabCreateRequest;

class KecamatanJabatanController extends Controller
{
    public function jabatan($tipe)
    {
        return view('kecamatan.daftarjabatan', compact('tipe'));
    }

    public function show($tipe)
    {
        if ($tipe == 'kecamatan' || $tipe == 'desa') {
            $d = DB::select('SELECT uuid AS DT_RowId, id, uuid, nama FROM jabatans WHERE tipe = "'.$tipe.'" ORDER BY created_at DESC');
            $data = collect($d);
            return response()->json([
                'data'    => $data->values()
            ]);
        }
        abort(403);
    }

    public function create(KecJabCreateRequest $request)
    {
        Jabatan::create(array_merge($request->validated(), ['uuid' => Str::uuid()]));
        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil disimpan',
        ]);
    }

    public function update(KecJabUpdateRequest $request)
    {
        Jabatan::where('uuid', $request->uuid)->first()->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil disimpan',
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:jabatans',
        ], [
            'uuid.required' => "Data tidak lengkap",
            'uuid.exists' => "Jabatan tidak ditemukan",
        ]);

        DB::beginTransaction();
        try {
            Jabatan::where('uuid', $request->uuid)->first()->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data jabatan berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Gagal',
            ]);
        }
    }
}
