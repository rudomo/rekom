<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Masterchecklist;
use App\Models\Checklist;
use App\Models\Sumberdana;
use App\Models\Pengajuan;
use App\Http\Requests\ChecklistRequest;

class KecamatanChecklistController extends Controller
{
    public function read(ChecklistRequest $request)
    {
        $data = Pengajuan::where('uuid', $request->uuid);
        if ($data->count() == 1) {
            $id = $data->first()->id;
            $mc = Masterchecklist::select(DB::raw('list, 0 as status'))->get();
            $chk = Checklist::where('pengajuan_id', $id);
            if ($chk->count() != 1) {
                Checklist::create(['pengajuan_id' => $id, 'checklist' => $mc]);
            }

            return response()->json([
                'catatan' => Checklist::where('pengajuan_id', $id)->first()->catatan,
                'data' => Checklist::where('pengajuan_id', $id)->first()->checklist,
                ]);
        }
    }

    public function reset(ChecklistRequest $request)
    {

        $data = Pengajuan::where('uuid', $request->uuid);
        if ($data->count() == 1) {
            $id = $data->first()->id;
            $chk = Checklist::where('pengajuan_id', $id);
            if ($chk->count() == 1) {
                $chk->first()->delete();
            }
            $mc = Masterchecklist::select(DB::raw('list, 0 as status'))->get();
            Checklist::create(['pengajuan_id' => $id, 'checklist' => $mc]);
            return response()->json([
                'catatan' => Checklist::where('pengajuan_id', $id)->first()->catatan,
                'data' => Checklist::where('pengajuan_id', $id)->first()->checklist,
                ]);
        }
    }

    public function save(ChecklistRequest $request)
    {
        $data = Pengajuan::where('uuid', $request->uuid);
        if ($data->count() == 1) {

            $upd = Checklist::where('pengajuan_id', $data->first()->id)->first()->update(['checklist' => $request->data, 'catatan' => $request->catatan]);
            $data->first()->update(['status' => 'diperiksa']);
            return response()->json([
                'success' => true,
                'catatan' => $request->catatan,
                'data' => $request->data,
                ]);
        }
    }
}
