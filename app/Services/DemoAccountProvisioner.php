<?php

namespace App\Services;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class DemoAccountProvisioner
{
    public function ensure(): void
    {
        if (!config('demo.enabled')) {
            return;
        }

        if (!Schema::hasTable('users') || !Schema::hasTable('clients')) {
            return;
        }

        if (User::query()->exists()) {
            return;
        }

        $accounts = collect((array) config('demo.accounts', []));
        if ($accounts->isEmpty()) {
            return;
        }

        $createdUsers = [];

        foreach ($accounts as $account) {
            $email = strtolower(trim((string) ($account['email'] ?? '')));
            if ($email === '') {
                continue;
            }

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => trim((string) ($account['name'] ?? 'Demo User')),
                    'phone' => trim((string) ($account['phone'] ?? '')) ?: null,
                    'role' => trim((string) ($account['role'] ?? 'client')) ?: 'client',
                    'password' => (string) ($account['password'] ?? 'demo@1234'),
                ]
            );

            $createdUsers[strtolower((string) $user->role)] = $user;
        }

        $adminUser = $createdUsers['admin'] ?? $createdUsers['owner'] ?? $createdUsers['manager'] ?? reset($createdUsers) ?: null;
        $clientUser = $createdUsers['client'] ?? null;

        if ($clientUser instanceof User) {
            Client::query()->updateOrCreate(
                ['email' => $clientUser->email],
                [
                    'user_id' => $clientUser->id,
                    'created_by' => $adminUser?->id,
                    'name' => $clientUser->name,
                    'phone' => $clientUser->phone,
                    'company' => 'Demo Realty Group',
                    'status' => 'active',
                    'notes' => 'Auto-provisioned demo client account to keep portal login available after restore or reset.',
                    'notify_portal' => true,
                    'notify_invoice_email' => true,
                ]
            );
        }
    }
}
