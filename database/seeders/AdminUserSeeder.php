<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@contentflux.test'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin12345'),
                'role_id'  => $adminRole->id,
            ]
        );
    }
}
