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
use App\Http\Requests\KecamatanUserDesaCreateRequest;
use App\Http\Requests\KecamatanUserDesaUpdateRequest;
use App\Http\Requests\KecamatanUserDesaPassRequest;

class KecamatanUserDesaManagementController extends Controller
{
    public function index()
    {
        return view('kecamatan.userdesa');
    }

    public function showApi() //ajax respond
    {
        $user = DB::select('SELECT 
        users.uuid AS DT_RowId,
        users.id,
        units.nama as desa,
        units.uuid as unit_uuid,
        users.name,
        users.jabatan, 
        users.hp, 
        users.email, 
        users.role,
        users.photo,
        users.unit_id
        FROM users
        JOIN units ON users.unit_id = units.id
        WHERE units.tipe = "desa"');

        $data = collect($user);
        return response()->json([
            'data'    => $data->values()
        ]);
    }

    public function createApi(KecamatanUserDesaCreateRequest $request)
    {
        User::create(array_merge($request->validated(), ['uuid' => Str::uuid(), 'unit_id' => Unit::where('uuid', $request->unit_uuid)->first()->id, 'status' => '1']));

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function updateApi(KecamatanUserDesaUpdateRequest $request)
    {
        User::where('uuid', $request->uuid)->first()->update(array_merge($request->validated(), ['unit_id' => Unit::where('uuid', $request->unit_uuid)->first()->id]));

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function passwordApi(KecamatanUserDesaPassRequest $request)
    {
        User::where('uuid', $request->uuid)->first()->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }

    public function deleteApi(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:users',
        ], [
            'uuid.required' => "Data tidak lengkap",
            'uuid.exists' => "Data user tidak ditemukan",
        ]);

        $user = User::where('uuid', $request->uuid)->first();
        $pengajuan = Pengajuan::where('user_id', $user->id)->get();

        DB::beginTransaction();
        try {
            $user->delete();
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
            'message' => 'Data user berhasil dihapus',
        ]);
    }
}
