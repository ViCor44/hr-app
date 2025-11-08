<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;


class DatabaseSeeder extends Seeder
{
public function run(): void
{
    \App\Models\User::factory()->create([
        'name' => 'Administrador',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
        'status' => 'approved',
    ]);

    \App\Models\User::factory(10)->create();
    \App\Models\Department::factory(5)->create();
    \App\Models\Position::factory(8)->create();
    \App\Models\Employee::factory(20)->create();
    \App\Models\Leave::factory(10)->create();
}
}