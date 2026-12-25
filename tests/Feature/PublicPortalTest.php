<?php

namespace Tests\Feature;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Grant;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_200(): void
    {
        $grant = Grant::public()->firstOrFail();
        $article = News::firstOrFail();
        $announcement = Announcement::firstOrFail();
        $facility = Facility::firstOrFail();

        foreach ([
            '/',
            '/profil',
            '/hibah',
            '/hibah/'.$grant->slug,
            '/berita',
            '/berita/'.$article->slug,
            '/pengumuman',
            '/pengumuman/'.$announcement->slug,
            '/program-studi',
            '/fasilitas',
            '/fasilitas/'.$facility->slug,
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        $this->assertGreaterThanOrEqual(1, StudyProgram::count());
    }

    public function test_draft_grant_is_hidden_from_public(): void
    {
        $draft = Grant::where('status', GrantStatus::Draft)->firstOrFail();

        $this->get('/hibah')->assertOk()->assertDontSee($draft->title);
        $this->get('/hibah/'.$draft->slug)->assertNotFound();
    }

    public function test_grant_filters_by_category_and_status(): void
    {
        $openPenelitian = Grant::factory()->create([
            'title' => 'Hibah Riset Unik XYZ',
            'category' => GrantCategory::Penelitian,
            'status' => GrantStatus::Open,
            'fiscal_year' => 2026,
        ]);
        $closedPengabdian = Grant::factory()->create([
            'title' => 'Hibah Abdimas Unik XYZ',
            'category' => GrantCategory::Pengabdian,
            'status' => GrantStatus::Closed,
            'fiscal_year' => 2026,
        ]);

        $this->get('/hibah?category=penelitian&status=open')
            ->assertOk()
            ->assertSee($openPenelitian->title)
            ->assertDontSee($closedPengabdian->title);

        $this->get('/hibah?category=pengabdian&status=closed')
            ->assertOk()
            ->assertSee($closedPengabdian->title)
            ->assertDontSee($openPenelitian->title);
    }
}
