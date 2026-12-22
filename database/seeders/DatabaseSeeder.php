<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed one sample account per role. Password for all: "password".
     * Safe to run more than once.
     */
    public function run(): void
    {
        $accounts = [
            ['Admin User', 'admin@example.com', 'admin'],
            ['Staff User', 'staff@example.com', 'staff'],
            ['Repairman User', 'repairman@example.com', 'repairman'],
            ['Customer User', 'customer@example.com', 'customer'],
            // kept from the original seeder
            ['Test User', 'test@example.com', 'admin'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->username = explode('@', $email)[0];
            $user->password = 'password';
            $user->forceFill(['role' => $role])->save();
        }
    }
}
