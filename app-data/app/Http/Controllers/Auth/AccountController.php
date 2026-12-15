<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;

class AccountController extends Controller
{
    public function kindex()
    {
        return view('auth.account');
    }

    public function dindex()
    {
        return view('auth.desa-account');
    }

    public function croppie(Request $request)
    {
        $status = 'fail';
        $user = Auth::user();
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $filename = time().'.'.$image->guessExtension();
            $path = $request->file('profile_picture')->storeAs('avatars', $filename);

            $status = 'ok';
        }
        // dd($filename);
        if ($user->photo != null) {
            Storage::delete('avatars/'.$user->photo);

        }
        $user->update(['photo' => $filename]);

        return response()->json([
            'status'    => $status
        ]);
    }

    public function update(AccountRequest $request)
    {
        $request->profileValidation();
        $request->update();
        return response()->json([
            'success'    => true,
            'message' => "Data berhasil disimpan",
            'data' => [
                'name' => $request->name,
                'email' => $request->email,
            ]
        ]);
    }

    public function password(AccountRequest $request)
    {
        $request->passwordValidation();
        $request->passwordUpdate();
        return response()->json([
            'success'    => true,
            'message' => "Password baru berhasil disimpan"
        ]);
    }
}
