<?php

namespace Tests\Feature;

use App\Enums\SiteMode;
use App\Models\Post;
use App\Models\PricingTier;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_chaos_mode_shows_every_trap(): void
    {
        SiteSetting::current()->update(['active_mode' => SiteMode::Chaos]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Loket Antrean Numpang Lewat')
            ->assertSee('Klik di sini kalau kenal orang dalam')
            ->assertSee('Ngapain Mampir? Gak Ada Suguhan.')
            ->assertSee('dodgingButton(3)', false)
            ->assertSee('Cek Status Server')
            ->assertSee('Petugas sedang ngopi di warung sebelah')
            ->assertSee('PRIIITTT!! TERUS... TERUS... MUNDUR BANG!')
            ->assertSee('soundEnabled\u0022:true', false);
    }

    public function test_normal_mode_hides_every_trap_and_uses_normal_texts(): void
    {
        SiteSetting::current()->update(['active_mode' => SiteMode::Normal]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Platform Publishing &amp; CMS Ringan untuk Semua.', false)
            ->assertDontSee('Ngapain Mampir? Gak Ada Suguhan.')
            ->assertDontSee('Loket Antrean Numpang Lewat')
            ->assertDontSee('dodgingButton', false)
            ->assertDontSee('Cek Status Server')
            ->assertDontSee('PRIIITTT!!')
            ->assertSee('soundEnabled\u0022:false', false);
    }

    public function test_single_trap_modes_only_show_their_own_trap(): void
    {
        $settings = SiteSetting::current();

        $settings->update(['active_mode' => SiteMode::Bureaucrat]);
        $this->get('/')->assertSee('Loket Antrean Numpang Lewat')->assertDontSee('dodgingButton', false)->assertDontSee('PRIIITTT!!');

        $settings->update(['active_mode' => SiteMode::LazyHost]);
        $this->get('/')->assertDontSee('Loket Antrean Numpang Lewat')->assertSee('dodgingButton', false)->assertDontSee('PRIIITTT!!');

        $settings->update(['active_mode' => SiteMode::ParkingAttendant]);
        $this->get('/')->assertDontSee('Loket Antrean Numpang Lewat')->assertDontSee('dodgingButton', false)->assertSee('PRIIITTT!!');
    }

    public function test_disabled_traps_stay_hidden_in_chaos_mode(): void
    {
        SiteSetting::current()->update([
            'active_mode' => SiteMode::Chaos,
            'gate_enabled' => false,
            'exit_trap_enabled' => false,
            'enable_sound_effects' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Loket Antrean Numpang Lewat')
            ->assertDontSee('PRIIITTT!!')
            ->assertSee('soundEnabled\u0022:false', false);
    }

    public function test_only_published_posts_are_listed(): void
    {
        $published = Post::factory()->create(['title' => 'Tulisan Sudah Terbit']);
        Post::factory()->draft()->create(['title' => 'Tulisan Masih Draft']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tulisan Sudah Terbit')
            ->assertSee(route('posts.show', $published))
            ->assertDontSee('Tulisan Masih Draft');
    }

    public function test_pricing_tiers_are_listed_in_sort_order(): void
    {
        PricingTier::factory()->create(['name' => 'Paket Kedua', 'sort_order' => 2]);
        PricingTier::factory()->create(['name' => 'Paket Pertama', 'sort_order' => 1]);

        $this->get('/')->assertSeeInOrder(['Paket Pertama', 'Paket Kedua']);
    }

    public function test_settings_text_is_escaped(): void
    {
        SiteSetting::current()->update(['hero_title' => '<script>alert(1)</script>']);

        $this->get('/')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_host_photo_roast_is_shown_outside_normal_mode_only(): void
    {
        $settings = SiteSetting::current();

        $settings->update(['active_mode' => SiteMode::ParkingAttendant]);
        $this->get('/')
            ->assertSee('Kenalan Sama Tuan Rumah (Terpaksa)')
            ->assertSee(asset('images/tuan-rumah.jpg'));

        $settings->update(['active_mode' => SiteMode::Normal]);
        $this->get('/')
            ->assertDontSee('Kenalan Sama Tuan Rumah')
            ->assertDontSee('images/tuan-rumah.jpg');
    }
}
