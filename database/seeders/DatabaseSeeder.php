<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public const DEFAULT_PASSWORD = 'rmph2026';

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['username' => 'admin', 'name' => 'ADMINISTRATOR', 'role' => User::ROLE_ADMIN],
            ['username' => 'malejaga', 'name' => 'MARY ROSE A. ALEJAGA', 'role' => User::ROLE_CLERK],
            ['username' => 'rbabela', 'name' => 'ROGIE R. BABELA', 'role' => User::ROLE_CLERK],
            ['username' => 'lalbaladejo', 'name' => 'LIGAYA G. ALBALADEJO', 'role' => User::ROLE_CLERK],
            ['username' => 'dalejandro', 'name' => 'DIOSA V. ALEJANDRO', 'role' => User::ROLE_CLERK],
            ['username' => 'pdaliva', 'name' => 'PRENCEES L. DALIVA', 'role' => User::ROLE_CLERK],
            ['username' => 'jmedina', 'name' => 'JULIO A. MEDINA JR.', 'role' => User::ROLE_CLERK],
        ];

        foreach ($accounts as $account) {
            User::query()->firstOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => null,
                    'password' => self::DEFAULT_PASSWORD,
                    'role' => $account['role'],
                    'is_active' => true,
                ],
            );
        }
    }
}
