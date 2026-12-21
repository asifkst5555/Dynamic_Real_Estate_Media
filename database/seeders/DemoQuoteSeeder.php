<?php

namespace Database\Seeders;

use App\Models\LeadProfile;
use App\Models\QuoteBuild;
use App\Models\QuoteEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoQuoteSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();

        $leads = LeadProfile::query()
            ->whereIn('email', [
                'lead.olivia@dynamic-demo.test',
                'lead.daniel@dynamic-demo.test',
                'lead.maya@dynamic-demo.test',
                'lead.ethan@dynamic-demo.test',
                'lead.sophia@dynamic-demo.test',
            ])
            ->get()
            ->keyBy('email');

        $quoteSpecs = [
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0001',
                'lead_email' => 'lead.olivia@dynamic-demo.test',
                'status' => 'reviewed',
                'listing_type' => 'luxury_home',
                'services' => ['photo', 'video'],
                'line_items' => [
                    ['label' => 'Premium photography', 'amount' => 295],
                    ['label' => 'Cinematic video', 'amount' => 345],
                ],
                'total' => 640,
                'notes' => 'Premium waterfront listing quotation ready for client approval.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0002',
                'lead_email' => 'lead.daniel@dynamic-demo.test',
                'status' => 'contacted',
                'listing_type' => 'condo',
                'services' => ['photo', 'drone', 'floor_plan'],
                'line_items' => [
                    ['label' => 'Condo photography', 'amount' => 190],
                    ['label' => 'Drone package', 'amount' => 130],
                    ['label' => 'Floor plan', 'amount' => 85],
                ],
                'total' => 405,
                'notes' => 'Contacted quote showing next-step follow-up.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0003',
                'lead_email' => 'lead.maya@dynamic-demo.test',
                'status' => 'booked',
                'listing_type' => 'estate',
                'services' => ['photo', 'video', 'drone'],
                'line_items' => [
                    ['label' => 'Estate photo package', 'amount' => 350],
                    ['label' => 'Estate cinematic video', 'amount' => 420],
                    ['label' => 'Drone showcase', 'amount' => 210],
                ],
                'total' => 980,
                'notes' => 'High-value estate package booked and converted into production.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0004',
                'lead_email' => 'lead.sophia@dynamic-demo.test',
                'status' => 'new',
                'listing_type' => 'loft',
                'services' => ['photo', 'video', 'virtual_staging'],
                'line_items' => [
                    ['label' => 'Loft photography', 'amount' => 220],
                    ['label' => 'Launch video', 'amount' => 280],
                    ['label' => 'Virtual staging', 'amount' => 180],
                ],
                'total' => 680,
                'notes' => 'Pending quote submission from AI-assisted loft discovery.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0005',
                'lead_email' => 'lead.ethan@dynamic-demo.test',
                'status' => 'lost',
                'listing_type' => 'townhouse',
                'services' => ['photo'],
                'line_items' => [
                    ['label' => 'Standard photography', 'amount' => 170],
                ],
                'total' => 170,
                'notes' => 'Declined/lost quote example for pipeline reporting.',
            ],
        ];

        foreach ($quoteSpecs as $index => $spec) {
            $lead = $leads->get($spec['lead_email']);
            if (!$lead) {
                continue;
            }

            $isPrimaryClientQuote = in_array($spec['quote_id'], ['Q-DYNAMIC-DEMO-0001', 'Q-DYNAMIC-DEMO-0004'], true);

            $quote = QuoteBuild::query()->updateOrCreate(
                ['quote_id' => $spec['quote_id']],
                [
                    'user_id' => $isPrimaryClientQuote ? $clientUser?->id : null,
                    'conversation_id' => $lead->conversation_id,
                    'lead_profile_id' => $lead->id,
                    'visitor_id' => 'quote-visitor-' . ($index + 1),
                    'status' => $spec['status'],
                    'listing_type' => $spec['listing_type'],
                    'services' => $spec['services'],
                    'options' => [
                        'contact_name' => $isPrimaryClientQuote ? ($clientUser?->name ?: 'Client') : $lead->name,
                        'contact_email' => $isPrimaryClientQuote ? 'client@dynamic.com' : $lead->email,
                        'contact_phone' => $isPrimaryClientQuote ? ($clientUser?->phone ?: $lead->phone) : $lead->phone,
                    ],
                    'line_items' => $spec['line_items'],
                    'estimated_total' => $spec['total'],
                    'currency' => 'USD',
                    'notes' => $spec['notes'],
                    'submitted_at' => now()->subDays(5 - $index),
                ]
            );

            QuoteEvent::query()->updateOrCreate(
                ['quote_build_id' => $quote->id, 'event_type' => 'sales_demo_status'],
                [
                    'payload' => ['status' => $spec['status'], 'seeded' => true],
                    'created_by' => $admin?->id,
                ]
            );
        }
    }
}
