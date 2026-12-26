<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_halaman_beranda_dapat_diakses_publik(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('UNIVERSITAS PENDIDIKAN');
    }

    public function test_halaman_repositori_dapat_diakses_publik(): void
    {
        $this->get(route('teaching-materials.index'))
            ->assertOk()
            ->assertSee('REPOSITORI PERANGKAT AJAR');
    }

    public function test_halaman_berita_dapat_diakses_publik(): void
    {
        $this->get(route('news.index'))
            ->assertOk();
    }

    public function test_halaman_detail_berita_dapat_diakses_publik(): void
    {
        $news = News::create([
            'title' => 'Berita Uji Publik',
            'slug' => 'berita-uji-publik',
            'excerpt' => 'Ringkasan berita uji.',
            'content' => '<p>Konten berita uji.</p>',
            'category' => 'Akademik',
            'published_date' => now()->toDateString(),
            'status' => 'published',
        ]);

        $this->get(route('news.show', $news->slug))
            ->assertOk()
            ->assertSee('Berita Uji Publik');
    }
}
