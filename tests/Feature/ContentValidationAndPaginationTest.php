<?php

namespace Tests\Feature;

use App\Enums\GrantStatus;
use App\Models\Grant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentValidationAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_and_invalid_grant_input_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from('/admin/grants/create')
            ->post('/admin/grants', [])
            ->assertSessionHasErrors(['title', 'category', 'status', 'scheme', 'deadline_date']);

        $this->actingAs($admin)
            ->from('/admin/grants/create')
            ->post('/admin/grants', [
                'title' => 'Judul Valid',
                'category' => 'lainnya',
                'scheme' => 'Skema',
                'funding_source' => 'Internal',
                'fiscal_year' => 2026,
                'open_date' => '2026-01-01',
                'deadline_date' => '2026-02-01',
                'status' => 'arsip',
                'summary' => 'Ringkasan',
                'description' => 'Deskripsi',
            ])
            ->assertSessionHasErrors(['category', 'status']);

        $this->assertDatabaseCount('grants', 0);
    }

    public function test_invalid_news_status_and_missing_fields_are_rejected(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from('/admin/news/create')
            ->post('/admin/news', [
                'title' => '',
                'status' => 'invalid',
            ])
            ->assertSessionHasErrors(['title', 'category', 'excerpt', 'content', 'status']);
    }

    public function test_public_grants_are_paginated(): void
    {
        Grant::factory()->count(12)->create(['status' => GrantStatus::Open]);

        $response = $this->get('/hibah');
        $response->assertOk();
        $response->assertViewHas('grants', fn ($grants) => $grants->count() === 9 && $grants->total() === 12);

        $this->get('/hibah?page=2')
            ->assertOk()
            ->assertViewHas('grants', fn ($grants) => $grants->count() === 3);
    }

    public function test_admin_grants_are_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Grant::factory()->count(15)->create(['status' => GrantStatus::Open]);

        $this->actingAs($admin)->get('/admin/grants')
            ->assertOk()
            ->assertViewHas('grants', fn ($grants) => $grants->count() === 10 && $grants->total() === 15);

        $this->actingAs($admin)->get('/admin/grants?page=2')
            ->assertOk()
            ->assertViewHas('grants', fn ($grants) => $grants->count() === 5);
    }
}
