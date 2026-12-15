<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Template;
use App\Models\Sumberdana;
use App\Models\Operator;
use App\Http\Requests\OperatorStore;
use App\Http\Requests\OperatorUpdate;

class KecamatanOperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::where('unit_id', Auth::user()->unit_id)->get();
        $template = Sumberdana::all();
        return view('kecamatan.operatorkecamatan', compact('user', 'template'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()//api respond
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OperatorStore $request)
    {
        $user = User::where('uuid', $request->name)->first();
        foreach ($request->template as $t) {
            $t = Sumberdana::where('uuid', $t)->first();
            $o = Operator::where('user_id', $user->id)->where('sumberdana_id', $t->id)->count();
            if ($o == null) {
                Operator::create(['uuid' => Str::uuid(), 'user_id' => $user->id, 'sumberdana_id' => $t->id]);
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Operator berhasil disimpan',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = DB::select('SELECT o.uuid as DT_RowId, o.id, u.uuid as user_uuid, o.user_id, u.name as nama_user, u.role, s.uuid as sumberdana_uuid, o.sumberdana_id, s.nama as nama_sumberdana
        FROM operators o, users u, sumberdanas s 
        WHERE u.id = o.user_id and o.sumberdana_id = s.id;');

        $data = collect($user);
        return response()->json([
            'data'    => $data->values()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $request->validate([
            'uuid' => 'required|exists:operators,uuid',
        ], [
            'uuid.required' => "Data tidak lengkap",
            'uuid.exists' => "Desa tidak ditemukan",
        ]);

        $o = Operator::where('uuid', $request->uuid)->first();

        DB::beginTransaction();
        try {
            $o->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Operator berhasil dihapus',
        ]);
    }
}
