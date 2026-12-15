<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Unit;
use App\Models\Jabatan;
use App\Models\Sumberdana;
use App\Models\Template;
use App\Models\Master;
use App\Models\Pengajuan;

if (! function_exists('tahunAnggaran')) {
    function tahunAnggaran()
    {

        // if(Pengajuan::count()!=0){
        //     $data = Pengajuan::selectRaw('tahun')
        //     ->groupBy('tahun')
        //     ->orderBy('tahun', 'desc')
        //     ->get()->toArray();
        //     if ($data[0]['tahun'] < date("Y")) {
        //         array_unshift($data, ['tahun' => date("Y")]);
        //     }
        // }
        
        $data = Pengajuan::selectRaw('tahun')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get()
            ->toArray();
        
        // If the table is empty, or the latest year is older than the current year
        if (empty($data)) {
            $data = [['tahun' => (int) date("Y")]];
        } elseif ($data[0]['tahun'] < date("Y")) {
            array_unshift($data, ['tahun' => (int) date("Y")]);
        }

        return $data;
    }
}

if (! function_exists('assetJS')) {
    function assetJS($path, $secure = null)
    {
        $version = env('APP_VERSION', '1.0');
        $url = app('url')->asset($path, $secure);
        return $url . '?v=' . $version;
    }
}

if (!function_exists('notifOut')) {
    function notifOut()
    {
        $item = Pengajuan::where('user_id', Auth::user()->id)
                ->where('notif', 'out')
                ->where('tahun', session('ta'))
                ->get();
        return $item;
    }
}

if (!function_exists('notifIn')) {
    function notifIn()
    {
        // $item = Pengajuan::where('notif', 'in')
        // ->whereHas('operator', function ($query) {
        //     $query->where('user_id', '=', Auth::user()->id);
        // })
        // ->get();
        $item =  Pengajuan::where('notif', 'in')
        ->where('tahun', session('ta'))
        ->whereHas('operator', function ($query) {
            $query->where('user_id', '=', Auth::user()->id);
        })
        ->get();
        return $item;
    }
}

if (!function_exists('notifIcon')) {
    function notifIcon($i)
    {
        switch ($i) {
            case "ditolak":
                $b = '<div class="notify-icon bg-danger"><i class="mdi mdi-file-remove"></i></div>';
                break;
            case "diperiksa":
                $b = '<div class="notify-icon bg-warning"><i class="mdi mdi-file-refresh"></i></div>';
                break;
            case "disetujui":
                $b = '<div class="notify-icon bg-info"><i class="mdi mdi-file-check"></i></div>';
                break;
            case "selesai":
                $b = '<div class="notify-icon bg-primary"><i class="mdi mdi-file-check"></i></div>';
                break;
            default:
                $b = '<div class="notify-icon bg-secondary"><i class="mdi mdi-file"></i></div>';
        }
        return $b;
    }
}

if (!function_exists('notifHeight')) {
    function notifHeight($i)
    {
        $limit = 6;
        $h = 78;
        $r = $h;
        if ($i > 0 && $i <= $limit) {
            $r = $i * $h;
        }
        if ($i > $limit) {
            $r = $limit * $h;
        }
        return $r;
    }
}




if (!function_exists('getDriveFileId')) {
    function getDriveFileId($url)
    {
        $urlParts = parse_url($url);
        parse_str($urlParts['query'], $queryParameters);
        $id = isset($queryParameters['id']) ? $queryParameters['id'] : null;

        return $id;
    }
}

if (!function_exists('allDesa')) {
    function allDesa()
    {
        $desa = Unit::where('tipe', 'desa')
                ->withCount(['pengajuan as baru' => function ($query) {
                    $query->where('status', '=', 'dikirim')->where('tahun', session('ta'))
                    ->whereHas('operator', function ($query2) {
                        $query2->where('user_id', '=', Auth::user()->id);
                    });
                }])
                ->orderBy('nama', 'asc')->get();
        // ->orderBy('baru', 'desc')
        // dd($desa);
        return $desa;
    }
}

if (!function_exists('getJabatan')) {
    function getJabatan($t)
    {
        $j = Jabatan::where('tipe', $t)->get();
        return $j;
    }
}

if (!function_exists('getTemplate')) {
    function getTemplate()
    {
        $j = Master::all();
        return $j;
    }
}

if (!function_exists('checkStatus')) {
    function checkStatus($i)
    {
        return Pengajuan::where('user_id', Auth::user()->id)->where('status', $i)->count() > 0 ? true : false;
    }
}

if (!function_exists('status_badge')) {
    function status_badge($i)
    {
        $secondary = '<span class="badge badge-outline-secondary" style="padding:5px 5px 4px 5px;">';
        $success = '<span class="badge badge-outline-success" style="padding:5px 5px 4px 5px;">';
        $warning = '<span class="badge badge-outline-warning" style="padding:5px 5px 4px 5px;">';
        $danger = '<span class="badge badge-outline-danger" style="padding:5px 5px 4px 5px;">';
        $info = '<span class="badge badge-outline-info" style="padding:5px 5px 4px 5px;">';
        $primary = '<span class="badge badge-outline-primary" style="padding:5px 5px 4px 5px;">';
        switch ($i) {
            case "draft":
                $b = $secondary.strtoupper($i).'</span>';
                break;
            case "dikirim":
                $b = $success.strtoupper($i).'</span>';
                break;
            case "diperiksa":
                $b = $warning.strtoupper($i).'</span>';
                break;
            case "disetujui":
                $b = $info.strtoupper($i).'</span>';
                break;
            case "selesai":
                $b = $primary.strtoupper($i).'</span>';
                break;
            case "ditolak":
                $b = $danger.strtoupper($i).'</span>';
                break;
            case "diterima":
                $b = $success.strtoupper($i).'</span>';
                break;
            default:
                $b = $secondary.strtoupper($i).'</span>';
        }
        return $b;
    }
}

if (!function_exists('status_alert')) {
    function status_alert($i, $c)
    {
        $secondary = '<div class="alert text-bg-secondary" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        $success = '<div class="alert text-bg-success" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        $warning = '<div class="alert text-bg-warning" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        $danger = '<div class="alert text-bg-danger" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        $info = '<div class="alert text-bg-info" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        $primary = '<div class="alert text-bg-primary" role="alert">Status Pengajuan: <strong class="text-uppercase">';
        switch ($i) {
            case "draft":
                $b = $secondary.$i.'</strong><span class="catatan">';
                break;
            case "dikirim":
                $x = "Baru";
                if ($c != null || $c != '') {
                    $x = 'BARU, Perbaikan';
                }
                $b = $secondary.$x.'</strong><span class="catatan">';
                break;
            case "diperiksa":
                $b = $warning.$i.'</strong><span class="catatan">';
                break;
            case "disetujui":
                $b = $info.$i.'</strong><span class="catatan">';
                break;
            case "selesai":
                $b = $primary.$i.'</strong><span class="catatan">';
                break;
            case "ditolak":
                $b = $danger.$i.'</strong><span class="catatan">';
                break;
            case "diterima":
                $b = $success.$i.'</strong><span class="catatan">';
                break;
            case "revisi":
                $b = $danger.$i.'</strong><span class="catatan">';
                break;
            default:
                $b = $secondary.$i.'</strong><span class="catatan">';
        }
        if ($c != null) {
            $b .= '<br>Catatan: '.$c;
        }
        $b .= '</span></div>';
        return $b;
    }
}



// NOTIFICATION
if (!function_exists('Onotification')) {
    function Onotification($a)
    {
        switch ($a) {
            case "rekom":
                return Pengajuan::where('status', 'dikirim')->where('tahun', session('ta'))
                ->whereHas('operator', function ($query) {
                    $query->where('user_id', '=', Auth::user()->id);
                })
                ->count();
                break;
        }
        return "";
    }
}

if (!function_exists('dateFromTimestamp')) {
    function dateFromTimestamp($data)
    {
        $a = explode(" ", $data);
        return $a[0];
    }
}

if (!function_exists('dateId')) {
    function dateId($tanggal)
    {
        // 2021-11-09
        $data = explode('-', $tanggal);
        switch ($data[1]) {
            case "01":
                $b = "Januari";
                break;
            case "02":
                $b = "Februari";
                break;
            case "03":
                $b = "Maret";
                break;
            case "04":
                $b = "April";
                break;
            case "05":
                $b = "Mei";
                break;
            case "06":
                $b = "Juni";
                break;
            case "07":
                $b = "Juli";
                break;
            case "08":
                $b = "Agustus";
                break;
            case "09":
                $b = "September";
                break;
            case "10":
                $b = "Oktober";
                break;
            case "11":
                $b = "November";
                break;
            case "12":
                $b = "Desember";
                break;
            default:
                $b = "Not Defined";
        }
        return $data[2] . " " . $b . " " . $data[0];
    }
}


// NOTIFICATION
if (!function_exists('wa_link')) {
    function wa_link(string $i, string $n)
    {
        if (substr($i, 0, 1) == '0') {
            $nm = "62".substr($i, 1);
        }
        $text = '<a href="https://wa.me/'.$nm.'?text=Halo, Bapak/Ibu '.$n.'" class="link-secondary" target="_blank"> <i class="mdi mdi-whatsapp fs-4 text-green"></i> +'.$nm.'</a>';
        return $text;
    }
}

if (!function_exists('duit')) {
    function duit($s)
    {
        if ($s <= 999999) {
            $x = "Rp. ".str_replace(',', '.', number_format($s));
        }
        if ($s >= 999999 && $s <= 999999999) {
            $n = $s / 1000000;
            // $m = $s % 1000000;
            $x = "Rp. ".str_replace('.', ',', round($n, 1)).' Juta';
        }
        if ($s > 999999999) {
            $n = $s / 1000000000;
            // $m = $s % 1000000;
            $x = "Rp. ".str_replace('.', ',', round($n, 2)).' M';
        }
        return $x;
    }
}



if (!function_exists('tahunArsip')) {
    function tahunArsip()
    {
        $tahun = DB::table('pengajuans')->select('tahun')->groupBy('tahun')->orderBy('tahun', 'desc')->get();
        return $tahun;
    }
}
