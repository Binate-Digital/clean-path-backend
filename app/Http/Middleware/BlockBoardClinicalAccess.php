<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Board accounts cannot access clinical / UA / medical record routes.
 */
class BlockBoardClinicalAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isBoard() && $this->isClinicalPath($request)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Board accounts cannot access clinical or medical records.',
                ], 403);
            }

            abort(403, 'Board accounts cannot access clinical or medical records.');
        }

        return $next($request);
    }

    private function isClinicalPath(Request $request): bool
    {
        return $request->is(
            'api/v1/clinical*',
            'api/v1/*/clinical*',
            'api/v1/ua*',
            'api/v1/medical*',
            'api/v1/portal/journal*',
            'api/v1/portal/safety*',
            'api/v1/portal/gps*',
            'api/v1/portal/partner-documents*',
            'portal/clinical*',
        );
    }
}
