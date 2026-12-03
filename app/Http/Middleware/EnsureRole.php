<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return $this->deny($request, 'Authentication required.', 401);
        }

        $allowed = [];
        foreach ($roles as $roleArg) {
            foreach (explode(',', $roleArg) as $role) {
                $role = trim($role);
                if ($role !== '') {
                    $allowed[] = $role;
                }
            }
        }

        if ($allowed !== [] && ! $user->hasAnyRole($allowed)) {
            return $this->deny($request, 'You do not have permission for this action.', 403);
        }

        return $next($request);
    }

    private function deny(Request $request, string $message, int $status): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        abort($status, $message);
    }
}
