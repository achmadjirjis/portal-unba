<?php

namespace App\Models\Concerns;

use App\Support\Upload;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Menyediakan atribut $model->image_url dari kolom image_path.
 * URL dibuat dari disk unggahan aktif (lokal: public, online: supabase).
 */
trait HasImage
{
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => Upload::url($this->image_path));
    }
}
