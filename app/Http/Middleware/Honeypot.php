<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Honeypot
{
    public function handle(Request $request, Closure $next): Response
    {
        if (filled($request->input('website_url_trap'))) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true]);
            }

            return redirect()->back();
        }

        return $next($request);
    }
}
