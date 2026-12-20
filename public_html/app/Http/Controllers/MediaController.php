<?php

namespace App\Http\Controllers;

use App\Models\StoredImage;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    /**
     * Serve an image uploaded in the admin panel. A replaced image gets a new
     * address, so browsers may cache each one for a long time.
     */
    public function show(StoredImage $storedImage): Response
    {
        return response(base64_decode($storedImage->contents), 200, [
            'Content-Type' => $storedImage->mime_type,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'",
        ]);
    }
}
