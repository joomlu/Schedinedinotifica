<?php

namespace App\Http\Middleware;

use App\Services\TanggoCommercio;
use Closure;
use Illuminate\Http\Request;

final class AutenticaTanggoCommercio
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(app(TanggoCommercio::class)->pronto(), 503);
        $token = $request->bearerToken();
        abort_unless(is_string($token) && strlen($token) <= 128
            && hash_equals(hash('sha256', config('tanggo_commercio.token')), hash('sha256', $token)), 401);
        abort_unless($request->isJson(), 415);
        abort_if(strlen($request->getContent()) > 16384, 413);
        return $next($request)->header('Cache-Control', 'no-store');
    }
}
