<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\StrutturaAccess;
use App\Support\StrutturaCorrente;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class AutenticaAccess
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->isJson() && strlen($request->getContent()) <= 131072, 413);
        $key = (string) $request->header('X-Access-Connessione', '');
        $config = config('access.connections.'.$key);
        $token = $request->bearerToken();
        // Collegamento automatico del portale: credenziale di servizio separata,
        // struttura canonica e abilitazione corrente, senza creare account tecnici.
        if (preg_match('/^portale-([1-9][0-9]{0,17})$/D', $key, $match)
            && app(\App\Services\AccessModulo::class)->pronto()
            && is_string($token) && strlen($token) >= 43 && strlen($token) <= 200
            && hash_equals(config('access.portal.token_hash'), hash('sha256', $token))) {
            $hotel = \App\Models\Struttura::whereKey($match[1])->whereHas('proprietario', fn ($q) => $q->where('attivo', true))->first();
            abort_unless($hotel && (string) $request->header('X-Access-Proprietario') === (string) $hotel->proprietario_id, 403);
            $actor = $hotel ? User::where('attivo', true)->where('proprietario_id', $hotel->proprietario_id)
                ->where(function ($q) use ($hotel) { $q->where('ruolo', 'proprietario')->orWhere(function ($r) use ($hotel) {
                    $r->where('ruolo', 'struttura_user')->where('struttura_id', $hotel->id);
                }); })->orderBy('id')->first() : null;
            abort_unless($hotel && $actor, 403);
            $config = ['enabled' => true, 'struttura_id' => $hotel->id, 'proprietario_id' => $hotel->proprietario_id,
                'user_id' => $actor->id, 'token_hash' => config('access.portal.token_hash')];
        }
        abort_unless(preg_match('/^[a-z0-9_-]{1,80}$/D', $key) && is_array($config)
            && ($config['enabled'] ?? false) === true && is_string($token) && strlen($token) >= 43
            && is_string($config['token_hash'] ?? null)
            && hash_equals($config['token_hash'], hash('sha256', $token)), 401);
        $user = User::find($config['user_id'] ?? 0);
        $sid = (int) ($config['struttura_id'] ?? 0);
        // Un trasferimento di proprieta o la disattivazione revoca il collegamento.
        $struttura = StrutturaAccess::query($user)->whereKey($sid)->where('attiva', true)
            ->where('proprietario_id', $config['proprietario_id'] ?? 0)->first();
        abort_unless($user && $struttura && $struttura->servizioAttivo()
            && app(\App\Services\AccessModulo::class)->stato($sid)['abilitato'], 403);
        $previousUser = Auth::user();
        $previousId = StrutturaCorrente::getId();
        Auth::setUser($user);
        StrutturaCorrente::setId($sid);
        $request->setUserResolver(fn () => $user);
        $request->attributes->set('access_struttura', $struttura);
        $request->attributes->set('access_connessione', $key);
        try {
            $response = $next($request);
            $response->headers->set('Cache-Control', 'no-store');
            return $response;
        } finally {
            StrutturaCorrente::setId($previousId);
            $previousUser ? Auth::setUser($previousUser) : Auth::forgetUser();
        }
    }
}
