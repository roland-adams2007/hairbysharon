<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Roland',
            'last_name' => 'Adams',
            'publicid' => Str::uuid()->toString(),
            'email' => 'admin@hairbysharon.com',
            'phone' => null,
            'password' => bcrypt('admin'),
            'role' => 'admin',
        ]);
    }
}
