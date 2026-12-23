<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Hak akses peran: admin semua modul, editor hanya konten (Kalender, Berita, Pengumuman).
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_ditolak_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Penyusup', 'email' => 'penyusup@unba.test', 'role' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertForbidden();
        $this->actingAs($editor)->delete('/admin/users/'.$target->id)->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@unba.test']);
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_editor_ditolak_403_pada_modul_khusus_admin(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (['/admin/settings', '/admin/study-programs', '/admin/facilities'] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_editor_boleh_mengelola_konten(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (['/admin', '/admin/academic-events', '/admin/news', '/admin/announcements', '/admin/academic-events/create'] as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }
    }

    public function test_admin_boleh_membuka_semua_modul(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['/admin', '/admin/academic-events', '/admin/news', '/admin/announcements',
            '/admin/study-programs', '/admin/facilities', '/admin/settings', '/admin/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
