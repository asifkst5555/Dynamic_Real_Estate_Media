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

        $this->ensureAllDemoAccounts();
    }

    public function ensureAllDemoAccounts(): void
    {
        if (!config('demo.enabled')) {
            return;
        }

        if (!Schema::hasTable('users') || !Schema::hasTable('clients')) {
            return;
        }

        $accounts = collect((array) config('demo.accounts', []));
        if ($accounts->isEmpty()) {
            return;
        }

        $createdUsers = [];

        foreach ($accounts as $account) {
            $user = $this->upsertAccountFromConfig($account);
            if ($user instanceof User) {
                $createdUsers[strtolower((string) $user->role)] = $user;
            }
        }

        $adminUser = $createdUsers['admin'] ?? $createdUsers['owner'] ?? $createdUsers['manager'] ?? reset($createdUsers) ?: null;
        $clientUser = $createdUsers['client'] ?? null;

        if ($clientUser instanceof User) {
            $this->ensureDemoClientProfile($clientUser, $adminUser instanceof User ? $adminUser : null);
        }
    }

    public function ensureRoleAccount(string $role): ?User
    {
        if (!config('demo.enabled')) {
            return null;
        }

        if (!Schema::hasTable('users')) {
            return null;
        }

        $normalizedRole = strtolower(trim($role));
        $account = collect((array) config('demo.accounts', []))
            ->first(static fn (array $item): bool => strtolower(trim((string) ($item['role'] ?? ''))) === $normalizedRole);

        if (!is_array($account)) {
            return null;
        }

        $email = strtolower(trim((string) ($account['email'] ?? '')));
        if ($email === '') {
            return null;
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing instanceof User) {
            if ($normalizedRole === 'client' && Schema::hasTable('clients')) {
                $this->ensureDemoClientProfile($existing, null);
            }

            return $existing;
        }

        $user = $this->upsertAccountFromConfig($account);

        if ($user instanceof User && $normalizedRole === 'client' && Schema::hasTable('clients')) {
            $adminUser = User::query()->where('role', 'admin')->first();
            $this->ensureDemoClientProfile($user, $adminUser);
        }

        return $user;
    }

    public function targetRouteForRole(?string $role): string
    {
        $normalizedRole = strtolower(trim((string) $role));

        return match ($normalizedRole) {
            'photographer' => 'admin.projects.index',
            'editor' => 'admin.media-delivery.index',
            'admin', 'owner', 'manager' => 'admin.dashboard',
            default => 'user.dashboard',
        };
    }

    private function upsertAccountFromConfig(array $account): ?User
    {
        $email = strtolower(trim((string) ($account['email'] ?? '')));
        if ($email === '') {
            return null;
        }

        return User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => trim((string) ($account['name'] ?? 'Demo User')),
                'phone' => trim((string) ($account['phone'] ?? '')) ?: null,
                'role' => trim((string) ($account['role'] ?? 'client')) ?: 'client',
                'password' => (string) ($account['password'] ?? 'demo@1234'),
            ]
        );
    }

    private function ensureDemoClientProfile(User $clientUser, ?User $adminUser): void
    {
        Client::query()->firstOrCreate(
            ['email' => $clientUser->email],
            [
                'user_id' => $clientUser->id,
                'created_by' => $adminUser?->id,
                'name' => $clientUser->name,
                'phone' => $clientUser->phone,
                'company' => 'Carter Signature Properties',
                'address' => '125 Kingsley Crescent, Metro Area',
                'status' => 'active',
                'notes' => 'Auto-provisioned demo client account to keep portal login available after restore or reset.',
                'notify_portal' => true,
                'notify_invoice_email' => true,
            ]
        );
    }
}
