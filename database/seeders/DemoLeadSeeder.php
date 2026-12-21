<?php

namespace Database\Seeders;

use App\Models\AiUsageLog;
use App\Models\Conversation;
use App\Models\FollowUp;
use App\Models\LeadEvent;
use App\Models\LeadProfile;
use App\Models\Message;
use App\Models\User;
use App\Models\WebsiteFormSubmission;
use Illuminate\Database\Seeder;

class DemoLeadSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();

        $leadSpecs = [
            [
                'visitor_id' => 'sales-demo-001',
                'channel' => 'website_widget',
                'conversation_status' => 'active',
                'lead' => [
                    'name' => 'Olivia Bennett',
                    'email' => 'lead.olivia@dynamic-demo.test',
                    'phone' => '+15145550001',
                    'service_type' => 'photo,video',
                    'property_type' => 'luxury_home',
                    'location' => '45 Kingsley Wharf',
                    'timeline' => 'this week',
                    'notes' => 'Luxury listing requesting premium visuals before launch weekend.',
                    'score' => 86,
                    'status' => 'qualified',
                    'qualified_at' => now()->subDays(3),
                ],
                'messages' => [
                    ['role' => 'user', 'content' => 'I need premium photo and video for a waterfront luxury listing.'],
                    ['role' => 'assistant', 'content' => 'We can cover that with a premium launch package and a quick turnaround schedule.'],
                ],
                'follow_up' => ['method' => 'call', 'status' => 'pending', 'due_at' => now()->addDay(), 'result_notes' => 'Review premium package add-ons and confirm booking.'],
                'ai' => ['tokens_in' => 540, 'tokens_out' => 410, 'estimated_cost' => 0.0312, 'duration_ms' => 1440],
            ],
            [
                'visitor_id' => 'sales-demo-002',
                'channel' => 'package_builder',
                'conversation_status' => 'active',
                'lead' => [
                    'name' => 'Daniel Hart',
                    'email' => 'lead.daniel@dynamic-demo.test',
                    'phone' => '+15145550002',
                    'service_type' => 'photo,drone,floor_plan',
                    'property_type' => 'condo',
                    'location' => '12 Aurora Tower',
                    'timeline' => 'next week',
                    'notes' => 'Package-builder lead comparing standard condo options.',
                    'score' => 71,
                    'status' => 'contacted',
                    'qualified_at' => now()->subDays(2),
                ],
                'messages' => [
                    ['role' => 'user', 'content' => 'Can I get condo photos, drone, and a floor plan next week?'],
                    ['role' => 'assistant', 'content' => 'Yes. I can prepare the package with pricing, turnaround, and availability.'],
                ],
                'follow_up' => ['method' => 'email', 'status' => 'completed', 'due_at' => now()->subHours(12), 'result_notes' => 'Quote shared from package builder.'],
                'ai' => ['tokens_in' => 420, 'tokens_out' => 300, 'estimated_cost' => 0.0224, 'duration_ms' => 1180],
            ],
            [
                'visitor_id' => 'sales-demo-003',
                'channel' => 'website_widget',
                'conversation_status' => 'closed',
                'lead' => [
                    'name' => 'Maya Clarke',
                    'email' => 'lead.maya@dynamic-demo.test',
                    'phone' => '+15145550003',
                    'service_type' => 'photo,video,drone',
                    'property_type' => 'estate',
                    'location' => '88 Bellevue Heights',
                    'timeline' => 'asap',
                    'notes' => 'Large estate opportunity already converted into active production with an expedited delivery window.',
                    'score' => 94,
                    'status' => 'won',
                    'qualified_at' => now()->subDays(5),
                ],
                'messages' => [
                    ['role' => 'user', 'content' => 'We need the full media package for an estate listing this week.'],
                    ['role' => 'assistant', 'content' => 'Perfect. I can structure the full production timeline and delivery milestones.'],
                ],
                'follow_up' => ['method' => 'call', 'status' => 'completed', 'due_at' => now()->subDay(), 'result_notes' => 'Lead converted into booked project.'],
                'ai' => ['tokens_in' => 680, 'tokens_out' => 520, 'estimated_cost' => 0.0398, 'duration_ms' => 1620],
            ],
            [
                'visitor_id' => 'sales-demo-004',
                'channel' => 'package_builder',
                'conversation_status' => 'closed',
                'lead' => [
                    'name' => 'Ethan Rowe',
                    'email' => 'lead.ethan@dynamic-demo.test',
                    'phone' => '+15145550004',
                    'service_type' => 'photo',
                    'property_type' => 'townhouse',
                    'location' => 'Brookstone Crescent',
                    'timeline' => 'two weeks',
                    'notes' => 'Lost lead example showing competitive pricing loss and follow-up history.',
                    'score' => 48,
                    'status' => 'lost',
                    'qualified_at' => now()->subDays(6),
                ],
                'messages' => [
                    ['role' => 'user', 'content' => 'I only need standard photos for a townhouse listing.'],
                    ['role' => 'assistant', 'content' => 'I can provide a simple standard package with optional upgrades if needed.'],
                ],
                'follow_up' => ['method' => 'sms', 'status' => 'completed', 'due_at' => now()->subDays(2), 'result_notes' => 'Lead lost to a lower-cost provider.'],
                'ai' => ['tokens_in' => 260, 'tokens_out' => 180, 'estimated_cost' => 0.0111, 'duration_ms' => 980],
            ],
            [
                'visitor_id' => 'sales-demo-005',
                'channel' => 'website_widget',
                'conversation_status' => 'active',
                'lead' => [
                    'name' => 'Sophia Nguyen',
                    'email' => 'lead.sophia@dynamic-demo.test',
                    'phone' => '+15145550005',
                    'service_type' => 'photo,video,virtual_staging',
                    'property_type' => 'loft',
                    'location' => 'Crescent Harbor',
                    'timeline' => 'this month',
                    'notes' => 'Fresh inbound lead showing early-stage qualification and AI chat capture.',
                    'score' => 63,
                    'status' => 'new',
                    'qualified_at' => now()->subDay(),
                ],
                'messages' => [
                    ['role' => 'user', 'content' => 'Can you handle loft photography, video, and virtual staging?'],
                    ['role' => 'assistant', 'content' => 'Yes. I can organize a complete launch package and share timing for each item.'],
                ],
                'follow_up' => ['method' => 'email', 'status' => 'pending', 'due_at' => now()->subHours(6), 'result_notes' => 'Overdue follow-up: send package overview and sample gallery.'],
                'ai' => ['tokens_in' => 390, 'tokens_out' => 265, 'estimated_cost' => 0.0195, 'duration_ms' => 1095],
            ],
        ];

        foreach ($leadSpecs as $index => $spec) {
            $conversation = Conversation::query()->updateOrCreate(
                ['visitor_id' => $spec['visitor_id']],
                [
                    'channel' => $spec['channel'],
                    'status' => $spec['conversation_status'],
                    'started_at' => now()->subDays(6 - $index),
                    'last_message_at' => now()->subDays(max(0, 5 - $index)),
                    'closed_at' => $spec['conversation_status'] === 'closed' ? now()->subHours(12 + $index) : null,
                    'metadata' => ['seeded' => true, 'profile' => 'sales_demo'],
                ]
            );

            $lead = LeadProfile::query()->updateOrCreate(
                ['conversation_id' => $conversation->id],
                $spec['lead']
            );

            foreach ($spec['messages'] as $messageIndex => $message) {
                Message::query()->updateOrCreate(
                    [
                        'conversation_id' => $conversation->id,
                        'role' => $message['role'],
                        'content' => $message['content'],
                    ],
                    [
                        'tokens_in' => 120 + ($messageIndex * 18),
                        'tokens_out' => 90 + ($messageIndex * 16),
                        'model' => 'demo-seeded-assistant',
                        'latency_ms' => 600 + ($messageIndex * 80),
                        'metadata' => ['seeded' => true],
                    ]
                );
            }

            AiUsageLog::query()->updateOrCreate(
                ['conversation_id' => $conversation->id, 'model' => 'gpt-5.4-mini-demo'],
                [
                    'provider' => 'openai',
                    'tokens_in' => $spec['ai']['tokens_in'],
                    'tokens_out' => $spec['ai']['tokens_out'],
                    'estimated_cost' => $spec['ai']['estimated_cost'],
                    'duration_ms' => $spec['ai']['duration_ms'],
                ]
            );

            LeadEvent::query()->updateOrCreate(
                ['lead_profile_id' => $lead->id, 'event_type' => 'sales_demo_seeded'],
                [
                    'payload' => ['status' => $lead->status, 'seeded' => true],
                    'created_by' => $admin?->id,
                ]
            );

            FollowUp::query()->updateOrCreate(
                ['lead_profile_id' => $lead->id, 'method' => $spec['follow_up']['method']],
                [
                    'owner_user_id' => $admin?->id,
                    'status' => $spec['follow_up']['status'],
                    'due_at' => $spec['follow_up']['due_at'],
                    'result_notes' => $spec['follow_up']['result_notes'],
                ]
            );
        }

        $submissions = [
            ['name' => 'Isabella Monroe', 'company' => 'Monroe Prestige Realty', 'phone' => '+15147770001', 'email' => 'alyssa.moore@demo-leads.test', 'service' => 'Signature Photography', 'region' => 'Metro Area', 'status' => 'new'],
            ['name' => 'Julian Cross', 'company' => 'Cross Harbor Estates', 'phone' => '+15147770002', 'email' => 'jason.reed@demo-leads.test', 'service' => 'Photo + Cinematic Video', 'region' => 'North District', 'status' => 'reviewed'],
            ['name' => 'Celeste Novak', 'company' => 'Novak Premier Estates', 'phone' => '+15147770003', 'email' => 'claire.novak@demo-leads.test', 'service' => 'Complete Listing Media Suite', 'region' => 'Bellevue Heights', 'status' => 'qualified'],
            ['name' => 'Marcus Vale', 'company' => 'Vale Urban Collection', 'phone' => '+15147770004', 'email' => 'mark.chen@demo-leads.test', 'service' => 'Drone + Twilight Showcase', 'region' => 'West End', 'status' => 'won'],
            ['name' => 'Nadia Patel', 'company' => 'Patel Estate Advisory', 'phone' => '+15147770005', 'email' => 'nina.patel@demo-leads.test', 'service' => 'Signature Photography', 'region' => 'South Shore', 'status' => 'lost'],
        ];

        foreach ($submissions as $index => $submission) {
            WebsiteFormSubmission::query()->updateOrCreate(
                ['email' => $submission['email']],
                [
                    'name' => $submission['name'],
                    'company' => $submission['company'],
                    'phone' => $submission['phone'],
                    'service' => $submission['service'],
                    'region' => $submission['region'],
                    'message' => 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.',
                    'status' => $submission['status'],
                    'source' => 'website',
                    'page_url' => '/contact',
                    'ip_address' => '127.0.0.1',
                    'submitted_at' => now()->subDays($index + 1),
                ]
            );
        }
    }
}
