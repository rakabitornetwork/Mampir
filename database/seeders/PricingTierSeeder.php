<?php

namespace Database\Seeders;

use App\Models\PricingTier;
use Illuminate\Database\Seeder;

class PricingTierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiers = [
            [
                'name' => 'Gratis',
                'price_label' => 'Rp 0',
                'description' => 'Cuma boleh lihat halaman depan, dilarang protes.',
                'features' => [
                    'Akses halaman depan (kalau lolos antrean)',
                    'Boleh baca artikel, gak boleh komentar',
                    'Bayar parkir tetap berlaku',
                ],
                'button_text' => 'Ambil yang Gratis Aja',
                'is_highlighted' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Jalur Cepat',
                'price_label' => 'Rp 99.000/bln',
                'description' => 'Tetap lemot, tapi animasi loading-nya lebih estetik.',
                'features' => [
                    'Animasi loading edisi premium',
                    'Nomor antrean dimajukan 1 digit',
                    'Tukang parkir senyum dulu sebelum malak',
                    'Prioritas dicuekin admin',
                ],
                'button_text' => 'Langganan (Nyesel Belakangan)',
                'is_highlighted' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($tiers as $tier) {
            PricingTier::query()->updateOrCreate(['name' => $tier['name']], $tier);
        }
    }
}
