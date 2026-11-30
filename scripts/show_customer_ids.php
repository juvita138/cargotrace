<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$customer = App\Models\User::where('email','customer@cargotrace.test')->first();
$customer2 = App\Models\User::where('email','customer2@cargotrace.test')->first();

echo "Customer1 ID: {$customer->id}\n";
echo "Customer2 ID: {$customer2->id}\n";
?>