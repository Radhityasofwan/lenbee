<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Serve files from storage/app/public without relying on storage:link.
     */
    public function show(Request $request, string $path)
    {
        $path = ltrim($path, '/');

        // Prevent path traversal
        if (str_contains($path, '..')) {
            abort(404);
        }

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->response($path);
    }
}
