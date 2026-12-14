<?php

namespace Database\Seeders;

use App\Models\WeddingWish;
use Illuminate\Database\Seeder;

class WeddingWishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $initialWishes = [
            [
                'guest_name' => 'Rania & Dimas',
                'attendance' => 'hadir',
                'guest_count' => 2,
                'message' => 'Gemes banget undangannya! Semoga sakinah, mawaddah, warahmah sampai maut memisahkan ya Sena & Adi.',
            ],
            [
                'guest_name' => 'Nadia Kusuma',
                'attendance' => 'hadir',
                'guest_count' => 1,
                'message' => 'Akhirnya tied the knot! Tidak sabar ikut merayakan hari bahagia kalian berdua di Rumah Dua Sejoli.',
            ],
            [
                'guest_name' => 'Bagas Pratama',
                'attendance' => 'hadir',
                'guest_count' => 2,
                'message' => 'Selamat menempuh hidup baru! Lancar acaranya dan selalu penuh tawa seperti kucing oren di ruang tamu kalian.',
            ],
        ];

        foreach ($initialWishes as $wish) {
            WeddingWish::query()->firstOrCreate(
                ['guest_name' => $wish['guest_name']],
                $wish,
            );
        }
    }
}
