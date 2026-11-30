<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Http\Request;

$customer = User::where('email','customer@cargotrace.test')->first();
Auth::login($customer);
$controller = new DashboardController();
$response = $controller->index(new Request());
// $response is a view, get data
$viewData = $response->getData();
print_r($viewData);
?>