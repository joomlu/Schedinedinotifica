<?php
namespace Tests\Feature;
use App\Services\AccessModulo;
use App\Services\AccessSessioni;
use App\Support\StrutturaCorrente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\Support\StrutturaFixtures;
use Tests\TestCase;
final class AccessPortaleTest extends TestCase {
    use RefreshDatabase, StrutturaFixtures;
    private $hotel; private $reception; private $owner; private string $secret;
    protected function setUp(): void {
        parent::setUp(); Cache::flush();
        $this->owner = $this->ownerFor($this->actor('admin'));
        $this->hotel = $this->structureFor($this->owner);
        $this->reception = $this->actor('struttura_user', $this->owner->id, $this->hotel->id);
        $this->secret = str_repeat('s', 64);
        config(['app.url' => 'https://schedina.example.test', 'access.portal.enabled' => true,
            'access.portal.origin' => 'https://access.example.test', 'access.portal.token_hash' => hash('sha256', $this->secret)]);
    }
    private function code(string $state = ''): array {
        $state = $state ?: str_repeat('a', 64);
        $this->actingAs($this->reception)->withSession(['struttura_corrente_id' => $this->hotel->id]);
        $response = $this->get('/tanggo-access/autorizza?'.http_build_query(['struttura_id' => $this->hotel->id, 'state' => $state, 'azione' => 'documenti']))->assertRedirect();
        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
        return $query;
    }
    private function api(string $path, array $data) {
        return $this->withHeaders(['Authorization' => 'Bearer '.$this->secret])->postJson('/api/access/v1/sessione/'.$path, $data);
    }
    public function test_accesso_scambio_monouso_e_profilo_vincolato(): void {
        $code = $this->code();
        $reply = $this->api('scambia', $code)->assertOk()->assertJsonPath('struttura_id', $this->hotel->id)
            ->assertJsonPath('utente_id', $this->reception->id)->assertJsonPath('collegamento.connessioni.0.id', 'portale-'.$this->hotel->id);
        $this->api('scambia', $code)->assertUnauthorized();
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertOk()->assertJsonMissingPath('password')->assertJsonMissingPath('collegamento');
    }
    public function test_state_errato_non_consuma_il_codice_legittimo(): void {
        $code = $this->code(); $wrong = $code; $wrong['state'] = str_repeat('b', 64);
        $this->api('scambia', $wrong)->assertUnauthorized();
        $this->api('scambia', $code)->assertOk();
    }
    public function test_codice_scaduto_e_credenziale_servizio_errata_rifiutati(): void {
        $code = $this->code();
        $this->withHeaders(['Authorization' => 'Bearer '.str_repeat('x', 64)])->postJson('/api/access/v1/sessione/scambia', $code)->assertUnauthorized();
        $this->travel(61)->seconds(); $this->api('scambia', $code)->assertUnauthorized();
    }
    public function test_struttura_estranea_e_operatore_non_attivo_rifiutati(): void {
        $other = $this->structureFor($this->ownerFor($this->actor('admin')));
        $this->actingAs($this->reception)->get('/tanggo-access/autorizza?'.http_build_query(['struttura_id' => $other->id, 'state' => str_repeat('a',64), 'azione' => 'documenti']))->assertForbidden();
        $this->reception->update(['attivo' => false]);
        $this->actingAs($this->reception)->get('/tanggo-access')->assertRedirect();
    }
    public function test_disabilitazione_locale_revoca_sessione_e_non_tocca_altro_hotel(): void {
        $code = $this->code(); $reply = $this->api('scambia', $code)->assertOk();
        $other = $this->structureFor($this->owner);
        app(AccessModulo::class)->imposta('struttura:'.$this->hotel->id, false);
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertForbidden();
        $this->assertTrue(app(AccessModulo::class)->stato($other->id)['abilitato']);
        app(AccessModulo::class)->imposta('struttura:'.$this->hotel->id, true);
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertForbidden();
    }
    public function test_blocco_generale_prevale_sulle_scelte_locali(): void {
        $module = app(AccessModulo::class); $this->assertTrue($module->stato($this->hotel->id)['abilitato']);
        $module->imposta('tutti', false); $module->imposta('struttura:'.$this->hotel->id, true);
        $this->assertFalse($module->stato($this->hotel->id)['abilitato']);
        $this->actingAs($this->reception)->withSession(['struttura_corrente_id' => $this->hotel->id])->get('/tanggo-access')->assertForbidden();
    }
    public function test_solo_superamministratore_puo_abilitare_e_disabilitare(): void {
        $data = ['ambito' => 'struttura:'.$this->hotel->id, 'abilitato' => '0'];
        foreach ([$this->reception, $this->actor('proprietario', $this->owner->id), $this->actor('admin')] as $user) {
            $this->actingAs($user)->put('/superadmin/tanggo-access', $data)->assertForbidden();
        }
        $this->actingAs($this->actor('super_admin'))->put('/superadmin/tanggo-access', $data)->assertRedirect();
        $this->assertFalse(app(AccessModulo::class)->stato($this->hotel->id)['abilitato']);
        $this->get('/superadmin/tanggo-access')->assertOk()->assertSee('Disponibilità generale');
    }
    public function test_logout_e_password_modificata_revocano_l_accesso(): void {
        $code = $this->code(); $reply = $this->api('scambia', $code)->assertOk();
        $this->get('/logout')->assertRedirect();
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertUnauthorized();
        $code = $this->code(); $reply = $this->api('scambia', $code)->assertOk();
        $this->reception->update(['password' => bcrypt('Password-nuova-sintetica')]);
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertUnauthorized();
    }
    public function test_scadenza_servizio_e_trasferimento_proprietario_revocano(): void {
        $code = $this->code(); $reply = $this->api('scambia', $code)->assertOk();
        $this->hotel->update(['scadenza_servizio' => now()->subDay()]);
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertForbidden();
        $this->hotel->update(['scadenza_servizio' => now()->addYear(), 'proprietario_id' => $this->ownerFor($this->actor('admin'))->id]);
        $this->api('verifica', ['sessione' => $reply['sessione']])->assertForbidden();
    }
    public function test_ritorno_alla_bozza_non_apre_schedine_altrui(): void {
        $this->actingAs($this->reception)->withSession(['struttura_corrente_id' => $this->hotel->id]);
        $this->get('/tanggo-access/ritorno?struttura_id='.$this->hotel->id.'&schedina_id=999999')->assertNotFound();
        $this->get('/tanggo-access')->assertOk()->assertSee('Acquisisci documenti')->assertSee('Invita al check-in');
    }
    public function test_importazione_api_disabilitata_dal_modulo(): void {
        config(['access.connections.fixture' => ['enabled' => true, 'struttura_id' => $this->hotel->id, 'proprietario_id' => $this->owner->id, 'user_id' => $this->reception->id, 'token_hash' => hash('sha256', $this->secret)]]);
        app(AccessModulo::class)->imposta('struttura:'.$this->hotel->id, false);
        $this->withHeaders(['Authorization' => 'Bearer '.$this->secret, 'X-Access-Connessione' => 'fixture'])->postJson('/api/access/v1/profilo', [])->assertForbidden();
    }
    public function test_credenziale_portale_non_autorizza_destinazioni_arbitrarie(): void {
        $this->withHeaders(['Authorization' => 'Bearer '.$this->secret, 'X-Access-Connessione' => 'portale-'.$this->hotel->id, 'X-Access-Proprietario' => (string) $this->owner->id])->postJson('/api/access/v1/profilo', [])->assertOk()->assertJsonPath('struttura_id', $this->hotel->id);
        $this->withHeaders(['X-Access-Connessione' => 'portale-0'.$this->hotel->id])->postJson('/api/access/v1/profilo', [])->assertUnauthorized();
    }
    public function test_disabilitare_il_collegamento_non_modifica_utenti_o_dati(): void {
        config(['access.portal.enabled' => false]);
        $this->actingAs($this->reception)->withSession(['struttura_corrente_id' => $this->hotel->id])->get('/tanggo-access')->assertOk()->assertSee('deve essere configurato');
        $this->get('/tanggo-access/avvia')->assertStatus(503);
        $this->assertDatabaseCount('schedina', 0); $this->assertDatabaseCount('access_importazioni', 0);
    }
    public function test_collegamento_automatico_revocato_dopo_cambio_proprietario(): void {
        $headers = ['Authorization' => 'Bearer '.$this->secret, 'X-Access-Connessione' => 'portale-'.$this->hotel->id, 'X-Access-Proprietario' => (string) $this->owner->id];
        $this->withHeaders($headers)->postJson('/api/access/v1/profilo', [])->assertOk();
        $newOwner = $this->ownerFor($this->actor('admin'));
        $this->actor('proprietario', $newOwner->id);
        $this->hotel->update(['proprietario_id' => $newOwner->id]);
        $this->withHeaders($headers)->postJson('/api/access/v1/profilo', [])->assertForbidden();
        $headers['X-Access-Proprietario'] = (string) $newOwner->id;
        $this->withHeaders($headers)->postJson('/api/access/v1/profilo', [])->assertOk();
    }

}
