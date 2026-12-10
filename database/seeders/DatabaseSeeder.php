<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Factories are avoided here so seeding also works on a server
     * installed with `composer install --no-dev`.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'amon@teslatech.my.id']);
        $admin->forceFill([
            'name' => 'Admin Mampir',
            'password' => Hash::make('gantengmax'),
            'email_verified_at' => now(),
            'is_admin' => true,
        ])->save();

        $this->call([
            SiteSettingSeeder::class,
            PricingTierSeeder::class,
            PostSeeder::class,
        ]);
    }
}
