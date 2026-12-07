<?php

use App\Http\Controllers\Webhook\MidtransController;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[$script, $barrier, $worker] = $argv;
$deadline = microtime(true) + 15;
file_put_contents($barrier.'/ready-'.$worker, 'ready');
while (! is_file($barrier.'/start') && microtime(true) < $deadline) {
    usleep(1000);
}
if (! is_file($barrier.'/start')) {
    exit(2);
}

try {
    $payload = json_decode(file_get_contents($barrier.'/payload'), true, flags: JSON_THROW_ON_ERROR);
    $request = Request::create('/webhooks/midtrans', 'POST', $payload, server: [
        'HTTP_ACCEPT' => 'application/json',
    ]);
    app(MidtransController::class)->store($request);
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.': '.$exception->getMessage());

    exit(1);
}
