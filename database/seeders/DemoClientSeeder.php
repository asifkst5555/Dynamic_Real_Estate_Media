<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoClientSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();

        $clients = [
            [
                'user_id' => $clientUser?->id,
                'name' => 'Client',
                'email' => 'client@dynamic.com',
                'phone' => '+15140000002',
                'company' => 'Carter Signature Properties',
                'address' => '125 Kingsley Crescent, Metro Area',
                'status' => 'active',
                'notes' => 'Primary portal account used to showcase the full client journey from login through booking, billing, and delivery.',
                'notify_portal' => true,
                'notify_invoice_email' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Sophie Laurent',
                'email' => 'vip.client@dynamic-demo.test',
                'phone' => '+15140000012',
                'company' => 'Laurent Private Collection Realty',
                'address' => '88 Bellevue Heights, Metro Area',
                'status' => 'vip',
                'notes' => 'VIP brokerage account showing high-value projects, premium media delivery, and recurring work.',
                'notify_portal' => true,
                'notify_invoice_email' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Daniel Mercer',
                'email' => 'repeat.client@dynamic-demo.test',
                'phone' => '+15140000013',
                'company' => 'Mercer Urban Advisory',
                'address' => '12 Aurora Tower, Metro Area',
                'status' => 'active',
                'notes' => 'Established brokerage account with repeat business, active projects, and a visible payment history.',
                'notify_portal' => false,
                'notify_invoice_email' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Ava Campbell',
                'email' => 'pending.client@dynamic-demo.test',
                'phone' => '+15140000014',
                'company' => 'Campbell Premier Advisory',
                'address' => '240 Crescent Harbor, North District',
                'status' => 'pending',
                'notes' => 'Pending registration sample so buyers can see how new client signups appear for admin review.',
                'notify_portal' => true,
                'notify_invoice_email' => false,
            ],
            [
                'user_id' => null,
                'name' => 'Noah Fischer',
                'email' => 'blocked.client@dynamic-demo.test',
                'phone' => '+15140000015',
                'company' => 'Fischer Residential Advisory',
                'address' => '15 Brookstone Crescent, West End',
                'status' => 'blocked',
                'notes' => 'Blocked client example for admin moderation and access-control demos.',
                'notify_portal' => false,
                'notify_invoice_email' => false,
            ],
        ];

        foreach ($clients as $attributes) {
            $email = strtolower((string) $attributes['email']);

            Client::query()->updateOrCreate(
                ['email' => $email],
                [
                    'user_id' => $attributes['user_id'],
                    'created_by' => $admin?->id,
                    'name' => $attributes['name'],
                    'email' => $email,
                    'phone' => $attributes['phone'],
                    'company' => $attributes['company'],
                    'address' => $attributes['address'],
                    'status' => $attributes['status'],
                    'notes' => $attributes['notes'],
                    'notify_portal' => (bool) $attributes['notify_portal'],
                    'notify_invoice_email' => (bool) $attributes['notify_invoice_email'],
                ]
            );
        }
    }
}
