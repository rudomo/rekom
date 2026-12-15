<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\KecamatanUserUpdateRequest;
use App\Http\Requests\KecamatanUserCreateRequest;
use App\Http\Requests\KecamatanUserPassRequest;

class KecamatanUserManagementController extends Controller
{
    public function index()
    {
        return view('kecamatan.userkecamatan');
    }

    public function showApi() //ajax respond
    {

        $user = DB::select('SELECT 
        users.uuid AS DT_RowId,
        users.id,
        users.id,
        units.nama as kecamatan,
        users.name,
        users.jabatan, 
        users.hp, 
        users.email, 
        users.role,
        users.photo,
        users.unit_id
        FROM users
        JOIN units ON users.unit_id = units.id
        WHERE units.tipe = "kecamatan"');

        $data = collect($user);
        // dd($data);
        return response()->json([
            'data'    => $data->values()
        ]);
    }

    public function createApi(KecamatanUserCreateRequest $request)
    {
        User::create(array_merge($request->validated(), ['uuid' => Str::uuid(), 'unit_id' => Auth::user()->unit_id, 'status' => '1']));

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function updateApi(KecamatanUserUpdateRequest $request)
    {
        $user = User::where('uuid', $request->uuid)->first();
        $user->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function passwordApi(KecamatanUserPassRequest $request)
    {
        $user = User::where('uuid', $request->uuid)->first();
        $user->update($request->validated());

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

        if ($request->id == Auth::user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal',
            ]);
        }

        $user = User::where('uuid', $request->uuid)->first();

        DB::beginTransaction();
        try {
            $user->delete();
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
