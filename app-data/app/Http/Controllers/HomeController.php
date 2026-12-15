<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == "admin-kecamatan" || Auth::user()->role == "operator-kecamatan") {
            return redirect()->route('kecamatan.dashboard');
        }

        if (Auth::user()->role == "admin-desa" || Auth::user()->role == "operator-desa") {
            return redirect()->route('desa.dashboard');
        }

        if (Auth::user()->role == "camat") {
            return redirect()->route('camat.dashboard');
        }
        return redirect('/logout');
    }
    public function checkin()
    {
        $r = false;
        if (Auth::check()) {
            $r = true;
        }
        return response()->json([
            'x' => $r
        ]);
    }

    public function viewer()
    {
        return view("pdfviewer");
    }
}
