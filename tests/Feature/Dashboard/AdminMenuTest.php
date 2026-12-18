<?php

namespace Tests\Feature\Dashboard;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMenuTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_admin_dashboard_renders_admin_menu_partial(): void
    {
        $admin = User::where('email', 'admin@shop.test')->first();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin navigation')
            ->assertSee('Dashboard');
    }
}