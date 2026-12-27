<?php
require_once __DIR__.'/../Support/TestingEnvironment.php';
$info = \Tests\Support\TestingEnvironment::requireIsolatedRuntime();
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
\Tests\Support\TestingEnvironment::configureApplication($app);
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
$admin = \App\Models\User::factory()->create(['ruolo' => 'super_admin', 'attivo' => true]);
foreach ([16 => 'OSPITE SINGOLO',17 => 'CAPOFAMIGLIA',18 => 'CAPOGRUPPO',19 => 'FAMILIARE',20 => 'MEMBRO GRUPPO'] as $code => $name) \App\Models\TipoAlloggiato::firstOrCreate(['codice' => $code], ['descrizione' => $name]);
$marker = storage_path('framework/testing/commercio-browser.json');
if (! is_dir(dirname($marker))) mkdir(dirname($marker), 0700, true);
file_put_contents($marker, json_encode(['identity' => $info['identity'], 'admin_id' => $admin->id]));
$node = '/home/collaudo.guest/access-schedine-parallelo-20261220/runtime/node-v24.14.0-linux-arm64/bin/node';
$env = getenv(); $env['TANGGO_CANDIDATE'] = '/home/collaudo.guest/commercio-tanggo-id-20261227';
$process = proc_open([$node, __DIR__.'/commercio-circuito.js'], [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']], $pipes, base_path(), $env);
fclose($pipes[0]);$out = stream_get_contents($pipes[1]);$error = stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$status = proc_close($process);
if ($status !== 0) throw new RuntimeException('Circuito commerciale non positivo: '.$out.$error);
$result = json_decode($out, true, 512, JSON_THROW_ON_ERROR);
if (\Illuminate\Support\Facades\DB::table('tanggo_clienti')->count() !== 1 || \Illuminate\Support\Facades\DB::table('tanggo_licenze')->count() !== 1 || \App\Models\LicenzaAssegnazione::count() !== 2) throw new RuntimeException('Conteggi indipendenti delle licenze non corrispondenti.');
$sheet = \App\Models\Schedina::withoutGlobalScopes()->findOrFail($result['bozza']);
if ($sheet->circuito !== 'bozza' || $sheet->questura_sent_at || $sheet->istat_sent_at) throw new RuntimeException('Bozza o divieto trasmissione non rispettati.');
echo 'Circuito commerciale reale, provider simulato: '.json_encode($result)."\n";

} catch (\Throwable $error) { fwrite(STDERR, "Fixture commerciale non completata: ".$error->getMessage()."\n"); exit(1); }
