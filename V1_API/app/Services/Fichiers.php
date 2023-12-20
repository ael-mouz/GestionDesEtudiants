<?php

namespace App\Services;

use App\Models\Fichier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Where student photos and CVs are kept (same file in both apps).
 *
 * UPLOADS_DISK=public   : storage/app/public, served by the web server (default).
 * UPLOADS_DISK=database : the "fichiers" table, served by GET /fichiers/{path}.
 */
class Fichiers
{
    public static function database(): bool
    {
        return config('filesystems.uploads') === 'database';
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        if (! self::database()) {
            return $file->store($folder, 'public');
        }

        $path = $folder.'/'.Str::random(40).'.'.($file->guessExtension() ?: $file->getClientOriginalExtension());

        Fichier::create([
            'path' => $path,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
            'contenu' => base64_encode($file->get()),
        ]);

        return $path;
    }

    public static function delete(array $paths): void
    {
        $paths = array_values(array_filter($paths));

        if (! $paths) {
            return;
        }

        Fichier::whereIn('path', $paths)->delete();
        Storage::disk('public')->delete($paths);
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return self::database() ? url('fichiers/'.$path) : Storage::disk('public')->url($path);
    }
}
