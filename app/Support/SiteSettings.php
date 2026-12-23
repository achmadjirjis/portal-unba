<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Str;
use Throwable;

/**
 * Pengaturan situs yang dipakai semua view sebagai variabel $site.
 * Nilai diambil dari tabel settings; bila belum ada, memakai nilai bawaan DEFAULTS.
 */
class SiteSettings
{
    public const DEFAULTS = [
        'site_name' => 'Universitas Negeri Banua',
        'site_short_name' => 'UNBA',
        'tagline' => 'Unggul, Berbudaya, dan Berdaya Saing',
        'hero_title' => 'Membangun Generasi Cerdas untuk Banua',
        'hero_subtitle' => 'Kampus negeri yang menyiapkan lulusan berkarakter, adaptif teknologi, dan siap membangun kota cerdas di Kalimantan.',
        'hero_image' => null,
        'rector_name' => 'Prof. Dr. Ahmad Fauzan Noor, M.Si.',
        'rector_title' => 'Rektor Universitas Negeri Banua',
        'rector_photo' => null,
        'rector_message' => "Assalamu'alaikum warahmatullahi wabarakatuh, salam sejahtera bagi kita semua.\n\nSelamat datang di portal resmi Universitas Negeri Banua.",
        'vision' => 'Menjadi universitas negeri yang unggul dan berdaya saing global dalam pengembangan ilmu pengetahuan dan teknologi berbasis kearifan lokal Banua pada tahun 2035.',
        'mission' => "Menyelenggarakan pendidikan tinggi yang bermutu dan relevan.\nMengembangkan penelitian yang inovatif dan bermanfaat bagi masyarakat.\nMelaksanakan pengabdian kepada masyarakat berbasis kebutuhan daerah.",
        'address' => 'Jl. Cendekia Raya No. 1, Banjarmasin, Kalimantan Selatan 70123',
        'phone' => '(0511) 555-0123',
        'email' => 'humas@unba.example',
        'stats_students' => '12.450',
        'stats_lecturers' => '620',
        'stats_partners' => '85',
        'footer_note' => 'Situs ini adalah portal fiktif yang dibuat untuk UAS Praktik Web. Seluruh data merupakan data contoh.',
    ];

    protected ?array $values = null;

    public function all(): array
    {
        return $this->values ??= array_merge(self::DEFAULTS, array_filter($this->load(), fn ($v) => $v !== null && $v !== ''));
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function __get(string $key): mixed
    {
        return $this->get($key);
    }

    public function __isset(string $key): bool
    {
        return $this->get($key) !== null;
    }

    /** Misi disimpan satu poin per baris; dikembalikan sebagai array. */
    public function missionList(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->get('mission')))
            ->map(fn ($line) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s*/u', '', $line)))
            ->filter()
            ->values()
            ->all();
    }

    /** Paragraf sambutan rektor. */
    public function rectorParagraphs(): array
    {
        return collect(preg_split('/\R{2,}/', (string) $this->get('rector_message')))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values()
            ->all();
    }

    public function heroImageUrl(): ?string
    {
        return Upload::url($this->get('hero_image'));
    }

    public function rectorPhotoUrl(): ?string
    {
        return Upload::url($this->get('rector_photo'));
    }

    public function rectorInitials(): string
    {
        $name = preg_replace('/\b(Prof|Dr|Ir|H|Hj|Drs|M\.?[A-Za-z]+|S\.?[A-Za-z]+)\.?/u', '', (string) $this->get('rector_name'));
        $words = array_values(array_filter(preg_split('/[\s,]+/', (string) $name)));

        return Str::upper(collect($words)->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) ?: 'R';
    }

    /** Muat ulang nilai setelah pengaturan diubah. */
    public function flush(): void
    {
        $this->values = null;
    }

    protected function load(): array
    {
        try {
            return Setting::query()->pluck('value', 'key')->all();
        } catch (Throwable) {
            // Tabel belum dimigrasikan: pakai nilai bawaan.
            return [];
        }
    }
}
