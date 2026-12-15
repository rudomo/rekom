<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Requests\DesaUserUpdateRequest;
use App\Http\Requests\DesaUserPasswordRequest;
use App\Http\Requests\DesaUserCreate;

class DesaUserManagementController extends Controller
{
    public function index()
    {
        return view('desa.user');
    }

    public function store(DesaUserCreate $request)
    {
        $request->limit(7)->create_user();

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function show() //ajax respond
    {
        $user = DB::select('SELECT 
        users.uuid AS DT_RowId,
        users.id,
        units.nama as desa,
        users.name,
        users.jabatan, 
        users.hp, 
        users.email, 
        users.role,
        users.unit_id
        FROM users
        JOIN units ON users.unit_id = units.id
        WHERE units.id = "'.Auth::user()->unit_id.'"');

        $data = collect($user);
        return response()->json([
            'data'    => $data->values()
        ]);
    }

    public function update(DesaUserUpdateRequest $request)
    {
        User::where('uuid', $request->uuid)->first()->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil disimpan',
        ]);
    }

    public function password(DesaUserPasswordRequest $request)
    {
        User::where('uuid', $request->uuid)->first()->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }
}
