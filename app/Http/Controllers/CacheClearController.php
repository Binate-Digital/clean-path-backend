<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class CacheClearController extends Controller
{
    public function __invoke()
    {
        $ran = [];

        foreach (['config:clear', 'route:clear', 'view:clear', 'cache:clear'] as $command) {
            Artisan::call($command);
            $ran[] = [
                'command' => 'php artisan '.$command,
                'output' => trim(Artisan::output()) ?: 'OK',
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Cache cleared successfully.',
            'ran' => $ran,
            'hint' => 'Do not run route:cache on subdirectory staging hosts.',
            'admin_panel' => [
                'migrate' => 'php artisan migrate --force',
                'seed_admin' => 'php artisan db:seed --class=AdminSeeder --force',
                'or' => 'php artisan admin:ensure',
                'login' => [
                    'email' => 'admin@cleanpathways.com',
                    'password' => 'CleanPath123',
                    'path' => '/admin/login',
                ],
            ],
        ]);
    }
}
