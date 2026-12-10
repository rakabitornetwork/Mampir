<?php

namespace Tests\Feature\Admin;

use App\Models\PricingTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingTierManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_pricing_tiers(): void
    {
        PricingTier::factory()->create(['name' => 'Paket Sultan']);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.pricing.index'))
            ->assertOk()
            ->assertSee('Paket Sultan');
    }

    public function test_admin_can_create_a_pricing_tier(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.pricing.create'))
            ->assertOk();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.pricing.store'), [
                'name' => 'Paket Sultan',
                'price_label' => 'Rp 1 M/bln',
                'description' => 'Disapa satpam.',
                'features' => ['Parkir gratis', '', 'Antrean nomor 1'],
                'button_text' => 'Gas',
                'is_highlighted' => '1',
                'sort_order' => '3',
            ])
            ->assertRedirect(route('admin.pricing.index'))
            ->assertSessionHas('status');

        $tier = PricingTier::query()->sole();
        $this->assertSame('Paket Sultan', $tier->name);
        $this->assertSame(['Parkir gratis', 'Antrean nomor 1'], $tier->features);
        $this->assertTrue($tier->is_highlighted);
        $this->assertSame(3, $tier->sort_order);
    }

    public function test_admin_can_update_a_pricing_tier(): void
    {
        $tier = PricingTier::factory()->highlighted()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.pricing.update', $tier), [
                'name' => 'Paket Hemat',
                'price_label' => 'Rp 500',
                'features' => [],
                'button_text' => 'Ambil',
                'is_highlighted' => '0',
                'sort_order' => '1',
            ])
            ->assertRedirect(route('admin.pricing.index'));

        $tier->refresh();
        $this->assertSame('Paket Hemat', $tier->name);
        $this->assertSame([], $tier->features);
        $this->assertFalse($tier->is_highlighted);
    }

    public function test_pricing_tier_requires_name_price_and_button(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.pricing.store'), ['sort_order' => '1'])
            ->assertSessionHasErrors(['name', 'price_label', 'button_text']);

        $this->assertDatabaseCount('pricing_tiers', 0);
    }

    public function test_admin_can_delete_a_pricing_tier(): void
    {
        $tier = PricingTier::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.pricing.destroy', $tier))
            ->assertRedirect(route('admin.pricing.index'));

        $this->assertModelMissing($tier);
    }

    public function test_regular_users_cannot_manage_pricing_tiers(): void
    {
        $user = User::factory()->create();
        $tier = PricingTier::factory()->create();

        $this->actingAs($user)->get(route('admin.pricing.index'))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.pricing.destroy', $tier))->assertForbidden();

        $this->assertModelExists($tier);
    }
}
