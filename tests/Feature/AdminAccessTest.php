<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // Filament only lets everyone in on the "local" environment.
        $this->app['env'] = 'production';
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_superadmin_can_open_the_panel_outside_local(): void
    {
        $admin = User::where('email', 'admin@iqbolshoh.uz')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/messages')->assertOk();
        $this->actingAs($admin)->get('/admin/products/create')->assertOk();
    }

    public function test_manager_gets_read_only_access(): void
    {
        $manager = User::where('email', 'manager@iqbolshoh.uz')->firstOrFail();

        $this->actingAs($manager)->get('/admin')->assertOk();
        $this->actingAs($manager)->get('/admin/messages')->assertOk();
        $this->actingAs($manager)->get('/admin/products/create')->assertForbidden();
        $this->actingAs($manager)->get('/admin/users')->assertForbidden();
    }

    public function test_users_without_a_role_cannot_enter_the_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
}
