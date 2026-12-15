<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Sumberdana;
use Illuminate\Support\Facades\DB;

class DesaHomeController extends Controller
{
    public function index()
    {
        $user = User::where('unit_id', Auth::user()->unit_id)->count();
        $p = Pengajuan::where('unit_id', Auth::user()->unit_id)->whereRaw("(status = 'disetujui' OR status = 'selesai')")->get();
        $rekom = $p->count();
        $sum = $p->sum('nilai');

        $pengajuan = Pengajuan::select('id', 'uuid', 'nomor', 'judul', 'unit_id', 'status', 'created_at')
        ->where('user_id', Auth::user()->id)
        ->with('unit', function ($query) {
            $query->select('id', 'nama');
        })
        ->orderBy('created_at', 'desc')->take(4)->get();
        return view('desa.dashboard', compact('user', 'rekom', 'sum', 'pengajuan'));
    }

    public function chart1()
    {
        $sd = Sumberdana::select('id', 'singkat as nama', 'bg')
        ->orderBy('id', 'asc')
        ->withCount(['pengajuan' => function ($query) {
            $query->whereRaw("unit_id = '".Auth::user()->unit_id."' AND (status = 'disetujui' OR status = 'selesai') AND tahun = '".date('Y')."' ");
        }])
        ->get();
        $t = $sd->sum('pengajuan_count');
        return response()->json([
           'data' => $sd,
           'total' => $t
        ]);
    }

    public function chart2()
    {
        $sd = Sumberdana::select('id', 'singkat as nama', 'bg')->orderBy('id', 'asc')
        ->withSum(['pengajuan as total' => function ($query) {
            $query->whereRaw("tahun = '".date('Y')."' AND unit_id = '".Auth::user()->unit_id."' AND (status = 'disetujui' OR status = 'selesai')");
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

    public function chart3()
    {
        $x = DB::select("SELECT 
        DATE_FORMAT(created_at, '%Y-%m') AS bulan,
        SUM(nilai) AS angka
        FROM 
        pengajuans
        WHERE tahun = '".date('Y')."' AND unit_id = ".Auth::user()->unit_id." AND (status = 'selesai' OR status = 'disetujui')
        GROUP BY 
        DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY 
        bulan;");

        $count = DB::select("SELECT 
                        DATE_FORMAT(created_at, '%Y-%m') AS bulan, sumberdana_id, sum(nilai) as total 
                        FROM pengajuans 
                        WHERE tahun = '".date('Y')."' AND unit_id = ".Auth::user()->unit_id." AND (status = 'selesai' OR status = 'disetujui') 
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

    public function chart4()
    {
        $bb = DB::select("SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan FROM pengajuans 
                            WHERE tahun = '".date('Y')."' AND unit_id = ".Auth::user()->unit_id." AND  (status = 'selesai' OR status = 'disetujui') 
                            GROUP BY DATE_FORMAT(created_at, '%Y-%m') order by bulan; ");
        $count = DB::select("SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, sumberdana_id, count(*) as total FROM pengajuans 
                            WHERE tahun = '".date('Y')."' AND unit_id = ".Auth::user()->unit_id." AND  (status = 'selesai' OR status = 'disetujui') 
                            GROUP BY sumberdana_id, DATE_FORMAT(created_at, '%Y-%m') order by sumberdana_id, bulan; ");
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
