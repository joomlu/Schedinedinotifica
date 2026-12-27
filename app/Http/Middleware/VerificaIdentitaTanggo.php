<?php

namespace App\Http\Middleware;

use App\Services\TanggoCommercio;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class VerificaIdentitaTanggo
{
    public function handle(Request $request, Closure $next)
    {
        $service = app(TanggoCommercio::class);
        $client = $service->cliente($request->user());
        if (! $client || $request->routeIs('cliente-tanggo.*', 'logout', 'password.*')) {
            return $next($request);
        }
        $token = $request->session()->get('tanggo_sessione');
        try {
            abort_unless(is_string($token) && $request->user()->isProprietario()
                && (int) $request->user()->proprietario_id === (int) $client->proprietario_id
                && $request->user()->proprietario?->attivo && $service->attiva($client->id), 401);
            $reply = $service->remoto('verifica', ['sessione' => $token]);
            abort_unless(($reply['cliente_id'] ?? null) === $client->id && ($reply['attivo'] ?? null) === true, 401);
        } catch (\Throwable $e) {
            // Un guasto remoto non diventa un'autorizzazione operativa.
            if (method_exists($e, 'getStatusCode') && $e->getStatusCode() === 401) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->with('status', 'Accedi con il tuo account Tanggo; verifica anche la validità della licenza.');
            }
            abort(503, 'Verifica dell’account Tanggo temporaneamente non disponibile. Riprova senza cambiare la password.');
        }
        return $next($request);
    }
}
