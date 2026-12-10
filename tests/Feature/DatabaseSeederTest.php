<?php

namespace Tests\Feature;

use App\Enums\SiteMode;
use App\Models\Post;
use App\Models\PricingTier;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_the_default_admin_and_content(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'amon@teslatech.my.id')->firstOrFail();
        $this->assertSame('Admin Mampir', $admin->name);
        $this->assertTrue(Hash::check('gantengmax', $admin->password));
        $this->assertTrue($admin->isAdmin());

        $this->assertSame(1, SiteSetting::query()->count());
        $this->assertSame(SiteMode::Chaos, SiteSetting::current()->active_mode);
        $this->assertSame(3, Post::query()->published()->count());
        $this->assertSame(['Gratis', 'Jalur Cepat'], PricingTier::query()->ordered()->pluck('name')->all());
    }

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(1, User::query()->count());
        $this->assertSame(3, Post::query()->count());
        $this->assertSame(2, PricingTier::query()->count());
    }
}
