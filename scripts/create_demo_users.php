<?php
require __DIR__.'/../vendor/autoload.php';
use Illuminate\Foundation\Application;
use App\Models\User;
$app = new Application(__DIR__.'/..');
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
// Create demo users if not exist
$users = [
    ['name'=>'Admin','email'=>'admin@cargotrace.test','password'=>bcrypt('password123'),'role'=>'admin'],
    ['name'=>'Operator','email'=>'operator@cargotrace.test','password'=>bcrypt('password123'),'role'=>'operator'],
    ['name'=>'Customer','email'=>'customer@cargotrace.test','password'=>bcrypt('password123'),'role'=>'customer'],
];
foreach ($users as $data) {
    User::firstOrCreate(['email'=>$data['email']], $data);
}
?>