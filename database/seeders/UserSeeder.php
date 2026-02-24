<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'dev',
                'alias' => 'Developer',
                'icon' => 'ti-terminal',
                'color' => '#696cff',
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'admin',
                'alias' => 'Administrator',
                'icon' => 'ti-user-shield',
                'color' => '#4c5da9ff',
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        Role::insert($roles);
    }
}
