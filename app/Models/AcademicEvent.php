<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Agenda kalender akademik (modul khusus Project 1).
 */
#[Fillable([
    'title', 'slug', 'category', 'semester', 'academic_year',
    'start_date', 'end_date', 'location', 'description', 'is_published', 'user_id',
])]
class AcademicEvent extends Model
{
    use HasFactory, HasUniqueSlug;

    public const CATEGORIES = [
        'perkuliahan' => 'Perkuliahan',
        'ujian' => 'Ujian',
        'registrasi' => 'Registrasi',
        'libur' => 'Libur',
        'wisuda' => 'Wisuda',
        'kegiatan' => 'Kegiatan',
    ];

    public const SEMESTERS = [
        'ganjil' => 'Ganjil',
        'genap' => 'Genap',
        'pendek' => 'Pendek',
    ];

    public const STATUSES = [
        'upcoming' => 'Akan datang',
        'ongoing' => 'Berlangsung',
        'finished' => 'Selesai',
    ];

    /** Kelas Tailwind per kategori: badge, titik warna, dan blok tanggal. */
    public const CATEGORY_STYLES = [
        'perkuliahan' => ['badge' => 'bg-sky-100 text-sky-800 ring-sky-200', 'dot' => 'bg-sky-500', 'block' => 'bg-sky-50 text-sky-800 ring-sky-200'],
        'ujian' => ['badge' => 'bg-rose-100 text-rose-800 ring-rose-200', 'dot' => 'bg-rose-500', 'block' => 'bg-rose-50 text-rose-800 ring-rose-200'],
        'registrasi' => ['badge' => 'bg-violet-100 text-violet-800 ring-violet-200', 'dot' => 'bg-violet-500', 'block' => 'bg-violet-50 text-violet-800 ring-violet-200'],
        'libur' => ['badge' => 'bg-emerald-100 text-emerald-800 ring-emerald-200', 'dot' => 'bg-emerald-500', 'block' => 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
        'wisuda' => ['badge' => 'bg-amber-100 text-amber-900 ring-amber-200', 'dot' => 'bg-amber-500', 'block' => 'bg-amber-50 text-amber-900 ring-amber-200'],
        'kegiatan' => ['badge' => 'bg-teal-100 text-teal-800 ring-teal-200', 'dot' => 'bg-teal-500', 'block' => 'bg-teal-50 text-teal-800 ring-teal-200'],
    ];

    public const STATUS_STYLES = [
        'upcoming' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'ongoing' => 'bg-green-50 text-green-700 ring-green-200',
        'finished' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ---------------------------------------------------------------
     | Scope query
     * --------------------------------------------------------------- */

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Filter kalender: tahun akademik, semester ('semua' = tanpa filter), dan kategori.
     */
    #[Scope]
    protected function filter(Builder $query, ?string $year = null, ?string $semester = null, ?string $category = null): void
    {
        $query
            ->when($year, fn (Builder $q) => $q->where('academic_year', $year))
            ->when($semester && $semester !== 'semua', fn (Builder $q) => $q->where('semester', $semester))
            ->when($category, fn (Builder $q) => $q->where('category', $category));
    }

    /** Agenda yang belum selesai (sedang berlangsung atau akan datang). */
    #[Scope]
    protected function notFinished(Builder $query, ?CarbonInterface $today = null): void
    {
        $today = ($today ?? today())->toDateString();

        $query->where(function (Builder $q) use ($today) {
            $q->whereDate('end_date', '>=', $today)
                ->orWhere(fn (Builder $q) => $q->whereNull('end_date')->whereDate('start_date', '>=', $today));
        });
    }

    /* ---------------------------------------------------------------
     | Atribut turunan
     * --------------------------------------------------------------- */

    /** Status agenda dibandingkan tanggal hari ini: upcoming, ongoing, finished. */
    protected function status(): Attribute
    {
        return Attribute::get(function () {
            $today = today();
            $end = $this->end_date ?? $this->start_date;

            if ($end->lt($today)) {
                return 'finished';
            }

            return $this->start_date->gt($today) ? 'upcoming' : 'ongoing';
        });
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUSES[$this->status]);
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORIES[$this->category] ?? ucfirst($this->category));
    }

    protected function semesterLabel(): Attribute
    {
        return Attribute::get(fn () => self::SEMESTERS[$this->semester] ?? ucfirst($this->semester));
    }

    protected function styles(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORY_STYLES[$this->category] ?? self::CATEGORY_STYLES['kegiatan']);
    }

    /** Rentang tanggal yang mudah dibaca, contoh: "3–14 Agustus 2026". */
    protected function dateRange(): Attribute
    {
        return Attribute::get(function () {
            $start = $this->start_date;
            $end = $this->end_date;

            if (! $end || $end->isSameDay($start)) {
                return $start->translatedFormat('j F Y');
            }

            if ($start->isSameMonth($end)) {
                return $start->format('j').'–'.$end->translatedFormat('j F Y');
            }

            if ($start->isSameYear($end)) {
                return $start->translatedFormat('j F').' – '.$end->translatedFormat('j F Y');
            }

            return $start->translatedFormat('j M Y').' – '.$end->translatedFormat('j M Y');
        });
    }

    /** Lama agenda dalam hari (minimal 1). */
    protected function durationDays(): Attribute
    {
        return Attribute::get(fn () => $this->end_date ? $this->start_date->diffInDays($this->end_date) + 1 : 1);
    }

    /* ---------------------------------------------------------------
     | Pembantu periode akademik
     * --------------------------------------------------------------- */

    /**
     * Tahun akademik & semester berjalan.
     * Aturan PRD: Agustus–Januari = Ganjil, Februari–Juli = Genap; tahun akademik dimulai Agustus.
     *
     * @return array{year: string, semester: string}
     */
    public static function currentPeriod(?CarbonInterface $date = null): array
    {
        $date ??= today();
        $year = $date->year;

        return match (true) {
            $date->month >= 8 => ['year' => $year.'/'.($year + 1), 'semester' => 'ganjil'],
            $date->month === 1 => ['year' => ($year - 1).'/'.$year, 'semester' => 'ganjil'],
            default => ['year' => ($year - 1).'/'.$year, 'semester' => 'genap'],
        };
    }

    /** Daftar tahun akademik yang punya agenda terbit (terbaru dulu). */
    public static function availableYears(): array
    {
        return static::query()->published()
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year')
            ->all();
    }
}
