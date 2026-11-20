<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPasswordBaru
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user != null && $user->wajib_ganti_password) {
            return response()->json([
                'pesan'                => 'Anda wajib mengganti password terlebih dahulu.',
                'wajib_ganti_password' => true,
            ], 403);
        }

        return $next($request);
    }
}