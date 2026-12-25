<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_is_forbidden_from_user_management(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'hacker@example.com']);

        $this->actingAs($editor)->put('/admin/users/'.$target->id, [
            'name' => 'Diubah',
            'email' => $target->email,
            'role' => 'editor',
            'is_active' => true,
        ])->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => $target->name]);

        $this->actingAs($editor)->delete('/admin/users/'.$target->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_editor_is_forbidden_from_study_programs_and_profile_settings(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/profile')->assertForbidden();
    }

    public function test_admin_can_list_and_create_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'password123',
            'role' => 'editor',
            'is_active' => true,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'baru@example.com', 'role' => 'editor']);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
