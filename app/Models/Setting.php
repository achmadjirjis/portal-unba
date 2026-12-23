<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan situs (kunci–nilai). Dibaca lewat App\Support\SiteSettings.
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** Simpan banyak pengaturan sekaligus. */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
