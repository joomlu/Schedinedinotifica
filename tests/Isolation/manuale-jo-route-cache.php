<?php

require_once __DIR__.'/../Support/TestingEnvironment.php';
\Tests\Support\TestingEnvironment::requireIsolatedRuntime();
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
\Tests\Support\TestingEnvironment::configureApplication($app);
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$status = \Illuminate\Support\Facades\Artisan::call('route:cache');
if ($status !== 0 || ! is_file($app->getCachedRoutesPath())) {
    throw new \RuntimeException('Cache route del candidato non generata.');
}
echo "PASS: cache route generata nel solo runtime effimero prima delle prove browser.\n";
