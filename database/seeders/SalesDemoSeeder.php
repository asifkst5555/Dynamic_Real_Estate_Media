<?php

namespace Database\Seeders;

use App\Models\AiUsageLog;
use App\Models\BookingRequest;
use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientInvoicePayment;
use App\Models\ClientMessage;
use App\Models\ClientProject;
use App\Models\ClientProjectAssignment;
use App\Models\ClientProjectComment;
use App\Models\ClientProjectMedia;
use App\Models\ClientServiceRequest;
use App\Models\Conversation;
use App\Models\EmailDraft;
use App\Models\EmailLog;
use App\Models\FollowUp;
use App\Models\InboundEmail;
use App\Models\LeadEvent;
use App\Models\LeadProfile;
use App\Models\Message;
use App\Models\PanelNotification;
use App\Models\ProjectTask;
use App\Models\QuoteBuild;
use App\Models\QuoteEvent;
use App\Models\RequestEditLog;
use App\Models\User;
use App\Models\UserMessage;
use App\Models\WebsiteFormSubmission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SalesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = collect((array) config('demo.accounts', []))->keyBy(function (array $account): string {
            return strtolower((string) ($account['role'] ?? ''));
        });

        $admin = $this->upsertUser($accounts->get('admin', []), 'admin');
        $clientUser = $this->upsertUser($accounts->get('client', []), 'client');
        $photographer = $this->upsertUser($accounts->get('photographer', []), 'photographer');
        $editor = $this->upsertUser($accounts->get('editor', []), 'editor');

        $clients = [
            'primary' => $this->upsertClient($clientUser, $admin, [
                'name' => 'Client',
                'email' => 'client@dynamic.com',
                'phone' => '+15140000002',
                'company' => 'Carter Signature Properties',
                'address' => '125 Kingsley Crescent, Metro Area',
                'status' => 'active',
                'notes' => 'Primary portal account used to showcase the full client journey from login through booking, billing, and delivery.',
                'notify_portal' => true,
                'notify_invoice_email' => true,
            ]),
            'vip' => $this->upsertClient(null, $admin, [
                'name' => 'Sophie Laurent',
                'email' => 'vip.client@dynamic-demo.test',
                'phone' => '+15140000012',
                'company' => 'Laurent Private Collection Realty',
                'address' => '88 Bellevue Heights, Metro Area',
                'status' => 'active',
                'notes' => 'VIP brokerage account showing high-value projects, premium media delivery, and recurring work.',
                'notify_portal' => true,
                'notify_invoice_email' => true,
            ]),
            'repeat' => $this->upsertClient(null, $admin, [
                'name' => 'Daniel Mercer',
                'email' => 'repeat.client@dynamic-demo.test',
                'phone' => '+15140000013',
                'company' => 'Mercer Urban Advisory',
                'address' => '12 Aurora Tower, Metro Area',
                'status' => 'active',
                'notes' => 'Established brokerage account with repeat business, active projects, and a visible payment history.',
                'notify_portal' => false,
                'notify_invoice_email' => true,
            ]),
            'pending' => $this->upsertClient(null, $admin, [
                'name' => 'Ava Campbell',
                'email' => 'pending.client@dynamic-demo.test',
                'phone' => '+15140000014',
                'company' => 'Campbell Premier Advisory',
                'address' => '240 Crescent Harbor, North District',
                'status' => 'pending',
                'notes' => 'Pending registration sample so buyers can see how new client signups appear for admin review.',
                'notify_portal' => true,
                'notify_invoice_email' => false,
            ]),
            'blocked' => $this->upsertClient(null, $admin, [
                'name' => 'Noah Fischer',
                'email' => 'blocked.client@dynamic-demo.test',
                'phone' => '+15140000015',
                'company' => 'Fischer Residential Advisory',
                'address' => '15 Brookstone Crescent, West End',
                'status' => 'blocked',
                'notes' => 'Blocked client example for admin moderation and access-control demos.',
                'notify_portal' => false,
                'notify_invoice_email' => false,
            ]),
        ];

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
                'follow_up' => ['method' => 'email', 'status' => 'pending', 'due_at' => now()->addHours(18), 'result_notes' => 'Send package overview and sample gallery.'],
                'ai' => ['tokens_in' => 390, 'tokens_out' => 265, 'estimated_cost' => 0.0195, 'duration_ms' => 1095],
            ],
        ];

        $leads = [];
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
                    'created_by' => $admin->id,
                ]
            );

            FollowUp::query()->updateOrCreate(
                ['lead_profile_id' => $lead->id, 'method' => $spec['follow_up']['method']],
                [
                    'owner_user_id' => $admin->id,
                    'status' => $spec['follow_up']['status'],
                    'due_at' => $spec['follow_up']['due_at'],
                    'result_notes' => $spec['follow_up']['result_notes'],
                ]
            );

            $leads[] = $lead;
        }

        $quoteSpecs = [
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0001',
                'lead' => $leads[0],
                'status' => 'reviewed',
                'listing_type' => 'luxury_home',
                'services' => ['photo', 'video'],
                'line_items' => [
                    ['label' => 'Premium photography', 'amount' => 295],
                    ['label' => 'Cinematic video', 'amount' => 345],
                ],
                'total' => 640,
                'notes' => 'Premium downtown listing quotation.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0002',
                'lead' => $leads[1],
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
                'lead' => $leads[2],
                'status' => 'booked',
                'listing_type' => 'estate',
                'services' => ['photo', 'video', 'drone'],
                'line_items' => [
                    ['label' => 'Estate photo package', 'amount' => 350],
                    ['label' => 'Estate cinematic video', 'amount' => 420],
                    ['label' => 'Drone showcase', 'amount' => 210],
                ],
                'total' => 980,
                'notes' => 'High-value estate package booked.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0004',
                'lead' => $leads[4],
                'status' => 'booked',
                'listing_type' => 'loft',
                'services' => ['photo', 'video', 'virtual_staging'],
                'line_items' => [
                    ['label' => 'Loft photography', 'amount' => 220],
                    ['label' => 'Launch video', 'amount' => 280],
                    ['label' => 'Virtual staging', 'amount' => 180],
                ],
                'total' => 680,
                'notes' => 'Booked launch proposal showing fast conversion from an inbound AI-captured lead.',
            ],
            [
                'quote_id' => 'Q-DYNAMIC-DEMO-0005',
                'lead' => $leads[3],
                'status' => 'lost',
                'listing_type' => 'townhouse',
                'services' => ['photo'],
                'line_items' => [
                    ['label' => 'Standard photography', 'amount' => 170],
                ],
                'total' => 170,
                'notes' => 'Lost quote example for pipeline reporting.',
            ],
        ];

        $quotes = [];
        foreach ($quoteSpecs as $index => $spec) {
            $quote = QuoteBuild::query()->updateOrCreate(
                ['quote_id' => $spec['quote_id']],
                [
                    'user_id' => $clientUser->id,
                    'conversation_id' => $spec['lead']->conversation_id,
                    'lead_profile_id' => $spec['lead']->id,
                    'visitor_id' => 'quote-visitor-' . ($index + 1),
                    'status' => $spec['status'],
                    'listing_type' => $spec['listing_type'],
                    'services' => $spec['services'],
                    'options' => [
                        'contact_name' => $spec['lead']->name,
                        'contact_email' => $spec['lead']->email,
                        'contact_phone' => $spec['lead']->phone,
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
                    'created_by' => $admin->id,
                ]
            );

            $quotes[] = $quote;
        }

        $projectSpecs = [
            [
                'title' => '45 Kingsley Wharf - Signature Launch',
                'client_key' => 'primary',
                'lead' => $leads[0],
                'quote' => $quotes[0],
                'service_type' => 'photo,video',
                'property_address' => '45 Kingsley Wharf, Metro Area',
                'status' => 'accepted',
                'scheduled_at' => now()->addDay(),
                'due_at' => now()->addDays(3),
                'notes' => 'Accepted project ready for scheduling approval and onboarding.',
            ],
            [
                'title' => '12 Aurora Tower - Skyline Collection',
                'client_key' => 'repeat',
                'lead' => $leads[1],
                'quote' => $quotes[1],
                'service_type' => 'photo,drone,floor_plan',
                'property_address' => '12 Aurora Tower, Metro Area',
                'status' => 'shooting',
                'scheduled_at' => now(),
                'due_at' => now()->addDays(2),
                'notes' => 'Active production project with shoot logistics, field capture, and next-step delivery planning.',
            ],
            [
                'title' => '88 Bellevue Heights - Estate Premiere',
                'client_key' => 'vip',
                'lead' => $leads[2],
                'quote' => $quotes[2],
                'service_type' => 'photo,video,drone',
                'property_address' => '88 Bellevue Heights, Metro Area',
                'status' => 'editing',
                'scheduled_at' => now()->subDay(),
                'due_at' => now()->addDay(),
                'notes' => 'Editing-phase estate project with premium delivery steps.',
            ],
            [
                'title' => '240 Crescent Harbor - Loft Reveal',
                'client_key' => 'primary',
                'lead' => $leads[4],
                'quote' => $quotes[3],
                'service_type' => 'photo,video,virtual_staging',
                'property_address' => '240 Crescent Harbor, North District',
                'status' => 'complete',
                'scheduled_at' => now()->subDays(4),
                'due_at' => now()->subDay(),
                'notes' => 'Completed launch project showing delivery, approvals, and invoice closure.',
            ],
        ];

        $projects = [];
        foreach ($projectSpecs as $spec) {
            $client = $clients[$spec['client_key']];

            $project = ClientProject::query()->updateOrCreate(
                ['client_id' => $client->id, 'title' => $spec['title']],
                [
                    'lead_profile_id' => $spec['lead']->id,
                    'quote_build_id' => $spec['quote']->id,
                    'created_by' => $admin->id,
                    'service_type' => $spec['service_type'],
                    'property_address' => $spec['property_address'],
                    'scheduled_at' => $spec['scheduled_at'],
                    'due_at' => $spec['due_at'],
                    'status' => $spec['status'],
                    'notes' => $spec['notes'],
                ]
            );

            ClientProjectAssignment::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'user_id' => $photographer->id],
                ['assigned_by' => $admin->id]
            );

            ClientProjectAssignment::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'user_id' => $editor->id],
                ['assigned_by' => $admin->id]
            );

            $projects[] = $project;
        }

        $invoiceSpecs = [
            ['project' => $projects[0], 'number' => 'INV-DYNAMIC-DEMO-0001', 'amount' => 640.00, 'status' => 'sent', 'amount_paid' => 0.00, 'due_date' => now()->addDays(5)],
            ['project' => $projects[1], 'number' => 'INV-DYNAMIC-DEMO-0002', 'amount' => 405.00, 'status' => 'partial', 'amount_paid' => 202.50, 'due_date' => now()->addDays(3)],
            ['project' => $projects[2], 'number' => 'INV-DYNAMIC-DEMO-0003', 'amount' => 980.00, 'status' => 'paid', 'amount_paid' => 980.00, 'due_date' => now()->subDay()],
            ['project' => $projects[3], 'number' => 'INV-DYNAMIC-DEMO-0004', 'amount' => 680.00, 'status' => 'paid', 'amount_paid' => 680.00, 'due_date' => now()->subDays(2)],
            ['project' => $projects[2], 'number' => 'INV-DYNAMIC-DEMO-0005', 'amount' => 320.00, 'status' => 'draft', 'amount_paid' => 0.00, 'due_date' => now()->addDays(7)],
            ['project' => $projects[1], 'number' => 'INV-DYNAMIC-DEMO-0006', 'amount' => 240.00, 'status' => 'overdue', 'amount_paid' => 0.00, 'due_date' => now()->subDays(4)],
        ];

        $invoices = [];
        foreach ($invoiceSpecs as $index => $spec) {
            $invoice = ClientInvoice::query()->updateOrCreate(
                ['invoice_number' => $spec['number']],
                [
                    'client_id' => $spec['project']->client_id,
                    'client_project_id' => $spec['project']->id,
                    'created_by' => $admin->id,
                    'amount' => $spec['amount'],
                    'amount_paid' => $spec['amount_paid'],
                    'balance_due' => round($spec['amount'] - $spec['amount_paid'], 2),
                    'currency' => 'USD',
                    'status' => $spec['status'],
                    'issued_at' => now()->subDays(8 - $index),
                    'due_date' => $spec['due_date'],
                    'paid_at' => $spec['status'] === 'paid' ? now()->subHours(4 + $index) : null,
                    'notes' => 'Client billing record covering reminder, payment, and balance-tracking scenarios.',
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
                        'created_by' => $admin->id,
                        'amount' => $spec['amount_paid'],
                        'currency' => 'USD',
                        'provider' => 'stripe',
                        'method' => 'card',
                        'meta' => ['seeded' => true],
                        'paid_at' => now()->subHours(3 + $index),
                    ]
                );
            }

            $invoices[] = $invoice;
        }

        $taskSpecs = [
            [$projects[0], 'Confirm shoot checklist', 'Review access instructions and branding notes.', 'open', now()->addDay(), $photographer],
            [$projects[1], 'Capture drone exterior set', 'Shoot hero angles and amenity flyover clips.', 'in_progress', now()->addDay(), $photographer],
            [$projects[2], 'Edit main showcase video', 'Assemble 60-second cinematic listing cut.', 'in_progress', now()->addDay(), $editor],
            [$projects[2], 'Prepare watermark proof gallery', 'Export proof images for client review.', 'blocked', now()->addDay(), $editor],
            [$projects[3], 'Archive final delivery package', 'Store approved files for long-term access.', 'done', now()->subDay(), $editor],
        ];

        foreach ($taskSpecs as [$project, $title, $notes, $status, $dueDate, $assignee]) {
            ProjectTask::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'title' => $title],
                [
                    'notes' => $notes,
                    'status' => $status,
                    'due_date' => $dueDate,
                    'assigned_to' => $assignee->id,
                    'created_by' => $admin->id,
                    'completed_by' => $status === 'done' ? $assignee->id : null,
                    'completed_at' => $status === 'done' ? now()->subHours(10) : null,
                ]
            );
        }

        $commentSpecs = [
            [$projects[0], $admin, 'admin', 'Welcome aboard. We have reviewed the listing goals and prepared the launch schedule.'],
            [$projects[0], $clientUser, 'client', 'Please make sure the twilight images are prioritized for the first delivery set.'],
            [$projects[1], $photographer, 'photographer', 'Drone weather window looks good. I will upload previews after the shoot.'],
            [$projects[2], $editor, 'editor', 'Editing has started. Expect the first proof gallery later today.'],
            [$projects[3], $admin, 'admin', 'Delivery is complete and the invoice is fully paid.'],
        ];

        foreach ($commentSpecs as [$project, $user, $role, $body]) {
            ClientProjectComment::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'user_id' => $user->id, 'body' => $body],
                ['sender_role' => $role, 'edited_at' => null]
            );
        }

        foreach ($projects as $index => $project) {
            $previewPath = 'demo-media/' . Str::slug($project->title) . '/proof-gallery.svg';
            $finalPath = 'demo-media/' . Str::slug($project->title) . '/final-delivery.svg';

            ClientProjectMedia::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'path' => $previewPath],
                [
                    'uploaded_by' => $photographer->id,
                    'type' => 'image',
                    'delivery_stage' => 'proof',
                    'disk' => 'public',
                    'watermark_disk' => 'public',
                    'watermark_path' => $previewPath,
                    'watermark_signature' => 'demo-proof-' . ($index + 1),
                    'original_name' => 'proof-gallery-' . ($index + 1) . '.svg',
                    'mime_type' => 'image/svg+xml',
                    'size_bytes' => $this->putDemoSvg($previewPath, 'Proof Gallery', $project->title),
                ]
            );

            ClientProjectMedia::query()->updateOrCreate(
                ['client_project_id' => $project->id, 'path' => $finalPath],
                [
                    'uploaded_by' => $editor->id,
                    'type' => 'final_zip',
                    'delivery_stage' => 'final_zip',
                    'disk' => 'public',
                    'watermark_disk' => null,
                    'watermark_path' => null,
                    'watermark_signature' => null,
                    'original_name' => 'final-delivery-' . ($index + 1) . '.svg',
                    'mime_type' => 'image/svg+xml',
                    'size_bytes' => $this->putDemoSvg($finalPath, 'Final Delivery', $project->title),
                ]
            );
        }

        foreach ($projects as $index => $project) {
            $clientRecord = $project->client;
            $clientSenderId = $clientRecord->user_id ?: null;

            ClientMessage::query()->updateOrCreate(
                [
                    'client_id' => $clientRecord->id,
                    'client_project_id' => $project->id,
                    'sender_role' => 'admin',
                    'message' => 'Production is moving ahead. Please review the latest schedule and note any access changes.',
                ],
                [
                    'sender_user_id' => $admin->id,
                    'sent_at' => now()->subHours(10 - $index),
                ]
            );

            ClientMessage::query()->updateOrCreate(
                [
                    'client_id' => $clientRecord->id,
                    'client_project_id' => $project->id,
                    'sender_role' => 'client',
                    'message' => 'Thanks. Please keep me posted on delivery timing and any revision windows.',
                ],
                [
                    'sender_user_id' => $clientSenderId,
                    'sent_at' => now()->subHours(7 - $index),
                ]
            );
        }

        $bookingSpecs = [
            [$clients['primary'], $projects[0], $leads[0], $clientUser, 'Golden-hour exterior session', now()->addDay(), '4pm-7pm', 'new'],
            [$clients['repeat'], $projects[1], $leads[1], $admin, 'Skyline condo capture session', now()->addDays(2), '10am-1pm', 'proposed'],
            [$clients['vip'], $projects[2], $leads[2], $admin, 'Estate signature production day', now()->addDay(), '9am-4pm', 'confirmed'],
            [$clients['primary'], $projects[3], $leads[4], $clientUser, 'Loft styling refresh session', now()->addDays(3), '11am-2pm', 'rescheduled'],
            [$clients['vip'], $projects[2], $leads[2], $admin, 'Final detail and signage capture', now()->subDay(), '8am-10am', 'closed'],
        ];

        foreach ($bookingSpecs as [$clientRecord, $project, $lead, $requester, $service, $date, $window, $status]) {
            BookingRequest::query()->updateOrCreate(
                ['client_id' => $clientRecord->id, 'requested_service' => $service],
                [
                    'client_project_id' => $project->id,
                    'lead_profile_id' => $lead->id,
                    'requester_user_id' => $requester->id,
                    'preferred_date' => $date,
                    'preferred_time_window' => $window,
                    'alternate_slots' => [
                        ['date' => now()->addDays(4)->toDateString(), 'window' => '1pm-4pm'],
                        ['date' => now()->addDays(5)->toDateString(), 'window' => '9am-12pm'],
                    ],
                    'notes' => 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.',
                    'status' => $status,
                ]
            );
        }

        $serviceRequestSpecs = [
            [$clients['primary'], $projects[0], $clientUser, 'Social Launch Teaser Edit', 'Rush launch teaser request', 'Please prepare a short vertical launch teaser before the listing campaign goes live.', now()->addDays(2), 'new'],
            [$clients['repeat'], $projects[1], $admin, 'Premium Floor Plan Revision', 'Floor plan refinement request', 'Please refine the den and balcony labeling so the final floor plan reads more cleanly.', now()->addDay(), 'accepted'],
            [$clients['vip'], $projects[2], $admin, 'Luxury Color Grade Revision', 'Luxury finishing adjustment', 'Please bring warmer luxury tones into the sunset interior sequence for the final review cut.', now()->addDay(), 'in_progress'],
            [$clients['primary'], $projects[3], $clientUser, 'MLS + Social Export Suite', 'MLS and social export bundle', 'Please prepare a polished square social set along with an MLS-ready delivery folder.', now()->subDay(), 'completed'],
        ];

        $serviceRequests = [];
        foreach ($serviceRequestSpecs as [$clientRecord, $project, $requester, $service, $subject, $details, $date, $status]) {
            $serviceRequest = ClientServiceRequest::query()->updateOrCreate(
                ['client_id' => $clientRecord->id, 'subject' => $subject],
                [
                    'client_project_id' => $project->id,
                    'requester_user_id' => $requester->id,
                    'requested_service' => $service,
                    'details' => $details,
                    'preferred_date' => $date,
                    'status' => $status,
                ]
            );

            $serviceRequests[] = $serviceRequest;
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

        EmailDraft::query()->updateOrCreate(
            ['recipient_email' => $clients['primary']->email, 'subject' => 'Welcome to your Dynamic client portal'],
            [
                'created_by' => $admin->id,
                'reply_to' => 'info@dynamicrem.com',
                'cc' => null,
                'bcc' => null,
                'client_project_id' => $projects[0]->id,
                'message' => 'Welcome to the portal. Your launch schedule, billing, messaging, and delivery links will be available here as your project progresses.',
                'status' => 'draft',
                'last_opened_at' => now()->subHours(3),
            ]
        );

        EmailDraft::query()->updateOrCreate(
            ['recipient_email' => $clients['vip']->email, 'subject' => 'Proof gallery ready for review'],
            [
                'created_by' => $editor->id,
                'reply_to' => 'info@dynamicrem.com',
                'cc' => 'admin@dynamic.com',
                'bcc' => null,
                'client_project_id' => $projects[2]->id,
                'message' => 'This draft shows how team members can prepare a client-facing proof delivery message before sending.',
                'status' => 'draft',
                'last_opened_at' => now()->subHour(),
            ]
        );

        $emailLogs = [
            ['mode' => 'manual', 'recipient' => $clients['primary']->email, 'subject' => 'Invoice reminder for premium launch', 'status' => 'sent'],
            ['mode' => 'automation', 'recipient' => $clients['vip']->email, 'subject' => 'Your proof gallery is ready', 'status' => 'sent'],
            ['mode' => 'manual', 'recipient' => $clients['repeat']->email, 'subject' => 'Booking window updated', 'status' => 'delivered'],
        ];

        foreach ($emailLogs as $index => $item) {
            EmailLog::query()->updateOrCreate(
                ['recipient_email' => $item['recipient'], 'subject' => $item['subject']],
                [
                    'created_by' => $admin->id,
                    'mode' => $item['mode'],
                    'template_key' => 'sales-demo-template',
                    'reply_to' => 'info@dynamicrem.com',
                    'cc' => null,
                    'bcc' => null,
                    'body_preview' => 'Demo email record for the CRM inbox, sent history, and analytics sections.',
                    'status' => $item['status'],
                    'error_message' => null,
                    'sent_at' => now()->subHours(8 - $index),
                    'provider_message_id' => 'demo-email-' . ($index + 1),
                    'provider_status' => $item['status'],
                    'provider_last_event_at' => now()->subHours(7 - $index),
                ]
            );
        }

        $inboundEmails = [
            [$clients['primary'], $projects[0], 'client@dynamic.com', 'Client', 'Re: Welcome to your Dynamic client portal'],
            [$clients['vip'], $projects[2], 'vip.client@dynamic-demo.test', 'Sophie Laurent', 'Re: Proof gallery ready for review'],
            [$clients['repeat'], $projects[1], 'repeat.client@dynamic-demo.test', 'Daniel Mercer', 'Re: Booking window updated'],
        ];

        foreach ($inboundEmails as [$clientRecord, $project, $fromEmail, $fromName, $subject]) {
            InboundEmail::query()->updateOrCreate(
                ['from_email' => $fromEmail, 'subject' => $subject],
                [
                    'provider' => 'demo_mailbox',
                    'from_name' => $fromName,
                    'to_email' => 'info@dynamicrem.com',
                    'body_text' => 'Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.',
                    'body_html' => '<p>Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.</p>',
                    'status' => 'received',
                    'client_id' => $clientRecord->id,
                    'client_project_id' => $project->id,
                    'raw_headers' => 'X-Demo-Mailbox: true',
                    'raw_payload' => ['seeded' => true],
                    'received_at' => now()->subHours(2),
                ]
            );
        }

        $userMessages = [
            [$admin, $photographer, 'Please prioritize the condo package exterior set first thing tomorrow.'],
            [$photographer, $admin, 'Confirmed. I will upload first selects by noon.'],
            [$admin, $editor, 'The estate project proof gallery should be ready before client review this evening.'],
            [$editor, $admin, 'Understood. I am exporting the gallery now and will prepare the delivery note.'],
            [$clientUser, $admin, 'Can you also include a social teaser option on the completed loft delivery?'],
        ];

        foreach ($userMessages as $index => [$sender, $recipient, $message]) {
            UserMessage::query()->updateOrCreate(
                ['sender_user_id' => $sender->id, 'recipient_user_id' => $recipient->id, 'message' => $message],
                ['sent_at' => now()->subHours(12 - $index)]
            );
        }

        foreach ($serviceRequests as $index => $request) {
            RequestEditLog::query()->updateOrCreate(
                ['request_type' => 'service_request', 'request_id' => $request->id, 'action' => 'status_synced'],
                [
                    'entity_type' => ClientServiceRequest::class,
                    'entity_id' => $request->id,
                    'client_id' => $request->client_id,
                    'actor_user_id' => $admin->id,
                    'actor_role' => 'admin',
                    'summary' => 'Status history entry showing how service requests are reviewed and updated over time.',
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'SalesDemoSeeder',
                    'changes' => ['status' => ['to' => $request->status]],
                ]
            );
        }

        RequestEditLog::query()->updateOrCreate(
            ['request_type' => 'booking_request', 'request_id' => 1, 'action' => 'seeded_overview'],
            [
                'entity_type' => BookingRequest::class,
                'entity_id' => 1,
                'client_id' => $clients['primary']->id,
                'actor_user_id' => $admin->id,
                'actor_role' => 'admin',
                'summary' => 'Activity entry showing how scheduling changes are captured for auditing and team visibility.',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'SalesDemoSeeder',
                'changes' => ['seeded' => true],
            ]
        );

        $notificationSpecs = [
            ['user' => $admin, 'type' => 'new_quote_submission', 'title' => 'New quote ready', 'body' => 'Q-DYNAMIC-DEMO-0001 is waiting for admin review.', 'action' => '/admin/reports'],
            ['user' => $admin, 'type' => 'new_client_registration', 'title' => 'Pending client registration', 'body' => 'Ava Campbell is waiting for approval in client registrations.', 'action' => '/admin/clients?status=pending'],
            ['user' => $admin, 'type' => 'new_service_request', 'title' => 'Client request update', 'body' => 'A rush teaser edit request was submitted from the client portal.', 'action' => '/admin/service-requests'],
            ['user' => $clientUser, 'type' => 'quote_status_updated', 'title' => 'Quote reviewed', 'body' => 'Your premium quote is ready for approval.', 'action' => '/user/dashboard'],
            ['user' => $photographer, 'type' => 'new_message', 'title' => 'Project assigned', 'body' => 'A new property shoot has been assigned to you.', 'action' => '/admin/projects'],
            ['user' => $editor, 'type' => 'new_message', 'title' => 'Editing task assigned', 'body' => 'An estate delivery project is ready for editing.', 'action' => '/admin/projects'],
        ];

        foreach ($notificationSpecs as $spec) {
            PanelNotification::query()->updateOrCreate(
                ['user_id' => $spec['user']->id, 'type' => $spec['type'], 'title' => $spec['title']],
                [
                    'body' => $spec['body'],
                    'action_url' => $spec['action'],
                    'data' => ['seeded' => true, 'profile' => 'sales_demo'],
                    'read_at' => null,
                ]
            );
        }

        if (app()->runningInConsole()) {
            $this->command?->info('Sales demo data seeded successfully.');
            $this->command?->line('Admin: admin@dynamic.com / admin@1234');
            $this->command?->line('Client: client@dynamic.com / client@1234');
            $this->command?->line('Photographer: photographer@dynamic.com / photographer@1234');
            $this->command?->line('Editor: editor@dynamic.com / editor@1234');
            $this->command?->line('Seeded modules: clients, registrations, leads, quotes, projects, invoices, media, bookings, requests, emails, chats, logs, notifications.');
        }
    }

    private function upsertUser(array $account, string $fallbackRole): User
    {
        $email = strtolower((string) ($account['email'] ?? ($fallbackRole . '@dynamic.com')));

        return tap(
            User::query()->firstOrNew(['email' => $email]),
            function (User $user) use ($account, $email, $fallbackRole): void {
                $user->name = (string) ($account['name'] ?? ucfirst($fallbackRole));
                $user->email = $email;
                $user->phone = $account['phone'] ?? null;
                $user->role = (string) ($account['role'] ?? $fallbackRole);
                $user->password = (string) ($account['password'] ?? 'demo@1234');
                $user->save();
            }
        );
    }

    private function upsertClient(?User $user, User $admin, array $attributes): Client
    {
        return Client::query()->updateOrCreate(
            ['email' => strtolower((string) $attributes['email'])],
            [
                'user_id' => $user?->id,
                'created_by' => $admin->id,
                'name' => $attributes['name'],
                'email' => strtolower((string) $attributes['email']),
                'phone' => $attributes['phone'] ?? null,
                'company' => $attributes['company'] ?? null,
                'address' => $attributes['address'] ?? null,
                'status' => $attributes['status'] ?? 'active',
                'notes' => $attributes['notes'] ?? null,
                'notify_portal' => (bool) ($attributes['notify_portal'] ?? false),
                'notify_invoice_email' => (bool) ($attributes['notify_invoice_email'] ?? true),
            ]
        );
    }

    private function putDemoSvg(string $path, string $label, string $subtitle): int
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1600" height="900" viewBox="0 0 1600 900"><rect width="1600" height="900" fill="#0f1729"/><rect x="60" y="60" width="1480" height="780" rx="34" fill="#162033" stroke="#c21f2d" stroke-width="4"/><text x="100" y="220" fill="#ffffff" font-size="76" font-family="Arial, Helvetica, sans-serif" font-weight="700">' . e($label) . '</text><text x="100" y="310" fill="#d6dfef" font-size="42" font-family="Arial, Helvetica, sans-serif">' . e($subtitle) . '</text><text x="100" y="760" fill="#9fb0cc" font-size="28" font-family="Arial, Helvetica, sans-serif">Dynamic Real Estate Media Demo Asset</text></svg>';

        Storage::disk('public')->put($path, $svg);

        return strlen($svg);
    }
}




