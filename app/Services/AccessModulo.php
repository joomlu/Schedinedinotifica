<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

final class AccessModulo
{
    public function stato(int $sid): array
    {
        // Compatibilità con il ricevente precedente prima della migrazione additiva.
        $rows = Schema::hasTable('access_abilitazioni')
            ? DB::table('access_abilitazioni')->whereIn('ambito', ['tutti', 'struttura:'.$sid])->get()->keyBy('ambito') : collect();
        $global = $rows->get('tutti'); $local = $rows->get('struttura:'.$sid);
        return ['abilitato' => ($global ? (bool) $global->abilitato : true) && ($local ? (bool) $local->abilitato : true),
            'tutti' => $global ? (bool) $global->abilitato : true,
            'locale' => $local ? (bool) $local->abilitato : true,
            'versione' => ($global->versione ?? 'iniziale').':'.($local->versione ?? 'iniziale')];
    }
    public function imposta(string $ambito, bool $abilitato): void
    {
        DB::transaction(function () use ($ambito, $abilitato) {
            DB::table('access_abilitazioni')->updateOrInsert(['ambito' => $ambito],
                ['abilitato' => $abilitato, 'versione' => (string) Str::uuid(), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('access_abilitazioni_eventi')->insert(['user_id' => auth()->id(), 'ambito' => $ambito, 'abilitato' => $abilitato, 'created_at' => now()]);
        });
    }
    public function pronto(): bool
    {
        $origin = config('access.portal.origin');
        $issuer = config('access.portal.issuer') ?: config('app.url');
        return config('access.portal.enabled') === true && is_string($origin)
            && preg_match('~^https://[a-z0-9.-]+(?::[0-9]+)?$~D', $origin) === 1
            && is_string($issuer) && preg_match('~^https://[a-z0-9.-]+(?::[0-9]+)?$~D', $issuer) === 1
            && is_string(config('access.portal.token_hash')) && preg_match('/^[a-f0-9]{64}$/D', config('access.portal.token_hash')) === 1
            && Schema::hasTable('access_abilitazioni');
    }
}
