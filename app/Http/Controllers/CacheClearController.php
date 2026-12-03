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
        ]);
    }
}
