<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Lampiran;

class FileStorageController extends Controller
{
    public function download($file)
    {
        return Storage::download($file);
    }

    public function view($file)
    {
        return Storage::download("public/".$file);
    }

    public function rekom($file)
    {
        return Storage::download("public/rekom/".$file);
    }

    public function file(string $uuid)
    {
        if (Auth::user()) {
            $lampiran = Lampiran::where('uuid', $uuid)->first();
            if (Auth::user()->role == 'admin-kecamatan' || Auth::user()->role == 'operator-kecamatan' || $lampiran->pengajuan->user->id == Auth::user()->id) {
                return Storage::response("public/".$lampiran->file);
            }
        }
        return abort(404);
    }

    public function surat_rekomendasi(string $file) //docx
    {
        if (Storage::exists("temp/".$file)) {
            $save_location = storage_path("app/temp/".$file);
            return response()->download($save_location)->deleteFileAfterSend(true);
        }
        return abort(404);
    }

    public function checklist(string $file) //docx
    {
        if (Storage::exists("temp/".$file)) {
            $save_location = storage_path("app/temp/".$file);
            return response()->download($save_location)->deleteFileAfterSend(true);
        }
        return abort(404);
    }

    public function pdf_rekomendasi(string $uuid)
    {
        $p = Pengajuan::where('uuid', $uuid);
        if ($p->count() == 1 && $p->first()->file != null) {
            $data = $p->first();
            $file_location = storage_path("app/rekomendasi/".$data->file);
            if (Auth::user()->role == 'admin-kecamatan' || Auth::user()->role == 'operator-kecamatan' || Auth::user()->id == $data->user_id) {
                if (Storage::exists("rekomendasi/".$data->file)) {
                    return response()->download($file_location);
                }
            }
        }
        return abort(404);
    }

    public function get_download(string $uuid)
    {
        $p = Pengajuan::where('uuid', $uuid);
        if ($p->count() == 1 && $p->first()->file != null) {
            $data = $p->first();
            $file_location = "rekomendasi/".$data->file;
            if (Auth::user()->role == 'admin-kecamatan' || Auth::user()->role == 'operator-kecamatan' || Auth::user()->id == $data->user_id) {
                if (Storage::exists($file_location)) {
                    return response()->json([
                        'success' => true
                        ]);
                }
            }
        }
        return response()->json([
            'success' => false,
            'message' => 'Gagal. File tidak ditemukan!',
            ]);
    }



}
