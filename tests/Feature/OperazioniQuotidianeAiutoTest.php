<?php

namespace Tests\Feature;

use App\Services\AccessModulo;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Support\StrutturaFixtures;
use Tests\TestCase;

class OperazioniQuotidianeAiutoTest extends TestCase
{
    use DatabaseTransactions, StrutturaFixtures;

    public function test_accessi_quotidiani_rispettano_abilitazione_e_struttura(): void
    {
        $owner = $this->ownerFor($this->actor('admin'));
        $hotel = $this->structureFor($owner);
        $user = $this->actor('struttura_user', $owner->id, $hotel->id);
        $other = $this->structureFor($this->ownerFor($this->actor('admin')));
        $this->actingAs($user)->withSession(['struttura_corrente_id' => $hotel->id]);
        $response = $this->get('/dashboard')->assertOk();
        foreach (['clienti', 'schedine', 'checkin', 'tanggo-id', 'tassa', 'tavola-a', 'questura', 'calendario', 'notifiche'] as $area) {
            $response->assertSee('data-dashboard-area="'.$area.'"', false);
        }
        $response->assertDontSee($other->nome_struttura);
        $this->get('/tanggo-access')->assertOk()->assertSee('/aiuto/moduli/tanggo-id', false);
        app(AccessModulo::class)->imposta('struttura:'.$hotel->id, false);
        $this->get('/dashboard')->assertOk()->assertDontSee('data-dashboard-area="tanggo-id"', false);
        $this->get('/tanggo-access')->assertForbidden();
        $this->get('/tanggo-access?struttura_id='.$other->id)->assertForbidden();
        app(AccessModulo::class)->imposta('struttura:'.$hotel->id, true);
        $hotel->update(['scadenza_servizio' => now()->subDay()]);
        $this->get('/dashboard')->assertForbidden()->assertDontSee('data-dashboard-area="tanggo-id"', false);
    }

    public function test_manualistica_conservata_ricercabile_e_stampabile(): void
    {
        $hotel = $this->structureFor(null);
        $this->actingAs($this->actor('struttura_user', null, $hotel->id));
        $response = $this->get('/aiuto/generale')->assertOk();
        $response->assertViewHas('modules', function ($modules) {
            $slugs = array_column($modules, 'slug');
            $this->assertCount(count(array_unique($slugs)), $slugs);
            foreach (['operazioni-quotidiane', 'tanggo-id', 'struttura', 'configurazioni', 'clienti', 'schedine', 'arrivi', 'web-checkin', 'questura', 'tavola-a', 'presenze', 'tassa-soggiorno', 'notifiche', 'utenti-consegne', 'supporto-online', 'cestino', 'invio-telematico', 'statistica', 'calendario'] as $slug) {
                $this->assertContains($slug, $slugs);
            }
            return true;
        });
        foreach (['/aiuto/moduli/tanggo-id', '/aiuto/stampa?section=modules&module=tanggo-id', '/aiuto/stampa?section=general'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('Tanggo ID: documenti e check-in')
                ->assertSee('https://id.tanggo.software/manuale', false)
                ->assertSee('3. Trasferire e completare in Schedina')
                ->assertSee('non effettua alcun invio automatico agli enti');
        }
        $this->get('/aiuto/moduli/operazioni-quotidiane')->assertOk()->assertSee('compleanni');
        $this->get('/aiuto/moduli/notifiche')->assertOk();
        $this->get('/aiuto/moduli/web-checkin')->assertOk();
        $this->get('/aiuto/moduli/calendario')->assertOk();
    }
}
