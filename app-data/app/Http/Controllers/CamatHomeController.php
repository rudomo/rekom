<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use Illuminate\Support\Facades\DB;

class CamatHomeController extends Controller
{
    public function index()
    {
        $desa = Unit::where('tipe', 'desa')->count();

        // $user = User::count();
        $p = Pengajuan::whereRaw("(status = 'disetujui' OR status = 'selesai')")->get();
        // $rekom = $p->count();
        $sum = $p->sum('nilai');

        $pengajuan = Pengajuan::select('id', 'uuid', 'nomor', 'judul', 'unit_id', 'status', 'created_at')
        ->where('status', '<>', 'draft')
        ->with('unit', function ($query) {
            $query->select('id', 'nama');
        })
        ->get();
        // dd($pengajuan);
        return view('camat.dashboard', compact('desa', 'sum', 'pengajuan'));
    }
}
