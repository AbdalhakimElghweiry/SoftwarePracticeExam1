<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenType
{
    /**
     * @param  class-string  $model
     */
    public function handle(Request $request, Closure $next, string $model): Response
    {
        if (! ($request->user() instanceof $model)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
