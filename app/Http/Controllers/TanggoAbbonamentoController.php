<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\{AccessModulo, TanggoCommercio};
use Illuminate\Http\Request;

final class TanggoAbbonamentoController extends Controller
{
    public function store(Request $request, TanggoCommercio $service)
    {
        return response()->json($service->sincronizza($request->json()->all()));
    }

    public function verifica(Request $request, TanggoCommercio $service)
    {
        $input = $request->validate(['cliente_id' => 'required|uuid', 'struttura_id' => 'required|integer|min:1']);
        $client = \Illuminate\Support\Facades\DB::table('tanggo_clienti')->where('id', $input['cliente_id'])->first();
        $user = $client ? User::find($client->user_id) : null;
        $hotel = $client ? \App\Models\Struttura::where('proprietario_id', $client->proprietario_id)->find($input['struttura_id']) : null;
        $allowed = $client && $user && $user->attivo && $user->isProprietario()
            && (int) $user->proprietario_id === (int) $client->proprietario_id && $user->proprietario?->attivo
            && $hotel && $hotel->servizioAttivo() && $service->attiva($client->id)
            && app(AccessModulo::class)->stato($hotel->id)['abilitato'];
        return response()->json(['abilitato' => (bool) $allowed]);
    }

    public function disponibilita(Request $request, TanggoCommercio $service)
    {
        $admin = User::find(config('tanggo_commercio.admin_id'));
        abort_unless($service->pronto() && app(AccessModulo::class)->pronto()
            && $admin && $admin->attivo && ($admin->isSuperAdmin() || $admin->isAdmin()), 503);
        $input = $request->validate(['cliente_id' => 'nullable|uuid', 'email' => 'nullable|email|max:254']);
        if (! empty($input['email']) && ! empty($input['cliente_id'])) {
            $mapped = \Illuminate\Support\Facades\DB::table('tanggo_clienti')->where('id', $input['cliente_id'])->exists();
            abort_if(! $mapped && User::withTrashed()->where('email', $input['email'])->exists(), 409, 'Account Schedina già esistente: associazione da verificare prima del pagamento.');
        }
        return response()->json(['pronto' => true, 'piani' => TanggoCommercio::PIANI]);
    }
}
