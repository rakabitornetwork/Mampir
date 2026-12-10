<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $author = User::query()->where('email', 'amon@teslatech.my.id')->firstOrFail();

        $posts = [
            [
                'title' => 'Panduan Lengkap Numpang Wi-Fi Tetangga Secara Bermartabat',
                'slug' => 'panduan-numpang-wifi-tetangga',
                'excerpt' => 'Karena kuota itu mahal, tapi harga diri lebih mahal. Sedikit.',
                'content' => <<<'MD'
Numpang Wi-Fi tetangga adalah seni. Bukan sekadar menebak kata sandi `12345678`, tapi juga membangun hubungan sosial yang sehat.

## Langkah 1: Basa-basi

Mulailah dengan menyapa. "Pak, mangganya berbuah lebat ya." Jangan langsung tanya password, nanti kelihatan niatnya.

## Langkah 2: Beri Suguhan

Bawakan gorengan. Lima ribu dapat empat. Investasi kecil untuk bandwidth besar.

## Langkah 3: Tahu Diri

Jangan download film 4K. Cukup buka email dan pura-pura kerja.

> Ingat: Wi-Fi tetangga itu seperti mampir. Boleh, asal jangan nginep.
MD,
                'views_count' => 128,
            ],
            [
                'title' => 'Kenapa Server Kami Selalu Istirahat Makan Siang dari Jam 11.30',
                'slug' => 'kenapa-server-istirahat-makan-siang',
                'excerpt' => 'Klarifikasi resmi dari tim infrastruktur yang juga sedang makan siang.',
                'content' => <<<'MD'
Banyak pengunjung bertanya, "Kok servernya istirahat makan siang lama banget?"

Jawabannya sederhana: **server juga manusia**. Oke, bukan manusia. Tapi dia punya perasaan. Mungkin.

Jadwal resmi server kami:

- 08.00 - 09.00: Apel pagi
- 09.00 - 11.30: Pura-pura sibuk
- 11.30 - 15.00: Istirahat makan siang
- 15.00 - 16.00: Siap-siap pulang

Mohon maklum. Kami sedang mengupayakan efisiensi dengan cara bekerja lebih sedikit.
MD,
                'views_count' => 64,
            ],
            [
                'title' => 'Tarif Parkir Rp 2.000: Sebuah Kajian Ekonomi Makro',
                'slug' => 'kajian-ekonomi-tarif-parkir',
                'excerpt' => 'Mengapa tukang parkir selalu muncul tepat saat Anda mau pergi?',
                'content' => <<<'MD'
Fenomena ini telah lama diteliti oleh para ahli: tukang parkir tidak pernah terlihat saat Anda datang, tapi selalu hadir saat Anda pulang.

## Teori Kemunculan Mendadak

Peneliti kami menduga tukang parkir memiliki kemampuan *teleportasi berbasis suara mesin*. Begitu mesin menyala, peluit berbunyi.

## Dampak Ekonomi

Dengan tarif Rp 2.000 per kunjungan dan rata-rata 3 pengunjung sehari, website ini berpotensi meraup Rp 6.000 per hari. Cukup untuk beli kopi sachet dan sisanya ditabung untuk bayar server.

**Kesimpulan:** Terus, terus, mundur... PRIIITTT!
MD,
                'views_count' => 256,
            ],
        ];

        foreach ($posts as $post) {
            $attributes = Arr::except($post, 'views_count');

            $author->posts()
                ->updateOrCreate(
                    ['slug' => $attributes['slug']],
                    [...$attributes, 'status' => PostStatus::Published],
                )
                ->forceFill(['views_count' => $post['views_count']])
                ->save();
        }
    }
}
