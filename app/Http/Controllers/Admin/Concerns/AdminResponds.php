<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait AdminResponds
{
    protected function adminSuccess(Request $request, string $message, ?string $redirect = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => $redirect,
            ]);
        }

        if ($redirect) {
            return redirect()->to($redirect)->with('status', $message);
        }

        return back()->with('status', $message);
    }
}
