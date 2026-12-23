<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_berita_selalu_unik(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (range(1, 3) as $i) {
            $this->actingAs($editor)->post('/admin/news', [
                'title' => 'Pengumuman Wisuda', 'body' => 'Isi berita ke-'.$i, 'is_published' => '1',
            ])->assertRedirect('/admin/news');
        }

        $this->assertSame(
            ['pengumuman-wisuda', 'pengumuman-wisuda-2', 'pengumuman-wisuda-3'],
            News::query()->orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_gambar_berita_tersimpan_di_disk_unggahan(): void
    {
        $disk = config('filesystems.uploads');
        Storage::fake($disk);
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/news', [
            'title' => 'Berita Bergambar',
            'body' => 'Isi berita bergambar.',
            'image' => UploadedFile::fake()->image('foto.jpg', 1200, 675)->size(300),
            'is_published' => '1',
        ])->assertRedirect('/admin/news');

        $news = News::query()->firstOrFail();
        $this->assertNotNull($news->image_path);
        Storage::disk($disk)->assertExists($news->image_path);
        $this->assertNotNull($news->published_at, 'Tanggal terbit diisi otomatis.');

        // Ganti gambar: berkas lama dihapus.
        $old = $news->image_path;
        $this->actingAs($editor)->put('/admin/news/'.$news->id, [
            'title' => 'Berita Bergambar', 'body' => 'Isi baru.', 'is_published' => '1',
            'image' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect('/admin/news');

        Storage::disk($disk)->assertMissing($old);
        Storage::disk($disk)->assertExists($news->fresh()->image_path);
    }

    public function test_unggahan_selain_gambar_ditolak(): void
    {
        Storage::fake(config('filesystems.uploads'));
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/news', [
            'title' => 'Berkas Berbahaya',
            'body' => 'Isi.',
            'image' => UploadedFile::fake()->create('skrip.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('news', 0);
    }
}
