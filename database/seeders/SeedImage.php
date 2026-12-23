<?php

namespace Database\Seeders;

use App\Support\Upload;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

/**
 * Menyalin gambar contoh dari database/seeders/images ke disk unggahan aktif.
 * Saat UPLOAD_DISK=supabase, gambar langsung terunggah ke Supabase Storage.
 */
class SeedImage
{
    public static function put(string $file, string $folder): ?string
    {
        $source = __DIR__.'/images/'.$file;

        if (! is_file($source)) {
            return null;
        }

        return Storage::disk(Upload::disk())->putFileAs($folder, new File($source), $file);
    }
}
