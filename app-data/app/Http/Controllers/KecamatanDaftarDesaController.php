<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Unit;
use App\Models\Pengajuan;
use App\Models\Lampiran;
use App\Http\Requests\KecDesCreateRequest;
use App\Http\Requests\KecDesUpdateRequest;

class KecamatanDaftarDesaController extends Controller
{
    public function index()
    {
        return view('kecamatan.daftardesa');
    }

    public function show()
    {
        $d = DB::select('SELECT uuid AS DT_RowId, id, uuid, nama FROM units WHERE tipe = "desa"');
        $data = collect($d);
        return response()->json([
            'data' => $data->values()
        ]);
    }

    public function create(KecDesCreateRequest $request)
    {
        $unit = array_merge($request->validated(), ['uuid' => Str::uuid(),'tipe' => 'desa']);
        Unit::create($unit);
        return response()->json([
            'success' => true,
            'message' => 'Data desa berhasil disimpan',
        ]);
    }

    public function update(KecDesUpdateRequest $request)
    {
        $unit = Unit::where('uuid', $request->uuid)->first();
        $unit->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Data desa berhasil disimpan',
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:units,uuid',
        ], [
            'uuid.required' => "Data tidak lengkap",
            'uuid.exists' => "Desa tidak ditemukan",
        ]);

        $unit = Unit::where('uuid', $request->uuid)->first();
        $user = User::where('unit_id', $unit->id)->get();
        $pengajuan = Pengajuan::where('unit_id', $unit->id)->get();

        DB::beginTransaction();
        try {
            $unit->delete();
            foreach ($user as $u) {
                $u->delete();
            }
            foreach ($pengajuan as $p) {
                $lampiran = Lampiran::where('pengajuan_id', $p->id)->get();
                foreach ($lampiran as $l) {
                    Storage::delete("public/".$l->file);
                    $l->delete();
                }
                $p->delete();
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data desa berhasil dihapus',
        ]);
    }


}
