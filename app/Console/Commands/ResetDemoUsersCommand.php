<?php

namespace App\Console\Commands;

use Database\Seeders\PortalUsersSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ResetDemoUsersCommand extends Command
{
    protected $signature = 'portal:reset-demo-users {--password=CleanPath123 : Plain-text password for all demo users}';

    protected $description = 'Create/reset Clean Pathways portal demo users and passwords';

    public function handle(): int
    {
        $plain = (string) $this->option('password');

        $this->call(PortalUsersSeeder::class);

        // Force password reset after seed so hashes are always correct (no double-hash).
        $emails = [
            'director@cleanpathways.com',
            'staff@cleanpathways.com',
            'board@cleanpathways.com',
            'mentor@cleanpathways.com',
            'student@cleanpathways.com',
            'partner@cleanpathways.com',
            'probation@cleanpathways.com',
        ];

        foreach ($emails as $email) {
            $user = User::query()->where('email', $email)->first();
            if (! $user) {
                $this->error("Missing user: {$email}");
                continue;
            }

            $user->forceFill([
                'password' => $plain, // User::$casts hashed handles hashing once
                'is_active' => true,
                'token_version' => ((int) $user->token_version) + 1,
            ])->save();

            $ok = Hash::check($plain, $user->fresh()->getRawOriginal('password'));
            $this->line(($ok ? '[OK] ' : '[FAIL] ').$email.' ('.$user->role.')');
        }

        $this->newLine();
        $this->info('Demo password for all accounts: '.$plain);
        $this->info('Try: director@cleanpathways.com / '.$plain);

        return self::SUCCESS;
    }
}
