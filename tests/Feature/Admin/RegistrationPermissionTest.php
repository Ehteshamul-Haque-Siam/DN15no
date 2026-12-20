<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RegistrationPermissionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_moderator_cannot_use_bulk_action(): void
    {
        $moderator = User::factory()->create(['role' => 'moderator', 'is_active' => true]);

        $this->actingAs($moderator)
            ->post(route('admin.registrations.bulk'), ['ids' => [1], 'action' => 'verify'])
            ->assertForbidden();
    }

    public function test_admin_can_reach_bulk_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.registrations.bulk'), [])
            ->assertSessionHasErrors(['ids', 'action']);
    }

    public function test_registrations_can_be_exported_as_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.registrations.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
