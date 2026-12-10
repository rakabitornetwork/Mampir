<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_site_wide_stats_and_mode_switch(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->create(['views_count' => 10]);
        Post::factory()->draft()->create(['views_count' => 5]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('MODE Kombo Tiga Dosa')
            ->assertSee('Pengunjung Sedang Disiksa')
            ->assertSee('Tobat Sekarang (Mode Normal)')
            ->assertViewHas('stats', ['total' => 2, 'published' => 1, 'drafts' => 1, 'views' => 15]);
    }

    public function test_regular_user_only_sees_own_stats_and_no_mode_switch(): void
    {
        $user = User::factory()->create();
        Post::factory()->for($user)->create(['views_count' => 3]);
        Post::factory()->create(['views_count' => 100]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Tobat Sekarang')
            ->assertDontSee(route('admin.settings.edit'))
            ->assertViewHas('stats', ['total' => 1, 'published' => 1, 'drafts' => 0, 'views' => 3]);
    }
}
