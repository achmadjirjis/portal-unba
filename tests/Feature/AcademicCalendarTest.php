<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Modul khusus Project 1: kalender akademik dengan filter semester.
 */
class AcademicCalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_semester_ganjil_tidak_menampilkan_agenda_genap(): void
    {
        AcademicEvent::factory()->semester('ganjil')->create(['title' => 'UAS Ganjil Uji']);
        AcademicEvent::factory()->semester('genap')->create(['title' => 'UTS Genap Uji']);

        $this->get('/kalender-akademik?tahun=2026/2027&semester=ganjil')
            ->assertOk()
            ->assertSee('UAS Ganjil Uji')
            ->assertDontSee('UTS Genap Uji');

        $this->get('/kalender-akademik?tahun=2026/2027&semester=genap')
            ->assertSee('UTS Genap Uji')
            ->assertDontSee('UAS Ganjil Uji');
    }

    public function test_filter_tahun_akademik_dan_kategori(): void
    {
        AcademicEvent::factory()->semester('ganjil', '2025/2026')->create(['title' => 'Agenda Tahun Lalu', 'category' => 'ujian']);
        AcademicEvent::factory()->semester('ganjil', '2026/2027')->create(['title' => 'Ujian Tahun Ini', 'category' => 'ujian']);
        AcademicEvent::factory()->semester('ganjil', '2026/2027')->create(['title' => 'Libur Tahun Ini', 'category' => 'libur']);

        $this->get('/kalender-akademik?tahun=2026/2027&semester=ganjil&kategori=ujian')
            ->assertOk()
            ->assertSee('Ujian Tahun Ini')
            ->assertDontSee('Libur Tahun Ini')
            ->assertDontSee('Agenda Tahun Lalu');

        $this->get('/kalender-akademik?tahun=2025/2026&semester=semua')
            ->assertSee('Agenda Tahun Lalu')
            ->assertDontSee('Ujian Tahun Ini');
    }

    public function test_bawaan_filter_adalah_semester_berjalan(): void
    {
        $this->travelTo(Carbon::parse('2026-12-21'));

        AcademicEvent::factory()->semester('ganjil', '2026/2027')->create(['title' => 'Minggu Tenang']);
        AcademicEvent::factory()->semester('genap', '2026/2027')->create(['title' => 'Perkuliahan Genap']);

        $this->get('/kalender-akademik')
            ->assertOk()
            ->assertViewHas('year', '2026/2027')
            ->assertViewHas('semester', 'ganjil')
            ->assertSee('Minggu Tenang')
            ->assertDontSee('Perkuliahan Genap');
    }

    public function test_agenda_draf_tidak_tampil_di_publik(): void
    {
        $draft = AcademicEvent::factory()->draft()->create(['title' => 'Rapat Internal Draf']);

        $this->get('/kalender-akademik?tahun=2026/2027&semester=semua')->assertDontSee('Rapat Internal Draf');
        $this->get('/kalender-akademik/'.$draft->slug)->assertNotFound();
    }

    public function test_aturan_semester_berjalan_dan_status_agenda(): void
    {
        $this->assertSame(['year' => '2026/2027', 'semester' => 'ganjil'], AcademicEvent::currentPeriod(Carbon::parse('2026-08-03')));
        $this->assertSame(['year' => '2026/2027', 'semester' => 'ganjil'], AcademicEvent::currentPeriod(Carbon::parse('2027-01-20')));
        $this->assertSame(['year' => '2026/2027', 'semester' => 'genap'], AcademicEvent::currentPeriod(Carbon::parse('2027-03-01')));

        $this->travelTo(Carbon::parse('2026-12-22'));
        $ongoing = AcademicEvent::factory()->make(['start_date' => '2026-12-21', 'end_date' => '2026-12-23']);
        $finished = AcademicEvent::factory()->make(['start_date' => '2026-10-19', 'end_date' => '2026-10-30']);
        $upcoming = AcademicEvent::factory()->make(['start_date' => '2027-01-04', 'end_date' => null]);

        $this->assertSame('ongoing', $ongoing->status);
        $this->assertSame('finished', $finished->status);
        $this->assertSame('upcoming', $upcoming->status);
    }
}
