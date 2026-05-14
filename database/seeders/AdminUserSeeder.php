<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ADMIN_EMAIL'],
            [
                'name' => 'ADMIN_NAME',
                'password' => Hash::make('ADMIN_PASSWORD'),
                'is_admin' => true,
            ]
        );
    }
}
