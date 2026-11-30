<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@cargotrace.test', 'password' => Hash::make('password123'), 'role' => 'admin'],
            ['name' => 'Operator', 'email' => 'operator@cargotrace.test', 'password' => Hash::make('password123'), 'role' => 'operator'],
            ['name' => 'Customer', 'email' => 'customer@cargotrace.test', 'password' => Hash::make('password123'), 'role' => 'customer'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
