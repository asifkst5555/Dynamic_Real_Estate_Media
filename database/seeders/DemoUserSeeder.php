<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = collect((array) config('demo.accounts', []));

        foreach ($accounts as $account) {
            $email = strtolower(trim((string) ($account['email'] ?? '')));
            if ($email === '') {
                continue;
            }

            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => (string) ($account['name'] ?? 'Demo User'),
                    'phone' => $account['phone'] ?? null,
                    'role' => (string) ($account['role'] ?? 'client'),
                    'password' => (string) ($account['password'] ?? 'demo@1234'),
                ]
            );
        }
    }
}
