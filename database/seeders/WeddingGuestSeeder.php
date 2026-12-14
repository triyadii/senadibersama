<?php

namespace Database\Seeders;

use App\Models\WeddingGuest;
use Illuminate\Database\Seeder;

class WeddingGuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            ['name' => 'Budi Santoso', 'group_label' => 'Teman Kantor', 'is_sent' => false],
            ['name' => 'Keluarga Besar Bapak Ahmad', 'group_label' => 'Keluarga', 'is_sent' => false],
            ['name' => 'Rania & Partner', 'group_label' => 'Sahabat', 'is_sent' => true],
        ];

        foreach ($samples as $guest) {
            WeddingGuest::query()->firstOrCreate(
                ['name' => $guest['name']],
                $guest,
            );
        }
    }
}
