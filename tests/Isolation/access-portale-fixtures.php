<?php
require_once __DIR__.'/../Support/TestingEnvironment.php';
\Tests\Support\TestingEnvironment::requireIsolatedRuntime();
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
\Tests\Support\TestingEnvironment::configureApplication($app);
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$fixture = new class {
    use \Tests\Support\StrutturaFixtures;
    public function prepara(): array {
        $owner = $this->ownerFor($this->actor('admin'));
        $a = $this->structureFor($owner); $b = $this->structureFor($owner);
        $a->update(['nome_struttura' => 'Hotel Access Uno sintetico']); $b->update(['nome_struttura' => 'Hotel Access Due sintetico']);
        $password = 'Password-Fixture-Access-123!';
        $u = $this->actor('proprietario', $owner->id); $u->update(['name' => 'Operatore sintetico', 'display_name' => 'Operatore sintetico', 'avatar' => '', 'username' => 'access-ui', 'password' => bcrypt($password)]);
        $root = $this->actor('super_admin'); $root->update(['name' => 'Superamministratore sintetico', 'display_name' => 'Superamministratore sintetico', 'avatar' => '', 'username' => 'access-root', 'password' => bcrypt($password)]);
        foreach ([16 => 'OSPITE SINGOLO', 17 => 'CAPOFAMIGLIA', 18 => 'CAPOGRUPPO', 19 => 'FAMILIARE', 20 => 'MEMBRO GRUPPO'] as $code => $name) \App\Models\TipoAlloggiato::firstOrCreate(['codice' => $code], ['descrizione' => $name]);
        return ['hotels' => [$a->id, $b->id], 'login' => 'access-ui', 'admin_login' => 'access-root', 'password' => $password];
    }
};
try {
$data = $fixture->prepara();
file_put_contents(public_path('access-ui-fixture.json'), json_encode($data));
$node = '/home/collaudo.guest/access-schedine-parallelo-20261220/runtime/node-v24.14.0-linux-arm64/bin/node';
$env = getenv(); $env['ACCESS_CANDIDATE'] = '/home/collaudo.guest/tanggo-id-rilascio-20261227';
$process = proc_open([$node, __DIR__.'/access-circuito.js'], [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, base_path(), $env);
fclose($pipes[0]); $stdout = stream_get_contents($pipes[1]); $stderr = stream_get_contents($pipes[2]); fclose($pipes[1]); fclose($pipes[2]);
$status = proc_close($process); if ($status !== 0) throw new RuntimeException('Collaudo congiunto non positivo: '.$stdout.$stderr);
$result = json_decode($stdout, true, flags: JSON_THROW_ON_ERROR);
foreach ($result['bozze'] as $i => $id) {
    $s = \App\Models\Schedina::withoutGlobalScopes()->findOrFail($id);
    if ((int) $s->struttura_id !== $data['hotels'][$i] || $s->circuito !== 'bozza' || $s->customer_privacy_consent || $s->questura_sent_at || $s->istat_sent_at) throw new RuntimeException('Bozza o isolamento non conformi.');
}
if (\Illuminate\Support\Facades\DB::table('access_importazioni')->whereIn('schedina_id', $result['bozze'])->count() !== 2) throw new RuntimeException('Ricevute mancanti o duplicate.');
echo 'Circuito congiunto reale in rete isolata: '.json_encode($result, JSON_UNESCAPED_UNICODE)."\n";

} catch (\Throwable $error) { fwrite(STDERR, "Fixture Access non completata: ".$error->getMessage()."\n"); exit(1); }
