<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\User;
use App\Models\Shipment;
$customer = User::find(3);
if(!$customer) { echo "Customer not found\n"; exit; }
echo "Customer ID {$customer->id}, shipments: ".Shipment::where('user_id',$customer->id)->count()."\n";
?>