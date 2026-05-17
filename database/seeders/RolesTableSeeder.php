<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);

        // Admin user
        User::firstOrCreate([
            'email' => 'ashraf@gmail.com'
        ], [
            'name' => 'Ashraf Admin',
            'password' => Hash::make('password'),
            'role_id' => 1,
        ]);
    }
}