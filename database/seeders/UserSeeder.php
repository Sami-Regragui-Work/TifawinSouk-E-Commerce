<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Demo accounts for local development only - change the passwords
     * before any real deployment.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tifawinsouk.ma'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role_id' => Role::firstOrCreate(['name' => 'admin'])->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@tifawinsouk.ma'],
            [
                'name' => 'Demo Client',
                'password' => 'password',
                'role_id' => Role::firstOrCreate(['name' => 'client'])->id,
            ]
        );
    }
}
