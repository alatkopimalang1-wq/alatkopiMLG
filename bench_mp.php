<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Filament\Pages\PenerimaanPesananTikTok;

$start = microtime(true);
$page = new PenerimaanPesananTikTok();
$orders1 = $page->orders;
$orders2 = $page->orders;
$stats = $page->stats;
$filtered = $page->filteredOrders;
$elapsed = (microtime(true) - $start) * 1000;

echo "Total orders: " . count($orders1) . PHP_EOL;
echo "Time elapsed: " . round($elapsed, 2) . " ms" . PHP_EOL;
