<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Services\AccessModulo;
final class AutenticaAccessPortale {
    public function handle(Request $request, Closure $next) {
        abort_unless(app(AccessModulo::class)->pronto(), 503);
        $token = $request->bearerToken();
        abort_unless(is_string($token) && strlen($token) >= 43 && strlen($token) <= 200
            && hash_equals(config('access.portal.token_hash'), hash('sha256', $token)), 401);
        abort_unless($request->isJson() && strlen($request->getContent()) <= 4096, 413);
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store');
        return $response;
    }
}
