<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::putValue('board_recruiting', ['status' => 'open']);
        SiteSetting::putValue('hiring_status', ['status' => 'not_hiring']);
        SiteSetting::putValue('public_stats', [
            'legacyStudents' => 71,
            'drugFreePct' => 100,
            'estYear' => 2019,
            'supportHours' => '24/7',
        ]);
    }
}
