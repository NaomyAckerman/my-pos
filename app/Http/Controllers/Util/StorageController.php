<?php

namespace App\Http\Controllers\Util;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    public function nas(string $path)
    {
        $disk = env('FILESYSTEM_DISK') == 'nas' ? 'nas' : 'public';

        if (!Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $file = Storage::disk($disk)->get($path);
        $mime = Storage::disk($disk)->mimeType($path);

        return response($file)->header('Content-Type', $mime);
    }
}
