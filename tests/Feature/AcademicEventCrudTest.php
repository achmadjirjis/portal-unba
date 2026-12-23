<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicEventCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Ujian Akhir Semester Ganjil',
            'category' => 'ujian',
            'semester' => 'ganjil',
            'academic_year' => '2026/2027',
            'start_date' => '2027-01-04',
            'end_date' => '2027-01-15',
            'location' => 'Gedung Kuliah Bersama',
            'description' => 'Bawa kartu ujian.',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_admin_dapat_menambah_agenda_dan_slug_terbentuk(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/academic-events', $this->validData())
            ->assertRedirect('/admin/academic-events')
            ->assertSessionHas('success');

        $event = AcademicEvent::query()->firstOrFail();
        $this->assertSame('ujian-akhir-semester-ganjil', $event->slug);
        $this->assertSame($admin->id, $event->user_id);
        $this->assertTrue($event->is_published);

        $this->get('/kalender-akademik/ujian-akhir-semester-ganjil')->assertOk()->assertSee('Gedung Kuliah Bersama');
    }

    public function test_validasi_server_menolak_data_tidak_valid(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post('/admin/academic-events', $this->validData([
                'title' => '',
                'category' => 'konser',
                'academic_year' => '2026/2028',
                'start_date' => '2027-01-15',
                'end_date' => '2027-01-04',
            ]))
            ->assertSessionHasErrors(['title', 'category', 'academic_year', 'end_date']);

        $this->assertDatabaseCount('academic_events', 0);
    }

    public function test_editor_dapat_mengubah_dan_menghapus_agenda(): void
    {
        $editor = User::factory()->editor()->create();
        $event = AcademicEvent::factory()->create(['title' => 'Judul Lama']);

        $this->actingAs($editor)
            ->put('/admin/academic-events/'.$event->id, $this->validData(['title' => 'Judul Baru', 'is_published' => null]))
            ->assertRedirect('/admin/academic-events');

        $event->refresh();
        $this->assertSame('Judul Baru', $event->title);
        $this->assertSame('judul-baru', $event->slug);
        $this->assertFalse($event->is_published);

        $this->actingAs($editor)->delete('/admin/academic-events/'.$event->id)->assertRedirect('/admin/academic-events');
        $this->assertModelMissing($event);
    }
}
