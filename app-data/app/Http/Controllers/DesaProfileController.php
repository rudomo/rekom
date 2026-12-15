<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Unit;
use App\Models\Unitattr;
use App\Http\Requests\DesaProfileRequest;

class DesaProfileController extends Controller
{
    public function index()
    {
        return view('desa.profile');
    }

    public function show()
    {
        if (Unitattr::where('unit_id', Auth::user()->unit_id)->count() == 1) {
            $unit = DB::select('SELECT 
            u.nama,
            a.alamat,
            a.email,
            a.kodepos,
            a.telp,
            a.website,
            a.kepala,
            a.kode
            FROM units as u
            JOIN unitattrs as a ON a.unit_id = u.id
            WHERE u.id = "'.Auth::user()->unit_id.'"');
        } else {
            $unit = DB::select('SELECT 
            u.nama
            FROM units as u
            WHERE u.id = "'.Auth::user()->unit_id.'"');
        }

        return response()->json([
            'success' => true,
            'data'    => collect($unit)
        ]);
    }

    public function update(DesaProfileRequest $req)
    {
        // $unit = Unit::where('id', Auth::user()->unit_id)->where('tipe', 'desa')->first();
        // $unitattr = Unitattr::where('unit_id', Auth::user()->unit_id)->first();
        Unit::updateOrCreate(
            ['id' => Auth::user()->unit_id],
            ['nama' => $req->nama]
        );
        Unitattr::updateOrCreate(
            ['unit_id' => Auth::user()->unit_id],
            $req->validated()
        );
        // $unit->update($req->validated());
        // $unitattr->update($req->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data desa berhasil disimpan',
        ]);
    }
}
