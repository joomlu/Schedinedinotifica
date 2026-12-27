<?php

// Adattatore esclusivo del laboratorio attestato: nessuna destinazione esterna.
$identity = \Tests\Support\TestingEnvironment::requireIsolatedRuntime();
$app->booted(function () use ($app, $identity) {
    $file = $identity['checkout'].'/storage/framework/testing/commercio-browser.json';
    $fixture = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    if (($fixture['identity'] ?? null) !== $identity['identity']) throw new RuntimeException('Fixture commerciale non attestata.');
    config(['tanggo_commercio.enabled' => true, 'tanggo_commercio.origin' => 'https://id.example.test',
        'tanggo_commercio.token' => str_repeat('C', 64), 'tanggo_commercio.admin_id' => $fixture['admin_id'],
        'access.portal.enabled' => true, 'access.portal.origin' => 'https://id.example.test',
        'access.portal.issuer' => 'https://schedina.example.test', 'access.portal.token_hash' => hash('sha256', str_repeat('S', 64)),
        'cache.default' => 'file', 'cache.stores.file.path' => storage_path('framework/cache/data')]);
    \Illuminate\Support\Facades\Http::fake(['https://id.example.test/api/commercio/schedina/*' => function ($request) use ($file, $identity) {
        $fixture = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        $port = $fixture['port'] ?? 0; $pid = $fixture['pid'] ?? 0;
        if ($fixture['identity'] !== $identity['identity'] || ! is_int($port) || $port < 49152 || $port > 65535 || ! is_int($pid) || $pid < 1 || ! posix_kill($pid, 0)) throw new RuntimeException('Ricevente commerciale sintetico non vivo.');
        $url = parse_url($request->url());
        if ($url['scheme'] !== 'https' || $url['host'] !== 'id.example.test' || ! str_starts_with($url['path'], '/api/commercio/schedina/')) throw new RuntimeException('Origine non ammessa.');
        $response = (new \GuzzleHttp\Client(['timeout' => 5, 'allow_redirects' => false, 'http_errors' => false]))
            ->post('http://127.0.0.1:'.$port.$url['path'], ['headers' => ['Host' => 'id.example.test', 'Authorization' => $request->header('Authorization')[0] ?? '', 'Content-Type' => 'application/json'], 'body' => $request->body()]);
        return \Illuminate\Support\Facades\Http::response((string) $response->getBody(), $response->getStatusCode(), ['Content-Type' => 'application/json']);
    }]);
});
