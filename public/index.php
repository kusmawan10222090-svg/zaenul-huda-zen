<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Cek apakah aplikasi sedang dalam mode perbaikan (maintenance)
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Daftarkan Autoloader Composer agar semua file Laravel bisa terbaca
require __DIR__.'/../vendor/autoload.php';

// Jalankan Aplikasi Laravelnya
$app = require_once __DIR__.'/../bootstrap/app.php';

$handle = function (Request $request) use ($app) {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    $response = $kernel->handle($request);

    $response->send();

    $kernel->terminate($request, $response);
};

$handle(Request::capture());