<?php

namespace Tests\Feature;

use App\Models\{LicenzaAssegnazione, Proprietario, Struttura, User};
use App\Services\TanggoCommercio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB, Http};
use Illuminate\Support\Str;
use Tests\Support\StrutturaFixtures;
use Tests\TestCase;

final class TanggoCommercioTest extends TestCase
{
    use RefreshDatabase, StrutturaFixtures;
    private string $secret;
    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = $this->actor('super_admin');
        $this->secret = str_repeat('C', 64);
        config(['tanggo_commercio.enabled' => true, 'tanggo_commercio.origin' => 'https://id.example.test',
            'tanggo_commercio.token' => $this->secret, 'tanggo_commercio.admin_id' => $admin->id,
            'access.portal.enabled' => true, 'access.portal.origin' => 'https://id.example.test',
            'access.portal.token_hash' => hash('sha256', str_repeat('S', 64)), 'access.portal.issuer' => 'https://schedina.example.test']);
        $start = now()->startOfSecond();
        $this->payload = ['ordine_id' => (string) Str::uuid(), 'cliente_id' => (string) Str::uuid(),
            'proprietario_id' => (string) Str::uuid(), 'struttura_id' => (string) Str::uuid(),
            'sku' => 'TSN-SOLO-ANNUALE', 'nome' => 'Cliente sintetico', 'email' => 'cliente@example.test',
            'indirizzo' => 'Via sede 1', 'cap' => '00100', 'citta' => 'Roma', 'provincia' => 'RM', 'codice_fiscale' => '12345678901', 'sdi' => '0000000',
            'email_verificata' => true, 'hotel' => 'Appartamento sintetico', 'azienda' => 'Impresa sintetica', 'piva' => '12345678901',
            'licenza_schedina' => 'TSN-'.str_repeat('A', 24), 'licenza_id' => 'TID-'.str_repeat('B', 24),
            'inizio_il' => $start->getTimestampMs(), 'scade_il' => $start->copy()->addYear()->getTimestampMs(),
            'ambiente' => 'live', 'max_strutture' => 1, 'unita' => 'appartamenti', 'imponibile' => 5000, 'revocata' => false,
            'profilo_struttura' => ['tipologia_generale' => 'Extra-alberghiera', 'tipologia_struttura' => 'Appartamento',
                'tipo_apertura' => 'Stagionale', 'regione' => 'Lazio', 'provincia' => 'RM', 'citta' => 'Roma',
                'indirizzo' => 'Via struttura 2', 'cap' => '00100', 'telefono' => '061234567']];
    }

    private function invia(array $replace = [])
    {
        return $this->withHeaders(['Authorization' => 'Bearer '.$this->secret])->postJson('/api/tanggo/v1/abbonamento', array_replace($this->payload, $replace));
    }

    public function test_crea_cliente_struttura_e_due_licenze_annuali_idempotenti(): void
    {
        $before = User::count();
        $r = $this->invia()->assertOk()->assertJsonPath('revocata', false)->assertJsonPath('cliente_id', $this->payload['cliente_id']);
        $this->assertSame($before + 1, User::count());
        $this->assertDatabaseCount('tanggo_clienti', 1);
        $this->assertDatabaseCount('tanggo_licenze', 1);
        $this->assertDatabaseCount('licenza_assegnazioni', 2);
        $user = User::findOrFail($r['user_id']);
        $this->assertTrue($user->isProprietario());
        $this->assertTrue($user->attivo);
        $this->assertSame((int) $r['proprietario_id'], (int) $user->proprietario_id);
        $hotel = Struttura::findOrFail($r['strutture'][0]);
        $this->assertSame('Via struttura 2', $hotel->indirizzo);
        $this->assertSame('Stagionale', $hotel->tipo_apertura);
        $this->assertTrue($hotel->servizioAttivo());
        $licenses = LicenzaAssegnazione::orderBy('id')->get();
        $this->assertSame($this->payload['licenza_schedina'], $licenses[0]->codice_tracking);
        $this->assertSame($this->payload['licenza_id'], $licenses[1]->codice_tracking);
        $this->assertSame('50.00', $licenses[0]->prezzo);
        $this->assertSame('0.00', $licenses[1]->prezzo);
        $this->assertSame($licenses[0]->data_scadenza->toDateString(), $licenses[1]->data_scadenza->toDateString());
        $this->invia()->assertOk()->assertJsonPath('user_id', $user->id);
        $this->assertDatabaseCount('licenza_assegnazioni', 2);
        $this->assertSame($before + 1, User::count());
    }

    public function test_ordine_immutabile_e_importi_o_sku_non_affidati_al_richiedente(): void
    {
        $this->invia(['imponibile' => 1])->assertUnprocessable();
        $this->invia(['max_strutture' => 7])->assertUnprocessable();
        $this->invia(['sku' => 'TID-HOTEL-ANNUALE'])->assertUnprocessable();
        $this->invia(['ambiente' => 'sandbox'])->assertUnprocessable();
        $this->invia()->assertOk();
        $this->invia(['hotel' => 'Nome sostituito'])->assertConflict();
        $this->assertDatabaseCount('tanggo_licenze', 1);
    }

    public function test_revoca_irreversibile_anche_se_precede_attivazione(): void
    {
        $users = User::count();
        $this->invia(['revocata' => true])->assertOk()->assertJsonPath('revocata', true);
        $this->assertSame($users, User::count());
        $this->assertDatabaseCount('tanggo_clienti', 0);
        $this->assertDatabaseCount('licenza_assegnazioni', 0);
        $this->invia()->assertOk()->assertJsonPath('revocata', true);
        $this->assertSame($users, User::count());
    }

    public function test_revoca_spegne_le_due_assegnazioni_senza_cancellare_account_o_dati(): void
    {
        $r = $this->invia()->assertOk();
        $this->invia(['revocata' => true])->assertOk();
        $this->assertSame(0, LicenzaAssegnazione::where('attiva', true)->count());
        $this->assertNotNull(User::find($r['user_id']));
        $this->assertNotNull(Struttura::find($r['strutture'][0]));
        $this->assertNull(app(TanggoCommercio::class)->attiva($this->payload['cliente_id']));
        $this->invia()->assertJsonPath('revocata', true);
    }

    public function test_email_esistente_non_viene_associata_senza_prova_di_accesso(): void
    {
        $user = User::factory()->create(['email' => $this->payload['email']]);
        $hash = $user->password;
        $this->invia()->assertConflict();
        $this->assertSame($hash, $user->fresh()->password);
        $this->assertDatabaseCount('tanggo_clienti', 0);
        $this->assertDatabaseCount('tanggo_licenze', 0);
    }

    public function test_token_errato_feature_spenta_e_assenza_referente_non_creano_dati(): void
    {
        $this->withHeaders(['Authorization' => 'Bearer '.str_repeat('x', 64)])->postJson('/api/tanggo/v1/abbonamento', $this->payload)->assertUnauthorized();
        config(['tanggo_commercio.enabled' => false]);
        $this->invia()->assertStatus(503);
        config(['tanggo_commercio.enabled' => true, 'tanggo_commercio.admin_id' => null]);
        $this->invia()->assertStatus(503);
        $this->assertDatabaseCount('tanggo_clienti', 0);
    }

    public function test_quota_di_piano_e_attivazione_automatica_della_seconda_unita(): void
    {
        $r = $this->invia(['sku' => 'TSN-DUO-ANNUALE', 'imponibile' => 10000, 'max_strutture' => 2])->assertOk();
        $owner = Proprietario::findOrFail($r['proprietario_id']);
        $crea = fn () => Struttura::forceCreate($this->payload['profilo_struttura'] + ['proprietario_id' => $owner->id, 'nome_struttura' => 'Secondo appartamento sintetico', 'nazione' => 'Italia', 'email' => 'secondo@example.test', 'attiva' => true, 'scadenza_servizio' => now()->addYear()]);
        $next = DB::transaction($crea);
        $this->assertTrue($next->servizioAttivo());
        $this->assertSame(true, app(TanggoCommercio::class)->servizioNuovaStruttura($owner->id)['attiva']);
        try {
            DB::transaction($crea);
            $this->fail('Quota superata senza rifiuto');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assertSame(422, $e->getStatusCode());
        }
        $this->assertSame(2, Struttura::where('proprietario_id', $owner->id)->count());
    }

    public function test_sospensione_e_tenant_estraneo_rifiutati_dalla_verifica_operativa(): void
    {
        $r = $this->invia()->assertOk();
        $call = fn ($sid) => $this->postJson('/api/tanggo/v1/verifica', ['cliente_id' => $this->payload['cliente_id'], 'struttura_id' => $sid]);
        $call($r['strutture'][0])->assertOk()->assertJsonPath('abilitato', true);
        $other = $this->structureFor($this->ownerFor($this->actor('admin')));
        $call($other->id)->assertJsonPath('abilitato', false);
        Struttura::findOrFail($r['strutture'][0])->update(['attiva' => false]);
        $call($r['strutture'][0])->assertJsonPath('abilitato', false);
    }

    public function test_accesso_centrale_state_monouso_e_password_restano_nel_servizio_id(): void
    {
        $r = $this->invia()->assertOk();
        $this->flushHeaders();
        $response = $this->get('/cliente-tanggo/entra')->assertRedirect();
        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $q);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $q['state']);
        $code = str_repeat('a', 64); $token = str_repeat('b', 64);
        Http::fake(['https://id.example.test/api/commercio/schedina/scambia' => Http::response(['cliente_id' => $this->payload['cliente_id'], 'sessione' => $token]),
            'https://id.example.test/api/commercio/schedina/verifica' => Http::response(['cliente_id' => $this->payload['cliente_id'], 'attivo' => true])]);
        $this->get('/cliente-tanggo/ritorno?'.http_build_query(['state' => str_repeat('c', 64), 'code' => $code]))->assertUnauthorized();
        $this->get('/cliente-tanggo/ritorno?'.http_build_query(['state' => $q['state'], 'code' => $code]))->assertRedirect(route('access.index'));
        $this->assertAuthenticatedAs(User::find($r['user_id']));
        $this->get('/tanggo-access')->assertOk();
        $this->get('/cliente-tanggo/ritorno?'.http_build_query(['state' => $q['state'], 'code' => $code]))->assertUnauthorized();
        Http::assertSent(fn ($request) => ! str_contains($request->body(), 'password'));
    }

    public function test_scadenza_o_revoca_id_invalidano_la_sessione_schedina(): void
    {
        $r = $this->invia()->assertOk();
        $user = User::findOrFail($r['user_id']);
        Http::fake(['https://id.example.test/*' => Http::response([], 401)]);
        $this->flushHeaders();
        $this->actingAs($user)->withSession(['password_hash_web' => $user->password, 'tanggo_sessione' => str_repeat('a', 64)])
            ->get('/tanggo-access')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_sito_registrazione_e_recupero_convergono_sul_circuito_id(): void
    {
        $r = $this->invia()->assertOk();
        $this->flushHeaders();
        $this->get('/acquista/solo')->assertRedirect('https://id.example.test/registrazione?sku=TSN-SOLO-ANNUALE');
        $this->get('/acquista/prezzo-libero')->assertNotFound();
        $this->get('/register')->assertRedirect('https://id.example.test/registrazione?sku=TSN-STRUTTURE-ANNUALE');
        Http::fake(['https://id.example.test/api/commercio/schedina/recupero' => Http::response(['ok' => true])]);
        $this->post('/password/email', ['email' => $this->payload['email']])->assertRedirect(route('login'));
        $this->get('/prezzi')->assertOk()->assertSee('/acquista/solo', false)->assertSee('Acquista online');
    }

    public function test_tariffe_pubblicate_e_piani_di_provisioning_corrispondono(): void
    {
        $catalog = json_decode(file_get_contents(base_path('web/assets/catalogo-commerciale.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach (TanggoCommercio::PIANI as $sku => [$price, $max, $unit]) {
            $key = strtolower(explode('-', $sku)[1]);
            $this->assertStringContainsString((string) ($price / 100), $catalog['plans'][$key]['price']);
        }
    }
    public function test_un_errore_parziale_annulla_tutta_la_creazione_e_il_tentativo_successivo_riprende(): void
    {
        $before = User::count(); $inject = true;
        Struttura::created(function ($s) use (&$inject) { if ($inject && $s->nome_struttura === 'Appartamento sintetico') throw new \RuntimeException('Guasto sintetico dopo creazione struttura'); });
        $this->invia()->assertStatus(500);
        $this->assertSame($before, User::count());
        $this->assertDatabaseCount('tanggo_clienti', 0);
        $this->assertDatabaseCount('tanggo_licenze', 0);
        $this->assertDatabaseCount('licenza_assegnazioni', 0);
        $inject = false;
        $this->invia()->assertOk();
        $this->assertDatabaseCount('tanggo_clienti', 1);
        $this->assertDatabaseCount('licenza_assegnazioni', 2);
    }

    public function test_chiavi_estranee_nel_profilo_e_annualita_scorretta_sono_rifiutate(): void
    {
        $profile = $this->payload['profilo_struttura']; $profile['questura_wskey'] = 'NON-AMMESSA';
        $this->invia(['profilo_struttura' => $profile])->assertUnprocessable();
        $this->invia(['scade_il' => $this->payload['scade_il'] + 86400000])->assertUnprocessable();
        $this->assertDatabaseCount('tanggo_clienti', 0);
    }

    public function test_la_scadenza_precisa_blocca_i_diritti_senza_cancellare_i_dati(): void
    {
        $this->invia()->assertOk();
        $this->assertNotNull(app(TanggoCommercio::class)->attiva($this->payload['cliente_id']));
        $this->travelTo(\Carbon\CarbonImmutable::createFromTimestampMs($this->payload['scade_il'], 'UTC'));
        $this->assertNull(app(TanggoCommercio::class)->attiva($this->payload['cliente_id']));
        $this->assertDatabaseCount('tanggo_clienti', 1);
        $this->assertDatabaseCount('licenza_assegnazioni', 2);
    }

    public function test_preflight_blocca_account_precedente_prima_di_qualsiasi_acquisto(): void
    {
        User::factory()->create(['email' => $this->payload['email']]);
        $this->withHeaders(['Authorization' => 'Bearer '.$this->secret])->postJson('/api/tanggo/v1/disponibilita',
            ['cliente_id' => $this->payload['cliente_id'], 'email' => $this->payload['email']])->assertConflict();
        $this->assertDatabaseCount('tanggo_licenze', 0);
    }

    public function test_password_centrale_non_diventa_una_password_locale_divergente(): void
    {
        $r = $this->invia()->assertOk(); $user = User::findOrFail($r['user_id']); $hash = $user->password;
        $this->flushHeaders();
        Http::fake(['https://id.example.test/*' => Http::response(['cliente_id' => $this->payload['cliente_id'], 'attivo' => true])]);
        $this->actingAs($user)->withSession(['password_hash_web' => $hash, 'tanggo_sessione' => str_repeat('a', 64), 'struttura_corrente_id' => $r['strutture'][0]])
            ->post('/gestione-operativa/profilo/password', [])->assertRedirect('https://id.example.test/password/forgot');
        $this->assertSame($hash, $user->fresh()->password);
    }

    public function test_date_visibili_delle_due_licenze_coerenti_con_il_fuso_del_cliente(): void
    {
        $start = \Carbon\CarbonImmutable::parse('2026-12-31T23:30:00Z');
        $this->travelTo($start);
        $r = $this->invia(['inizio_il' => $start->getTimestampMs(), 'scade_il' => $start->addYear()->getTimestampMs()])->assertOk();
        foreach (LicenzaAssegnazione::all() as $license) {
            $this->assertSame('2027-01-01', $license->data_inizio->toDateString());
            $this->assertSame('2028-01-01', $license->data_scadenza->toDateString());
        }
        $this->assertSame('2028-01-01', Struttura::find($r['strutture'][0])->scadenza_servizio->toDateString());
    }

    public function test_revoca_blocca_anche_reception_api_e_servizio_senza_toccare_altri_clienti(): void
    {
        $r = $this->invia()->assertOk();
        $hotel = Struttura::findOrFail($r['strutture'][0]);
        $reception = $this->actor('struttura_user', $r['proprietario_id'], $hotel->id);
        $other = $this->structureFor($this->ownerFor($this->actor('admin')));
        $this->flushHeaders();
        $this->actingAs($reception)->withSession(['struttura_corrente_id' => $hotel->id])->get('/clienti')->assertOk();
        $this->invia(['revocata' => true])->assertOk();
        $this->assertFalse($hotel->fresh()->servizioAttivo());
        $this->assertTrue($other->servizioAttivo());
        $this->flushHeaders();
        $this->get('/clienti')->assertForbidden();
        $this->withHeaders(['Authorization' => 'Bearer '.str_repeat('S', 64), 'X-Access-Connessione' => 'portale-'.$hotel->id, 'X-Access-Proprietario' => (string) $r['proprietario_id']])
            ->postJson('/api/access/v1/profilo', [])->assertForbidden();
    }

    public function test_piano_appartamenti_rifiuta_hotel_sia_prima_attivazione_sia_su_unita_aggiuntiva(): void
    {
        $profilo = array_replace($this->payload['profilo_struttura'], ['tipologia_generale' => 'Alberghiera', 'tipologia_struttura' => 'Albergo']);
        $this->invia(['profilo_struttura' => $profilo])->assertUnprocessable();
        $this->assertDatabaseCount('tanggo_clienti', 0);
        $r = $this->invia(['sku' => 'TSN-DUO-ANNUALE', 'imponibile' => 10000, 'max_strutture' => 2])->assertOk();
        try {
            DB::transaction(fn () => $this->structureFor(Proprietario::findOrFail($r['proprietario_id'])));
            $this->fail('Hotel ammesso nel piano appartamenti');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assertSame(422, $e->getStatusCode());
        }
        $hotel = Struttura::findOrFail($r['strutture'][0]);
        try {
            $hotel->update(['tipologia_generale' => 'Alberghiera', 'tipologia_struttura' => 'Albergo']);
            $this->fail('Categoria cambiata senza verifica del piano');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assertSame(422, $e->getStatusCode());
        }
        $this->assertSame('Appartamento', $hotel->fresh()->tipologia_struttura);
        $this->assertSame(1, Struttura::where('proprietario_id', $r['proprietario_id'])->count());
    }

}
