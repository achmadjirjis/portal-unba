<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_pengguna_dapat_login_dengan_data_benar(): void
    {
        $user = User::factory()->admin()->create(['email' => 'admin@unba.test']);

        $this->post('/login', ['email' => 'admin@unba.test', 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_ditolak_bila_kata_sandi_salah(): void
    {
        User::factory()->create(['email' => 'editor@unba.test']);

        $this->from('/login')
            ->post('/login', ['email' => 'editor@unba.test', 'password' => 'salah-total'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        User::factory()->create(['email' => 'editor@unba.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'editor@unba.test', 'password' => 'salah']);
        }

        // Percobaan ke-6 tetap ditolak walaupun kata sandi benar.
        $this->post('/login', ['email' => 'editor@unba.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pengguna_dapat_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
