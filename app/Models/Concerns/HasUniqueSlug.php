<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Membuat slug otomatis dan unik dari kolom judul/nama.
 *
 * - Model yang memakai trait ini boleh mendefinisikan properti $slugFrom (bawaan: 'title').
 * - Slug dibuat saat data baru disimpan atau saat judul berubah.
 * - Bila slug sudah dipakai, ditambah akhiran -2, -3, dan seterusnya.
 */
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model) {
            $source = $model->slugSourceColumn();

            if (blank($model->slug) || $model->isDirty($source)) {
                $model->slug = static::uniqueSlug((string) $model->{$source}, $model->getKey());
            }
        });
    }

    public function slugSourceColumn(): string
    {
        return property_exists($this, 'slugFrom') ? $this->slugFrom : 'title';
    }

    public static function uniqueSlug(string $value, int|string|null $ignoreId = null): string
    {
        $base = trim(Str::limit(Str::slug($value), 180, ''), '-') ?: 'konten';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
