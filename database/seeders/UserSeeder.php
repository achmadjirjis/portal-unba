<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Membuat akun admin dan editor awal dari variabel .env.
 *
 * Kata sandi tidak pernah ditulis di repositori:
 * - lokal/test : bila kosong, dibuat acak dan ditampilkan sekali di terminal;
 * - production : wajib diisi, seeder berhenti bila kosong.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $seed = config('portal.seed');

        $this->buatAkun($seed['admin_name'], $seed['admin_email'], $seed['admin_password'], User::ROLE_ADMIN);
        $this->buatAkun($seed['editor_name'], $seed['editor_email'], $seed['editor_password'], User::ROLE_EDITOR);
    }

    private function buatAkun(string $name, string $email, ?string $password, string $role): void
    {
        if (blank($password)) {
            if (app()->isProduction()) {
                throw new RuntimeException('Isi '.strtoupper($role).'_PASSWORD di variabel lingkungan sebelum menjalankan seeder production.');
            }

            // Akun yang sudah ada tidak diubah kata sandinya.
            if (User::query()->where('email', $email)->exists()) {
                return;
            }

            $password = Str::password(12, symbols: false);
            $this->command?->warn("Akun {$role}: {$email} | kata sandi acak: {$password}");
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password, 'role' => $role],
        );
    }
}
