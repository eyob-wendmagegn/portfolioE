<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    /**
     * Serve a binary file stored inside the PostgreSQL media table.
     */
    public function show(Request $request, int $id): Response
    {
        $media = Media::findOrFail($id);

        $etag = $media->checksum ? '"' . $media->checksum . '"' : null;

        if ($etag && $request->headers->get('If-None-Match') === $etag) {
            return response('', 304)
                ->header('ETag', $etag)
                ->header('Cache-Control', 'public, max-age=31536000, immutable');
        }

        $binary = $media->getBinaryContent();
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';
        $safeName = str_replace(['"', "\r", "\n"], '', $media->original_name ?: 'file');

        $headers = [
            'Content-Type' => $media->mime_type ?: 'application/octet-stream',
            'Content-Length' => (string) strlen($binary),
            'Content-Disposition' => "{$disposition}; filename=\"{$safeName}\"",
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ];

        if ($etag) {
            $headers['ETag'] = $etag;
        }

        return response($binary, 200, $headers);
    }
}
