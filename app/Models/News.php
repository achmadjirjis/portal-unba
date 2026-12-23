<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'image_path', 'is_published', 'published_at', 'user_id'])]
class News extends Model
{
    use HasFactory, HasImage, HasUniqueSlug;

    protected $table = 'news';

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Hanya berita berstatus terbit dan tanggal terbitnya sudah lewat. */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    #[Scope]
    protected function latestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Ringkasan: pakai kolom excerpt, atau potong isi berita. */
    protected function summary(): Attribute
    {
        return Attribute::get(fn () => $this->excerpt ?: Str::limit(strip_tags($this->body), 160));
    }

    protected function displayDate(): Attribute
    {
        return Attribute::get(fn () => ($this->published_at ?? $this->created_at)?->translatedFormat('j F Y'));
    }
}
