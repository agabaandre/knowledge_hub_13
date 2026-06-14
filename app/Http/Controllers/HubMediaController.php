<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class HubMediaController extends Controller
{
    public function show(string $path): Response
    {
        $path = str_replace(['..', '\\'], ['', '/'], $path);
        $legacyRoot = rtrim((string) env('LEGACY_UPLOADS_ROOT', '/opt/homebrew/var/www/knowledge_hub/public/uploads'), '/');
        $full = $legacyRoot.'/'.ltrim($path, '/');

        if (! File::isFile($full)) {
            abort(404);
        }

        return response()->file($full);
    }
}
