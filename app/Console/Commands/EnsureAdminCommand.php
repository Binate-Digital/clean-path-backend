<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class EnsureAdminCommand extends Command
{
    protected $signature = 'admin:ensure
                            {--email=admin@cleanpathways.com : Admin email}
                            {--password=CleanPath123 : Admin password}
                            {--name=Site Administrator : Admin display name}';

    protected $description = 'Ensure admins table exists and a demo admin account is present (safe for staging).';

    public function handle(): int
    {
        if (! Schema::hasTable('admins')) {
            $this->error('Table `admins` is missing. Run: php artisan migrate --force');

            return self::FAILURE;
        }

        $email = (string) $this->option('email');
        $password = (string) $this->option('password');
        $name = (string) $this->option('name');

        $admin = Admin::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->info('Admin ready: '.$admin->email);
        $this->line('Login at /admin/login');

        return self::SUCCESS;
    }
}
