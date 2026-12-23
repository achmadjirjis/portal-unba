<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_pengguna_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@unba.test',
            'role' => 'editor',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/admin/users');

        $user = User::query()->where('email', 'editor.baru@unba.test')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password), 'Kata sandi tersimpan dalam bentuk hash.');
    }

    public function test_admin_tidak_dapat_menghapus_akunnya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from('/admin/users')
            ->delete('/admin/users/'.$admin->id)
            ->assertRedirect('/admin/users')
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }

    public function test_admin_tidak_dapat_mengubah_perannya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/users/'.$admin->id, [
            'name' => 'Admin Ganti Nama',
            'email' => $admin->email,
            'role' => 'editor',
        ])->assertRedirect('/admin/users');

        $admin->refresh();
        $this->assertSame('Admin Ganti Nama', $admin->name);
        $this->assertSame('admin', $admin->role);
    }
}
