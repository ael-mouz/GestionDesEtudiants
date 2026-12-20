<?php

namespace App\Http\Controllers;

use App\Models\Fichier;

class FichierController extends Controller
{
    /**
     * Serve a photo or CV stored in the database (UPLOADS_DISK=database).
     *
     * @unauthenticated
     */
    public function show(string $path)
    {
        $fichier = Fichier::where('path', $path)->firstOrFail();

        return response(base64_decode($fichier->contenu), 200, [
            'Content-Type' => $fichier->mime,
            'Content-Length' => $fichier->size,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
