<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Pembantu unggahan gambar.
 *
 * Disk diatur lewat UPLOAD_DISK di .env:
 *  - public   : lokal (storage/app/public, diakses lewat /storage)
 *  - supabase : Supabase Storage (S3-compatible) untuk versi online
 */
class Upload
{
    public static function disk(): string
    {
        return config('filesystems.uploads', 'public');
    }

    /** Simpan berkas ke folder tertentu dan kembalikan path relatifnya. */
    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, static::disk());
    }

    /** Ganti berkas lama (jika ada berkas baru) dan kembalikan path yang berlaku. */
    public static function replace(?UploadedFile $file, ?string $oldPath, string $folder): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        static::delete($oldPath);

        return static::store($file, $folder);
    }

    public static function delete(?string $path): void
    {
        if ($path && ! static::isExternal($path)) {
            Storage::disk(static::disk())->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (static::isExternal($path)) {
            return $path;
        }

        return Storage::disk(static::disk())->url($path);
    }

    protected static function isExternal(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://']);
    }
}
