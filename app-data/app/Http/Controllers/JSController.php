<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class JSController extends Controller
{
    public function index(Request $request)
    {
        $referer = $request->headers->get('Referer');
        if ($referer != null) {
            $url = parse_url($referer);
            if ($url['host'] == env('APP_URL')) {
                $file = '../'.env('APP_FOLDER').'/resources/js-x/' . $request->file;
                header('Content-Type: application/javascript');
                readfile($file);
                exit();
            } else {
                abort(403);
            }
        }
        abort(403);
    }

    public function avatar(Request $request)
    {
        $filename = basename($request->file);
        $file_extension = strtolower(substr(strrchr($filename, "."), 1));
        switch ($file_extension) {
            case "gif": $ctype = "image/gif";
                break;
            case "png": $ctype = "image/png";
                break;
            case "jpeg": $ctype = "image/jpeg";
                break;
            case "jpg": $ctype = "image/jpeg";
                break;
            case "svg": $ctype = "image/svg+xml";
                break;
            default:
        }

        $folder = config('app.app_folder');

        $avatar = '../'.$folder.'/storage/app/avatars/' . $request->file;
        header('Content-Type: '.$ctype);
        readfile($avatar);
        exit();
    }
}
