<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Sumberdana;
use App\Models\Template;
use App\Http\Requests\SumberDCRequest;
use App\Http\Requests\SumberDURequest;

class KecamatanSumberDanaController extends Controller
{
    public function index()
    {
        return view('kecamatan.sumberdana');
    }

    public function show()
    {
        $d = DB::select('SELECT uuid AS DT_RowId, id, nama, singkat, bg FROM sumberdanas ');
        return response()->json([
            'data' => collect($d)->values()
        ]);
    }

    public function create(SumberDCRequest $request)
    {
        $unit = array_merge($request->validated(), ['uuid' => Str::uuid()]);
        Sumberdana::create($unit);
        return response()->json([
            'success' => true,
            'message' => 'Sumber dana berhasil disimpan',
        ]);
    }

    public function update(SumberDURequest $request)
    {
        $unit = Sumberdana::where('uuid', $request->uuid)->first();
        $unit->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Sumber dana berhasil disimpan',
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:sumberdanas,uuid',
        ], [
            'uuid.required' => "Data tidak lengkap",
            'uuid.exists' => "Desa tidak ditemukan",
        ]);

        $unit = Sumberdana::where('uuid', $request->uuid)->first();
        $template = Template::where('sumberdana_id', $unit->id)->first();
        DB::beginTransaction();
        try {
            $unit->delete();
            // Storage::delete($template->file);
            $template->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return response()->json([
            'success' => true,
            'message' => 'Sumber dana berhasil dihapus',
        ]);
    }
}
// Storage::delete("public/".$l->file);
