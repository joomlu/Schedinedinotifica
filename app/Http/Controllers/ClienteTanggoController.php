<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\{AccessoOperativoService, TanggoCommercio};
use App\Support\StrutturaCorrente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;

final class ClienteTanggoController extends Controller
{
    public function acquista(Request $request, string $piano)
    {
        $plans = ['solo' => 'SOLO', 'duo' => 'DUO', 'multi' => 'MULTI', 'strutture' => 'STRUTTURE'];
        abort_unless(isset($plans[$piano]), 404);
        if (! config('tanggo_commercio.enabled')) return redirect('/contatti?piano='.$piano.'&motivo=informazioni#demo');
        return redirect()->away(config('tanggo_commercio.origin').'/registrazione?sku=TSN-'.$plans[$piano].'-ANNUALE')->header('Cache-Control', 'no-store');
    }

    public function entra(Request $request, TanggoCommercio $service)
    {
        abort_unless($service->pronto(), 503, 'Accesso Tanggo in preparazione.');
        $state = bin2hex(random_bytes(32));
        $request->session()->put('tanggo_accesso', ['state' => $state, 'until' => now()->addMinutes(5)->getTimestamp()]);
        return redirect()->away(config('tanggo_commercio.origin').'/schedina/cliente?state='.$state)
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function ritorno(Request $request, TanggoCommercio $service)
    {
        $input = $request->validate(['state' => 'required|regex:/^[a-f0-9]{64}$/D', 'code' => 'required|regex:/^[a-f0-9]{64}$/D']);
        $pending = $request->session()->get('tanggo_accesso');
        abort_unless(is_array($pending) && $pending['until'] > now()->getTimestamp()
            && hash_equals($pending['state'], $input['state']), 401, 'Riparti dall’accesso Tanggo.');
        $request->session()->forget('tanggo_accesso');
        $grant = $service->remoto('scambia', $input);
        abort_unless(is_string($grant['cliente_id'] ?? null) && Str::isUuid($grant['cliente_id'])
            && preg_match('/^[a-f0-9]{64}$/D', $grant['sessione'] ?? '') === 1, 401);
        $client = DB::table('tanggo_clienti')->where('id', $grant['cliente_id'])->first();
        $user = $client ? User::find($client->user_id) : null;
        abort_unless($user && $user->attivo && $user->isProprietario() && $user->proprietario?->attivo
            && (int) $user->proprietario_id === (int) $client->proprietario_id && $service->attiva($client->id), 403, 'Account o licenza non disponibili.');
        abort_if($request->user() && (int) $request->user()->id !== (int) $user->id, 409, 'Esci dall’account attuale prima di cambiare identità.');
        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->put('password_hash_web', $user->getAuthPassword());
        $request->session()->put('tanggo_sessione', $grant['sessione']);
        StrutturaCorrente::setId((int) $client->struttura_principale_id);
        app(AccessoOperativoService::class)->open($user, $request);
        return redirect()->route('access.index')->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }
}
