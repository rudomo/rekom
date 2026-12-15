<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Unit;
use App\Models\Unitattr;
use App\Http\Requests\KecProfilUpdateRequest;

class KecamatanProfileController extends Controller
{
    public function index()
    {
        return view('kecamatan.profile');
    }

    public function show()
    {
        // abort(404);
        $unit = DB::select('SELECT 
        u.nama,
        a.alamat,
        a.email,
        a.kodepos,
        a.telp,
        a.website,
        a.kepala,
        a.nip,
        a.kode,
        a.pangkat,
        a.st_kepala
        FROM units as u
        JOIN unitattrs as a ON a.unit_id = u.id
        WHERE u.id = "'.Auth::user()->unit_id.'"');

        return response()->json([
            'success' => true,
            'data'    => collect($unit)
        ]);
    }

    public function update(KecProfilUpdateRequest $req)
    {
        $unit = Unit::where('id', Auth::user()->unit_id)->where('tipe', 'kecamatan')->first();
        $unitattr = Unitattr::where('unit_id', Auth::user()->unit_id)->first();
        $unit->update($req->validated());
        $unitattr->update($req->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data kecamatan berhasil disimpan',
        ]);
    }
}
