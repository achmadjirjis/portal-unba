<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Tugas 11 UAS: memindahkan gambar unggahan dari disk lokal "public"
 * ke Supabase Storage (disk "supabase").
 *
 * Contoh: php artisan uploads:pindah-ke-supabase
 *         php artisan uploads:pindah-ke-supabase --env=production
 */
class MoveUploadsToSupabase extends Command
{
    protected $signature = 'uploads:pindah-ke-supabase
                            {--from=public : Disk asal}
                            {--to=supabase : Disk tujuan}
                            {--dry-run : Tampilkan daftar berkas tanpa menyalin}';

    protected $description = 'Salin semua gambar unggahan dari disk lokal ke Supabase Storage';

    public function handle(): int
    {
        $from = Storage::disk($this->option('from'));
        $to = Storage::disk($this->option('to'));

        $files = collect($from->allFiles())
            ->reject(fn (string $path) => str_starts_with(basename($path), '.'))
            ->values();

        if ($files->isEmpty()) {
            $this->warn('Tidak ada berkas di disk '.$this->option('from').'.');

            return self::SUCCESS;
        }

        $this->info("Menyalin {$files->count()} berkas: {$this->option('from')} → {$this->option('to')}");
        $copied = 0;
        $failed = 0;

        foreach ($files as $path) {
            if ($this->option('dry-run')) {
                $this->line(" • {$path}");

                continue;
            }

            try {
                $to->writeStream($path, $from->readStream($path));
                $copied++;
                $this->line(" <fg=green>✓</> {$path}");
            } catch (Throwable $e) {
                $failed++;
                $this->line(" <fg=red>✗</> {$path} — {$e->getMessage()}");
            }
        }

        if (! $this->option('dry-run')) {
            $this->newLine();
            $this->info("Selesai: {$copied} berhasil, {$failed} gagal.");
            $this->line('Jangan lupa set UPLOAD_DISK='.$this->option('to').' agar aplikasi memakai disk tujuan.');
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
