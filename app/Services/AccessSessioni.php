<?php
namespace App\Services;
use App\Models\User;
use App\Support\StrutturaAccess;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/** Codici opachi monouso, scambiati dal servizio via HTTPS; nessuna password condivisa. */
final class AccessSessioni
{
    public static function chiaveSessione(string $id): string { return 'access:login:'.hash('sha256', $id); }
    public function emetti($user, $hotel, string $state, string $sessionId): string
    {
        $code = Str::random(64); $until = now()->addMinutes(min(480, max(1, (int) config('session.lifetime', 120))));
        $sessionKey = self::chiaveSessione($sessionId);
        $marker = Cache::get($sessionKey) ?? Str::random(64);
        Cache::put($sessionKey, $marker, $until);
        Cache::put('access:code:'.hash('sha256', $code), [
            'centrale_sessione' => app(TanggoCommercio::class)->cliente($user) ? request()->session()->get('tanggo_sessione') : null,
            'utente_id' => (int) $user->id, 'utente_versione' => Cache::get('access:utente:'.$user->id, 'iniziale'), 'struttura_id' => (int) $hotel->id,
            'state' => $state, 'login' => $sessionKey, 'marker' => $marker,
            'password' => $user->getAuthPassword(), 'modulo' => app(AccessModulo::class)->stato($hotel->id)['versione'],
            'scade_il' => $until->getTimestampMs(),
        ], now()->addSeconds(60));
        return $code;
    }
    public function scambia(string $code, string $state): array
    {
        $key = 'access:code:'.hash('sha256', $code);
        return Cache::lock($key.':lock', 10)->block(3, function () use ($key, $state) {
            $grant = Cache::get($key);
            abort_unless(is_array($grant) && hash_equals($grant['state'], $state), 401);
            Cache::forget($key);
            $profile = $this->profilo($grant);
            $token = Str::random(64);
            Cache::put('access:grant:'.hash('sha256', $token), $grant, now()->addMinutes(min(480, max(1, (int) config('session.lifetime', 120)))));
            return [...$profile, 'sessione' => $token];
        });
    }
    public function verifica(string $token): array
    {
        $grant = Cache::get('access:grant:'.hash('sha256', $token));
        abort_unless(is_array($grant), 401);
        return $this->profilo($grant);
    }
    private function profilo(array $grant): array
    {
        abort_unless($grant['scade_il'] > now()->getTimestampMs()
            && Cache::get($grant['login']) === $grant['marker']
            && Cache::get('access:utente:'.$grant['utente_id'], 'iniziale') === $grant['utente_versione'], 401);
        $user = User::find($grant['utente_id']);
        abort_unless($user && $user->attivo && hash_equals($grant['password'], $user->getAuthPassword()), 401);
        $central = app(TanggoCommercio::class)->cliente($user);
        if ($central) {
            abort_unless(is_string($grant['centrale_sessione'] ?? null) && app(TanggoCommercio::class)->attiva($central->id), 401);
            $verified = app(TanggoCommercio::class)->remoto('verifica', ['sessione' => $grant['centrale_sessione']]);
            abort_unless(($verified['cliente_id'] ?? null) === $central->id && ($verified['attivo'] ?? null) === true, 401);
        }
        $hotel = StrutturaAccess::query($user, true)->whereKey($grant['struttura_id'])->first();
        abort_unless($hotel && $hotel->servizioAttivo() && $hotel->proprietario?->attivo && (int) $hotel->proprietario_id > 0, 403);
        $module = app(AccessModulo::class)->stato($hotel->id);
        abort_unless($module['abilitato'] && hash_equals($grant['modulo'], $module['versione']), 403);
        return ['utente_id' => (int) $user->id, 'nome' => $user->displayLabel(),
            'struttura_id' => (int) $hotel->id, 'nome_struttura' => $hotel->nome_struttura,
            'proprietario_id' => (int) $hotel->proprietario_id, 'scade_il' => $grant['scade_il']];
    }
}
