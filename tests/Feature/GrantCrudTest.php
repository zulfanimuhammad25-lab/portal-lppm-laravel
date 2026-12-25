<?php

namespace Tests\Feature;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Grant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrantCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Hibah Penelitian Kolaborasi Baru',
            'category' => 'penelitian',
            'scheme' => 'Penelitian Terapan',
            'funding_source' => 'Internal LPPM',
            'budget_max' => 50000000,
            'fiscal_year' => 2026,
            'open_date' => '2026-01-01',
            'deadline_date' => '2026-02-01',
            'status' => 'open',
            'summary' => 'Ringkasan hibah.',
            'description' => 'Deskripsi lengkap hibah.',
            'guideline_url' => 'https://lppm.example.ac.id/panduan',
        ], $overrides);
    }

    public function test_admin_can_create_update_and_delete_grant(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/grants', $this->payload())
            ->assertRedirect(route('admin.grants.index'));

        $grant = Grant::firstOrFail();
        $this->assertSame('hibah-penelitian-kolaborasi-baru', $grant->slug);
        $this->assertSame($admin->id, $grant->user_id);

        $this->actingAs($admin)->put('/admin/grants/'.$grant->id, $this->payload([
            'title' => 'Judul Diperbarui',
            'category' => 'pengabdian',
            'status' => 'closed',
        ]))->assertRedirect(route('admin.grants.index'));

        $grant->refresh();
        $this->assertSame('Judul Diperbarui', $grant->title);
        $this->assertSame(GrantCategory::Pengabdian, $grant->category);
        $this->assertSame(GrantStatus::Closed, $grant->status);

        $this->actingAs($admin)->delete('/admin/grants/'.$grant->id)
            ->assertRedirect(route('admin.grants.index'));
        $this->assertDatabaseMissing('grants', ['id' => $grant->id]);
    }

    public function test_editor_can_create_update_and_delete_grant(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/grants', $this->payload(['slug' => 'slug-khusus-editor']))
            ->assertRedirect(route('admin.grants.index'));

        $grant = Grant::where('slug', 'slug-khusus-editor')->firstOrFail();

        $this->actingAs($editor)->put('/admin/grants/'.$grant->id, $this->payload(['slug' => 'slug-khusus-editor', 'title' => 'Diubah Editor']))
            ->assertRedirect(route('admin.grants.index'));
        $this->assertSame('Diubah Editor', $grant->fresh()->title);

        $this->actingAs($editor)->delete('/admin/grants/'.$grant->id)
            ->assertRedirect(route('admin.grants.index'));
        $this->assertDatabaseMissing('grants', ['id' => $grant->id]);
    }

    public function test_duplicate_slug_and_invalid_date_range_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Grant::factory()->create(['slug' => 'slug-sudah-ada']);

        $this->actingAs($admin)
            ->from('/admin/grants/create')
            ->post('/admin/grants', $this->payload(['slug' => 'slug-sudah-ada']))
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->from('/admin/grants/create')
            ->post('/admin/grants', $this->payload([
                'open_date' => '2026-03-10',
                'deadline_date' => '2026-03-01',
            ]))
            ->assertSessionHasErrors('deadline_date');

        $this->assertDatabaseCount('grants', 1);
    }
}
