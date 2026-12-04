<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@cleanpathways.com'],
            [
                'name' => 'Site Administrator',
                'password' => 'CleanPath123',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
