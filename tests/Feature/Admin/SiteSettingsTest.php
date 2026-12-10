<?php

namespace Tests\Feature\Admin;

use App\Enums\SiteMode;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return [
            ...SiteSetting::defaults(),
            'active_mode' => SiteMode::LazyHost->value,
            'enable_sound_effects' => '0',
            'registration_enabled' => '1',
            'gate_enabled' => '0',
            'exit_trap_enabled' => '1',
            'exit_trap_every_time' => '1',
            'gate_queue_number' => 'B-404',
            'cta_dodge_count' => '7',
            'server_statuses' => ['Server lagi kondangan', '', 'Server mudik'],
            ...$overrides,
        ];
    }

    public function test_admin_can_open_the_settings_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Gerbang Birokrasi')
            ->assertSee('Loket Antrean Numpang Lewat');
    }

    public function test_admin_can_update_settings(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->validPayload())
            ->assertRedirect()
            ->assertSessionHas('status');

        $settings = SiteSetting::current();
        $this->assertSame(SiteMode::LazyHost, $settings->active_mode);
        $this->assertFalse($settings->enable_sound_effects);
        $this->assertTrue($settings->registration_enabled);
        $this->assertFalse($settings->gate_enabled);
        $this->assertTrue($settings->exit_trap_every_time);
        $this->assertSame('B-404', $settings->gate_queue_number);
        $this->assertSame(7, $settings->cta_dodge_count);
        $this->assertSame(['Server lagi kondangan', 'Server mudik'], $settings->server_statuses);
    }

    public function test_settings_require_at_least_one_server_status_and_a_valid_mode(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->validPayload([
                'server_statuses' => ['', ''],
                'active_mode' => 'kacau-balau',
                'cta_dodge_count' => '-1',
            ]))
            ->assertSessionHasErrors(['server_statuses', 'active_mode', 'cta_dodge_count']);

        $this->assertSame(SiteMode::Chaos, SiteSetting::current()->active_mode);
    }

    public function test_admin_can_quick_switch_the_mode(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.settings.mode'), ['active_mode' => 'normal'])
            ->assertRedirect()
            ->assertSessionHas('status', 'Website sudah tobat. Semoga istiqomah.');

        $this->assertSame(SiteMode::Normal, SiteSetting::current()->active_mode);

        $this->actingAs($admin)
            ->patch(route('admin.settings.mode'), ['active_mode' => 'nakal'])
            ->assertSessionHasErrors('active_mode');
    }

    public function test_regular_users_cannot_change_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($user)->put(route('admin.settings.update'), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->patch(route('admin.settings.mode'), ['active_mode' => 'normal'])->assertForbidden();

        $this->assertSame(SiteMode::Chaos, SiteSetting::current()->active_mode);
    }
}
