<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StorageController extends Controller
{
    /**
     * Serve images directly from storage/app/public
     * This route replaces the need for symbolic links - perfect for shared hosting
     *
     * @param  string  $path
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function serveImage(string $path): BinaryFileResponse
    {
        // Security: Prevent directory traversal attacks
        $path = str_replace('../', '', $path);
        
        // Check if file exists in storage/app/public
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        // Get the full file path
        $fullPath = Storage::disk('public')->path($path);
        
        // Get MIME type
        $mimeType = Storage::disk('public')->mimeType($path);
        
        // Return the file with proper headers
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000', // Cache for 1 year
        ]);
    }
}
