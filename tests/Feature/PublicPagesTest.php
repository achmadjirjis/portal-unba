<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_publik_utama_dapat_dibuka(): void
    {
        News::factory()->create(['title' => 'Berita Uji Coba Portal']);
        Announcement::factory()->create();
        StudyProgram::factory()->create(['name' => 'Sistem Informasi']);
        Facility::factory()->create();
        AcademicEvent::factory()->create();

        foreach (['/', '/profil', '/berita', '/pengumuman', '/kalender-akademik', '/program-studi', '/fasilitas', '/login'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')
            ->assertSee('Universitas Negeri Banua')
            ->assertSee('Berita Uji Coba Portal')
            ->assertSee('Agenda Akademik Terdekat');
    }

    public function test_detail_berita_dibuka_lewat_slug_dan_draf_tidak_tampil(): void
    {
        $published = News::factory()->create(['title' => 'Wisuda Periode Satu']);
        $draft = News::factory()->draft()->create(['title' => 'Berita Rahasia Draf']);

        $this->get('/berita/'.$published->slug)->assertOk()->assertSee('Wisuda Periode Satu');
        $this->get('/berita/'.$draft->slug)->assertNotFound();
        $this->get('/berita')->assertDontSee('Berita Rahasia Draf');
    }

    public function test_daftar_berita_memakai_paginasi(): void
    {
        News::factory()->count(12)->create();

        $this->get('/berita')->assertOk()->assertViewHas('news', fn ($news) => $news->count() === 9 && $news->total() === 12);
        $this->get('/berita?page=2')->assertOk()->assertViewHas('news', fn ($news) => $news->count() === 3);
    }

    public function test_pencarian_berita_berdasarkan_judul(): void
    {
        News::factory()->create(['title' => 'Hackathon Kota Cerdas']);
        News::factory()->create(['title' => 'Festival Budaya Banjar']);

        $this->get('/berita?q=hackathon')
            ->assertOk()
            ->assertSee('Hackathon Kota Cerdas')
            ->assertDontSee('Festival Budaya Banjar');
    }
}
