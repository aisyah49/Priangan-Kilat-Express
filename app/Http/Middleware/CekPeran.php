<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $user): Response
    {
        if ($request->user()->user != $user) {
            return response()->view('error403', [], 403);
        }
        return $next($request);
    }
}