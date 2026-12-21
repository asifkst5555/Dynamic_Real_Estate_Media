<?php

namespace Database\Seeders;

use App\Models\ClientInvoice;
use App\Models\ClientInvoicePayment;
use App\Models\ClientProject;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoInvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();

        $projects = ClientProject::query()
            ->whereIn('title', [
                '45 Kingsley Wharf - Signature Launch',
                '12 Aurora Tower - Skyline Collection',
                '88 Bellevue Heights - Estate Premiere',
                '240 Crescent Harbor - Loft Reveal',
            ])
            ->get()
            ->keyBy('title');

        $invoiceSpecs = [
            [
                'project_title' => '45 Kingsley Wharf - Signature Launch',
                'number' => 'INV-DYNAMIC-DEMO-0001',
                'amount' => 640.00,
                'status' => 'sent',
                'amount_paid' => 0.00,
                'due_date' => now()->addDays(5),
            ],
            [
                'project_title' => '12 Aurora Tower - Skyline Collection',
                'number' => 'INV-DYNAMIC-DEMO-0002',
                'amount' => 405.00,
                'status' => 'partial',
                'amount_paid' => 202.50,
                'due_date' => now()->addDays(3),
            ],
            [
                'project_title' => '88 Bellevue Heights - Estate Premiere',
                'number' => 'INV-DYNAMIC-DEMO-0003',
                'amount' => 980.00,
                'status' => 'paid',
                'amount_paid' => 980.00,
                'due_date' => now()->subDay(),
            ],
            [
                'project_title' => '240 Crescent Harbor - Loft Reveal',
                'number' => 'INV-DYNAMIC-DEMO-0004',
                'amount' => 680.00,
                'status' => 'paid',
                'amount_paid' => 680.00,
                'due_date' => now()->subDays(2),
            ],
            [
                'project_title' => '88 Bellevue Heights - Estate Premiere',
                'number' => 'INV-DYNAMIC-DEMO-0005',
                'amount' => 320.00,
                'status' => 'draft',
                'amount_paid' => 0.00,
                'due_date' => now()->addDays(7),
            ],
            [
                'project_title' => '45 Kingsley Wharf - Signature Launch',
                'number' => 'INV-DYNAMIC-DEMO-0006',
                'amount' => 240.00,
                'status' => 'overdue',
                'amount_paid' => 0.00,
                'due_date' => now()->subDays(4),
            ],
        ];

        foreach ($invoiceSpecs as $index => $spec) {
            $project = $projects->get($spec['project_title']);
            if (!$project) {
                continue;
            }

            $invoice = ClientInvoice::query()->updateOrCreate(
                ['invoice_number' => $spec['number']],
                [
                    'client_id' => $project->client_id,
                    'client_project_id' => $project->id,
                    'created_by' => $admin?->id,
                    'amount' => $spec['amount'],
                    'amount_paid' => $spec['amount_paid'],
                    'balance_due' => round($spec['amount'] - $spec['amount_paid'], 2),
                    'currency' => 'USD',
                    'status' => $spec['status'],
                    'issued_at' => now()->subDays(8 - $index),
                    'due_date' => $spec['due_date'],
                    'paid_at' => $spec['status'] === 'paid' ? now()->subHours(4 + $index) : null,
                    'notes' => 'Client billing record covering reminder, partial payment, overdue, and settled scenarios.',
                    'payment_provider' => in_array($spec['status'], ['partial', 'paid'], true) ? 'stripe' : null,
                    'payment_reference' => in_array($spec['status'], ['partial', 'paid'], true) ? 'PAY-DEMO-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT) : null,
                    'payment_method' => in_array($spec['status'], ['partial', 'paid'], true) ? 'card' : null,
                    'payment_meta' => in_array($spec['status'], ['partial', 'paid'], true) ? ['seeded' => true, 'gateway' => 'demo_mode'] : null,
                ]
            );

            if ($spec['amount_paid'] > 0) {
                ClientInvoicePayment::query()->updateOrCreate(
                    ['client_invoice_id' => $invoice->id, 'reference' => 'PMT-' . $invoice->invoice_number],
                    [
                        'created_by' => $admin?->id,
                        'amount' => $spec['amount_paid'],
                        'currency' => 'USD',
                        'provider' => 'stripe',
                        'method' => 'card',
                        'meta' => ['seeded' => true],
                        'paid_at' => now()->subHours(3 + $index),
                    ]
                );
            }
        }
    }
}
