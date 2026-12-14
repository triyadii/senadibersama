<?php

namespace Database\Seeders;

use App\Models\InvitationSetting;
use Illuminate\Database\Seeder;

class InvitationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (InvitationSetting::query()->doesntExist()) {
            InvitationSetting::query()->create(InvitationSetting::defaultAttributes());
        }
    }
}
