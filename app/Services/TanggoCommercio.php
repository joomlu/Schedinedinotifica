<?php

namespace App\Services;

use App\Models\{LicenzaArticolo, LicenzaAssegnazione, Proprietario, Struttura, User};
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\{DB, Hash, Http, Schema, Validator};
use Illuminate\Support\Str;

final class TanggoCommercio
{
    public const PIANI = [
        'TSN-SOLO-ANNUALE' => [5000, 1, 'appartamenti'],
        'TSN-DUO-ANNUALE' => [10000, 2, 'appartamenti'],
        'TSN-MULTI-ANNUALE' => [20000, 7, 'appartamenti'],
        'TSN-STRUTTURE-ANNUALE' => [32000, 2, 'strutture'],
    ];

    public function pronto(): bool
    {
        return config('tanggo_commercio.enabled') === true
            && is_string(config('tanggo_commercio.token'))
            && preg_match('/^[A-Za-z0-9_-]{43,128}$/D', config('tanggo_commercio.token')) === 1
            && preg_match('~^https://[a-z0-9.-]+(?::[0-9]+)?$~D', (string) config('tanggo_commercio.origin')) === 1
            && hash('sha256', config('tanggo_commercio.token')) !== config('access.portal.token_hash')
            && Schema::hasTable('tanggo_clienti') && Schema::hasTable('tanggo_licenze');
    }

    public function cliente(?User $user): ?object
    {
        if (! $user || ! Schema::hasTable('tanggo_clienti')) {
            return null;
        }
        return DB::table('tanggo_clienti')->where('user_id', $user->id)->first();
    }

    public function dirittoStruttura(Struttura $struttura): bool
    {
        if (! Schema::hasTable('tanggo_clienti')) return true;
        $cliente = DB::table('tanggo_clienti')->where('proprietario_id', $struttura->proprietario_id)->first();
        if (! $cliente) return true;
        $utente = User::find($cliente->user_id);
        $licenza = $this->attiva($cliente->id);
        return config('tanggo_commercio.enabled') === true && $utente && $utente->attivo
            && $utente->proprietario?->attivo && $licenza
            && self::categoriaCompatibile($licenza->unita, $struttura);
    }

    private static function categoriaCompatibile(string $unita, Struttura $struttura): bool
    {
        return $unita === 'strutture' || ($struttura->tipologia_generale === 'Extra-alberghiera'
            && in_array(mb_strtolower(trim((string) $struttura->tipologia_struttura)), [
                'appartamento', 'appartamenti', 'appartamenti turistici',
                'case e appartamenti per vacanze (cav)', 'locazione turistica', 'locazioni turistiche',
            ], true));
    }

    public function verificaCategoria(Struttura $struttura): void
    {
        if (! Schema::hasTable('tanggo_clienti')) return;
        $cliente = DB::table('tanggo_clienti')->where('proprietario_id', $struttura->proprietario_id)->first();
        if (! $cliente) return;
        $licenza = $this->attiva($cliente->id);
        abort_unless($licenza && self::categoriaCompatibile($licenza->unita, $struttura), 422,
            'La categoria della struttura non è compresa nel piano acquistato. Contatta l’assistenza.');
    }

    public function attiva(string $cliente): ?object
    {
        return $this->licenzaAttiva($cliente);
    }

    private function licenzaAttiva(string $cliente): ?object
    {
        return DB::table('tanggo_licenze as t')->join('licenza_assegnazioni as a', 'a.id', '=', 't.assegnazione_schedina_id')
            ->where('t.cliente_id', $cliente)->where('t.revocata', false)->where('a.attiva', true)
            ->where('t.inizio_il', '<=', now()->getTimestampMs())->where('t.scade_il', '>', now()->getTimestampMs())
            ->orderByDesc('t.scade_il')->select('t.*')->first();
    }

    public function sincronizza(array $input): array
    {
        abort_unless($this->pronto(), 503, 'Circuito commerciale non attivo.');
        $data = Validator::make($input, [
            'ordine_id' => 'required|uuid', 'cliente_id' => 'required|uuid',
            'proprietario_id' => 'required|uuid', 'struttura_id' => 'required|uuid',
            'sku' => 'required|string|in:'.implode(',', array_keys(self::PIANI)),
            'nome' => 'required|string|max:120', 'email' => 'required|email|max:254',
            'email_verificata' => 'required|accepted', 'hotel' => 'required|string|max:120',
            'azienda' => 'required|string|max:120', 'piva' => 'required|regex:/^[0-9]{11}$/D',
            'licenza_schedina' => 'required|regex:/^TSN-[A-F0-9]{24}$/D',
            'licenza_id' => 'required|regex:/^TID-[A-F0-9]{24}$/D',
            'inizio_il' => 'required|integer|min:1700000000000|max:4102444800000',
            'scade_il' => 'required|integer|gt:inizio_il|max:4134067200000',
            'ambiente' => 'required|in:live', 'max_strutture' => 'required|integer|between:1,7',
            'unita' => 'required|in:appartamenti,strutture', 'imponibile' => 'required|integer',
            'revocata' => 'required|boolean',
            'indirizzo' => 'required|string|max:180', 'cap' => 'required|regex:/^[0-9]{5}$/D',
            'citta' => 'required|string|max:120', 'provincia' => 'required|regex:/^[A-Z]{2}$/D',
            'codice_fiscale' => ['required', 'regex:/^(?:[0-9]{11}|[A-Z0-9]{16})$/D'],
            'sdi' => 'required|regex:/^[A-Z0-9]{7}$/D', 'pec' => 'nullable|email|max:191',
            'profilo_struttura' => 'required|array:tipologia_generale,tipo_apertura,tipologia_struttura,regione,provincia,citta,indirizzo,cap,telefono',
            'profilo_struttura.tipologia_generale' => 'required|in:All’aperto,Alberghiera,Extra-alberghiera',
            'profilo_struttura.tipo_apertura' => 'required|in:Annuale,Stagionale',
            'profilo_struttura.tipologia_struttura' => 'required|string|max:100',
            'profilo_struttura.regione' => 'required|string|max:100',
            'profilo_struttura.provincia' => 'required|regex:/^[A-Z]{2}$/D',
            'profilo_struttura.citta' => 'required|string|max:150',
            'profilo_struttura.indirizzo' => 'required|string|max:191',
            'profilo_struttura.cap' => 'required|regex:/^[0-9]{5}$/D',
            'profilo_struttura.telefono' => 'required|string|max:20',
        ])->validate();
        $plan = self::PIANI[$data['sku']];
        abort_unless([$data['imponibile'], $data['max_strutture'], $data['unita']] === $plan, 422, 'Piano o importo non corrispondente.');
        $start = CarbonImmutable::createFromTimestampMs($data['inizio_il'], 'UTC');
        $end = CarbonImmutable::createFromTimestampMs($data['scade_il'], 'UTC');
        abort_unless($start->addYear()->getTimestampMs() === $end->getTimestampMs(), 422, 'Annualità non corrispondente.');
        $immutable = $data; unset($immutable['revocata']); ksort($immutable['profilo_struttura']); ksort($immutable);
        $digest = hash('sha256', json_encode($immutable, JSON_THROW_ON_ERROR));

        return DB::transaction(function () use ($data, $digest, $start, $end) {
            $admin = User::whereKey(config('tanggo_commercio.admin_id'))->where('attivo', true)->lockForUpdate()->first();
            abort_unless($admin && ($admin->isAdmin() || $admin->isSuperAdmin()), 503, 'Referente commerciale non configurato.');
            $old = DB::table('tanggo_licenze')->where('ordine_id', $data['ordine_id'])->lockForUpdate()->first();
            abort_if($old && ! hash_equals($old->impronta, $digest), 409, 'Ordine già registrato con dati diversi.');
            $revoked = (bool) $data['revocata'] || ($old && $old->revocata);
            $client = DB::table('tanggo_clienti')->where('id', $data['cliente_id'])->lockForUpdate()->first();
            if (! $client && ! $revoked) {
                // Non si uniscono account soltanto perché dichiarano la stessa email.
                abort_if(User::withTrashed()->where('email', $data['email'])->exists(), 409, 'Accedi all’account Schedina esistente per richiedere l’associazione.');
                $user = User::create(['name' => $data['nome'], 'email' => $data['email'],
                    'username' => 'tanggo-'.$data['cliente_id'], 'password' => Hash::make(Str::random(80)),
                    'avatar' => 'avatar-1.jpg', 'ruolo' => 'proprietario', 'attivo' => true]);
                $user->forceFill(['email_verified_at' => now()])->save();
                $owner = Proprietario::create(['admin_id' => $admin->id, 'nome' => $data['azienda'],
                    'email' => strlen($data['email']) <= 120 ? $data['email'] : null,
                    'ragione_sociale' => $data['azienda'], 'partita_iva' => $data['piva'],
                    'codice_fiscale' => $data['codice_fiscale'], 'codice_destinatario' => $data['sdi'], 'pec' => $data['pec'] ?? null,
                    'indirizzo' => $data['indirizzo'], 'cap' => $data['cap'], 'citta' => $data['citta'], 'provincia' => $data['provincia'], 'nazione' => 'Italia', 'attivo' => true]);
                $user->update(['proprietario_id' => $owner->id]);
                DB::table('tanggo_clienti')->insert(['id' => $data['cliente_id'], 'user_id' => $user->id,
                    'proprietario_id' => $owner->id, 'created_at' => now(), 'updated_at' => now()]);
                $client = DB::table('tanggo_clienti')->where('id', $data['cliente_id'])->first();
            }
            if (! $old) {
                DB::table('tanggo_licenze')->insert(['ordine_id' => $data['ordine_id'], 'cliente_id' => $data['cliente_id'],
                    'sku' => $data['sku'], 'codice_schedina' => $data['licenza_schedina'], 'codice_id' => $data['licenza_id'],
                    'max_strutture' => $data['max_strutture'], 'unita' => $data['unita'], 'impronta' => $digest,
                    'inizio_il' => $data['inizio_il'], 'scade_il' => $data['scade_il'], 'revocata' => $revoked,
                    'created_at' => now(), 'updated_at' => now()]);
            } elseif ($revoked) {
                DB::table('tanggo_licenze')->where('ordine_id', $data['ordine_id'])->update(['revocata' => true, 'updated_at' => now()]);
            }
            if (! $client) {
                return ['ordine_id' => $data['ordine_id'], 'cliente_id' => $data['cliente_id'], 'revocata' => true];
            }
            if (! $client->struttura_principale_id && ! $revoked) {
                // La scheda usa i dati dichiarati della struttura, mai l'indirizzo fiscale della sede.
                $profile = $data['profilo_struttura'];
                $structure = Struttura::create(array_merge($profile, [
                    'proprietario_id' => $client->proprietario_id, 'nome_struttura' => $data['hotel'],
                    'email' => $data['email'], 'nazione' => 'Italia',
                    'attiva' => true, 'scadenza_servizio' => $end->setTimezone('Europe/Rome')->toDateString(), 'piano' => $data['sku'],
                    'stato_pagamento' => 'pagato',
                ]));
                DB::table('tanggo_clienti')->where('id', $client->id)->update(['struttura_principale_id' => $structure->id, 'updated_at' => now()]);
                $client = DB::table('tanggo_clienti')->where('id', $client->id)->first();
            }
            $row = DB::table('tanggo_licenze')->where('ordine_id', $data['ordine_id'])->first();
            foreach (['TSN' => ['assegnazione_schedina_id', 'licenza_schedina', $data['imponibile']], 'TID' => ['assegnazione_id_id', 'licenza_id', 0]] as $product => [$column, $code, $price]) {
                if (! $row->$column && ! $revoked) {
                    $article = LicenzaArticolo::firstOrCreate(['accesso_key' => 'tanggo:'.$product], ['nome' => $product === 'TSN' ? 'SchedinaNotifica' : 'Tanggo ID incluso', 'codice' => $product, 'attivo' => true]);
                    $assignment = LicenzaAssegnazione::create(['numero_licenza' => $data[$code], 'articolo_id' => $article->id,
                        'proprietario_id' => $client->proprietario_id, 'struttura_id' => $client->struttura_principale_id,
                        'admin_id' => $admin->id, 'quantita' => 1, 'prezzo' => $price / 100, 'stato_pagamento' => 'pagato',
                        'data_inizio' => $start->setTimezone('Europe/Rome')->toDateString(), 'data_scadenza' => $end->setTimezone('Europe/Rome')->toDateString(), 'attiva' => true,
                        'note' => 'Ordine Tanggo '.$data['ordine_id']]);
                    DB::table('tanggo_licenze')->where('ordine_id', $data['ordine_id'])->update([$column => $assignment->id]);
                } elseif ($row->$column && $revoked) {
                    LicenzaAssegnazione::whereKey($row->$column)->update(['attiva' => false, 'stato_pagamento' => 'stornato']);
                }
            }
            $latest = DB::table('tanggo_licenze')->where('cliente_id', $client->id)->where('revocata', false)->max('scade_il');
            // Aggiornare solo la proiezione della scadenza; non riattivare hotel sospesi dall'amministratore.
            if ($latest) {
                Struttura::where('proprietario_id', $client->proprietario_id)->update(['scadenza_servizio' => CarbonImmutable::createFromTimestampMs($latest, 'UTC')->setTimezone('Europe/Rome')->toDateString()]);
            }
            return ['ordine_id' => $data['ordine_id'], 'cliente_id' => $client->id, 'revocata' => $revoked,
                'user_id' => (int) $client->user_id, 'proprietario_id' => (int) $client->proprietario_id,
                'strutture' => [(int) $client->struttura_principale_id]];
        }, 3);
    }

    public function verificaCreazione(Struttura $structure): void
    {
        if (! config('tanggo_commercio.enabled') || ! Schema::hasTable('tanggo_clienti')) return;
        $client = DB::table('tanggo_clienti')->where('proprietario_id', $structure->proprietario_id)->first();
        if (! $client) return;
        abort_unless(DB::transactionLevel() > 0, 409, 'La creazione richiede una transazione.');
        Proprietario::whereKey($client->proprietario_id)->lockForUpdate()->firstOrFail();
        $license = $this->attiva($client->id);
        if (! $client->struttura_principale_id) {
            $license = DB::table('tanggo_licenze')->where('cliente_id', $client->id)->where('revocata', false)
                ->where('inizio_il', '<=', now()->getTimestampMs())->where('scade_il', '>', now()->getTimestampMs())->first();
        }
        abort_unless($license, 403, 'Abbonamento Schedina non attivo.');
        abort_unless(self::categoriaCompatibile($license->unita, $structure), 422, 'La categoria della struttura non è compresa nel piano acquistato.');
        $count = Struttura::where('proprietario_id', $client->proprietario_id)->when($structure->exists, fn ($q) => $q->where('id', '<>', $structure->id))->count();
        abort_if($count >= $license->max_strutture, 422, 'Hai raggiunto il numero di unità previsto dal piano.');
    }

    public function servizioNuovaStruttura(int $owner): array
    {
        if (! config('tanggo_commercio.enabled') || ! Schema::hasTable('tanggo_clienti')) return ['attiva' => false];
        $client = DB::table('tanggo_clienti')->where('proprietario_id', $owner)->first();
        if (! $client) return ['attiva' => false];
        $license = $this->attiva($client->id);
        abort_unless($license, 403, 'Abbonamento Schedina non attivo.');
        return ['attiva' => true, 'scadenza_servizio' => CarbonImmutable::createFromTimestampMs($license->scade_il, 'UTC')->setTimezone('Europe/Rome')->toDateString(), 'piano' => $license->sku, 'stato_pagamento' => 'pagato'];
    }

    public function remoto(string $path, array $input): array
    {
        abort_unless($this->pronto(), 503, 'Accesso Tanggo temporaneamente non disponibile.');
        abort_unless(in_array($path, ['scambia', 'verifica', 'esci', 'recupero'], true), 404);
        $reply = Http::withToken(config('tanggo_commercio.token'))->acceptJson()->asJson()
            ->timeout(8)->withoutRedirecting()->post(config('tanggo_commercio.origin').'/api/commercio/schedina/'.$path, $input);
        abort_unless($reply->successful(), $reply->status() === 401 ? 401 : 503, 'Sessione Tanggo non disponibile.');
        return $reply->json();
    }
}
