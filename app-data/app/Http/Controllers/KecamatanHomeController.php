<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use Illuminate\Support\Facades\DB;

class KecamatanHomeController extends Controller
{
    public function index()
    {
        $ta = session('ta');
        $desa = Unit::where('tipe', 'desa')->count();
        $user = User::count();
        $p = Pengajuan::whereRaw("(status = 'disetujui' OR status = 'selesai') and tahun = ".$ta." ")->get();
        $rekom = $p->count();
        $sum = $p->sum('nilai');

        $pengajuan = Pengajuan::select('id', 'uuid', 'nomor', 'judul', 'unit_id', 'status', 'created_at')
        ->where('status', '<>', 'draft')
        ->where('tahun', $ta)
        ->with('unit', function ($query) {
            $query->select('id', 'nama');
        })
        ->whereHas('operator', function ($query) {
            $query->where('user_id', '=', Auth::user()->id);
        })
        ->orderBy('created_at', 'desc')->take(5)->get();
        // dd($pengajuan);
        return view('kecamatan.dashboard', compact('desa', 'user', 'rekom', 'sum', 'pengajuan'));
    }

    public function uang()
    {
        $ta = session('ta');
        $x = DB::select("SELECT 
        DATE_FORMAT(created_at, '%Y-%m') AS bulan,
        SUM(nilai) AS angka
        FROM 
        pengajuans
        WHERE tahun = '".$ta."' AND (status = 'selesai' OR status = 'disetujui')
        GROUP BY 
        DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY 
        bulan;");

        $count = DB::select("SELECT 
                        DATE_FORMAT(created_at, '%Y-%m') AS bulan, sumberdana_id, sum(nilai) as total 
                        FROM pengajuans 
                        WHERE (status = 'selesai' OR status = 'disetujui') and tahun = '".$ta."'
                        GROUP BY sumberdana_id, DATE_FORMAT(created_at, '%Y-%m') 
                        ORDER BY sumberdana_id, bulan;");

        $sd = DB::select("SELECT id, nama, singkat, bg FROM sumberdanas");

        $data = collect($x);
        $c = collect($count);
        $s = collect($sd);

        $d = [];
        $i = 0;
        foreach ($s as $dn) {
            $d[$i]['id'] = $dn->id;
            $d[$i]['label'] = $dn->singkat;
            $d[$i]['bg'] = $dn->bg;

            foreach ($data as $bl) {
                $value = $c->where('sumberdana_id', $dn->id)->where('bulan', $bl->bulan)->first();
                if ($value == null) {
                    $v = 0;
                } else {
                    $v = $value->total;
                }
                $d[$i]['data'][] = $v;
            }
            $i++;
        }

        foreach ($x as $y) {
            $y->bulan = date_format(date_create($y->bulan), "F");
        }


        return response()->json([
            'year' => $data->values(),
            'data' => $d
        ]);
    }

    public function sd()
    {
        $ta = session('ta');
        $sd = Sumberdana::select('id', 'singkat as nama', 'bg')
        ->orderBy('id', 'asc')
        ->withCount(['pengajuan' => function ($query) {
            $query->whereRaw("tahun = '".session('ta')."' AND (status = 'disetujui' OR status = 'selesai')");
        }])
        ->get();
        $t = $sd->sum('pengajuan_count');
        return response()->json([
           'data' => $sd,
           'total' => $t
        ]);
    }

    public function index_3()
    {
        $ta = session('ta');
        $sd = Sumberdana::select('id', 'singkat as nama', 'bg')->orderBy('id', 'asc')
        ->withSum(['pengajuan as total' => function ($query) {
            $query->whereRaw("tahun = '".session('ta')."' AND (status = 'disetujui' OR status = 'selesai')");
        }], 'nilai')
        ->get();
        $total = $sd->sum('total');
        return response()->json(
            [
            'data' => $sd,
            'total' => $total
        ]
        );
    }

    public function index_4()
    {
        $ta = session('ta');
        $bb = DB::select("SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan FROM pengajuans WHERE tahun = '".$ta."' AND (status = 'selesai' OR status = 'disetujui') GROUP BY DATE_FORMAT(created_at, '%Y-%m') order by bulan; ");
        $count = DB::select("SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, sumberdana_id, count(*) as total FROM pengajuans WHERE tahun = '".$ta."' AND (status = 'selesai' OR status = 'disetujui') GROUP BY sumberdana_id, DATE_FORMAT(created_at, '%Y-%m') order by sumberdana_id, bulan; ");
        $sd = DB::select("SELECT id, nama, singkat, bg FROM sumberdanas");

        $b = collect($bb);
        $c = collect($count);
        $s = collect($sd);

        $data = [];
        $bulan = [];
        $i = 0;
        foreach ($s as $dn) {
            $data[$i]['id'] = $dn->id;
            $data[$i]['label'] = $dn->singkat;
            $data[$i]['bg'] = $dn->bg;

            foreach ($b as $bl) {
                $value = $c->where('sumberdana_id', $dn->id)->where('bulan', $bl->bulan)->first();
                if ($value == null) {
                    $v = 0;
                } else {
                    $v = $value->total;
                }
                $data[$i]['data'][] = $v;
            }
            $i++;
        }

        foreach ($bb as $y) {
            $bulan[] = date_format(date_create($y->bulan), "F");
        }
        return response()->json(
            [
            'bulan' => $bulan,
            'data' => $data

        ]
        );
    }
}
