<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientProject;
use App\Models\ClientProjectAssignment;
use App\Models\LeadProfile;
use App\Models\ProjectTask;
use App\Models\QuoteBuild;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $photographer = User::query()->where('email', 'photographer@dynamic.com')->first();
        $editor = User::query()->where('email', 'editor@dynamic.com')->first();

        $clients = Client::query()
            ->whereIn('email', [
                'client@dynamic.com',
                'vip.client@dynamic-demo.test',
                'repeat.client@dynamic-demo.test',
            ])
            ->get()
            ->keyBy('email');

        $leads = LeadProfile::query()
            ->whereIn('email', [
                'lead.olivia@dynamic-demo.test',
                'lead.daniel@dynamic-demo.test',
                'lead.maya@dynamic-demo.test',
                'lead.sophia@dynamic-demo.test',
            ])
            ->get()
            ->keyBy('email');

        $quotes = QuoteBuild::query()
            ->whereIn('quote_id', [
                'Q-DYNAMIC-DEMO-0001',
                'Q-DYNAMIC-DEMO-0002',
                'Q-DYNAMIC-DEMO-0003',
                'Q-DYNAMIC-DEMO-0004',
            ])
            ->get()
            ->keyBy('quote_id');

        $projectSpecs = [
            [
                'title' => '45 Kingsley Wharf - Signature Launch',
                'client_email' => 'client@dynamic.com',
                'lead_email' => 'lead.olivia@dynamic-demo.test',
                'quote_id' => 'Q-DYNAMIC-DEMO-0001',
                'service_type' => 'photo,video',
                'property_address' => '45 Kingsley Wharf, Metro Area',
                'status' => 'accepted',
                'scheduled_at' => now()->addDay(),
                'due_at' => now()->addDays(3),
                'notes' => 'Accepted project ready for shoot scheduling and field capture.',
                'tasks' => [
                    ['Confirm shoot checklist', 'Review access instructions and branding notes.', 'open', now()->addDay(), $photographer],
                ],
            ],
            [
                'title' => '12 Aurora Tower - Skyline Collection',
                'client_email' => 'repeat.client@dynamic-demo.test',
                'lead_email' => 'lead.daniel@dynamic-demo.test',
                'quote_id' => 'Q-DYNAMIC-DEMO-0002',
                'service_type' => 'photo,drone,floor_plan',
                'property_address' => '12 Aurora Tower, Metro Area',
                'status' => 'shooting',
                'scheduled_at' => now()->addHours(4),
                'due_at' => now()->addDays(2),
                'notes' => 'Active production project with shoot logistics, field capture, and next-step delivery planning.',
                'tasks' => [
                    ['Capture drone exterior set', 'Shoot hero angles and amenity flyover clips.', 'in_progress', now()->addDay(), $photographer],
                ],
            ],
            [
                'title' => '88 Bellevue Heights - Estate Premiere',
                'client_email' => 'vip.client@dynamic-demo.test',
                'lead_email' => 'lead.maya@dynamic-demo.test',
                'quote_id' => 'Q-DYNAMIC-DEMO-0003',
                'service_type' => 'photo,video,drone',
                'property_address' => '88 Bellevue Heights, Metro Area',
                'status' => 'editing',
                'scheduled_at' => now()->subDay(),
                'due_at' => now()->addDay(),
                'notes' => 'Editing-phase estate project with watermarked proof review and luxury grading.',
                'tasks' => [
                    ['Edit main showcase video', 'Assemble 60-second cinematic listing cut.', 'in_progress', now()->addDay(), $editor],
                    ['Prepare watermark proof gallery', 'Export proof images for client review.', 'blocked', now()->addDay(), $editor],
                ],
            ],
            [
                'title' => '240 Crescent Harbor - Loft Reveal',
                'client_email' => 'client@dynamic.com',
                'lead_email' => 'lead.sophia@dynamic-demo.test',
                'quote_id' => 'Q-DYNAMIC-DEMO-0004',
                'service_type' => 'photo,video,virtual_staging',
                'property_address' => '240 Crescent Harbor, North District',
                'status' => 'complete',
                'scheduled_at' => now()->subDays(4),
                'due_at' => now()->subDay(),
                'notes' => 'Completed launch project showing proof gallery, final ZIP delivery, and paid invoice.',
                'tasks' => [
                    ['Archive final delivery package', 'Store approved files for long-term access.', 'done', now()->subDay(), $editor],
                ],
            ],
        ];

        foreach ($projectSpecs as $spec) {
            $client = $clients->get($spec['client_email']);
            if (!$client) {
                continue;
            }

            $lead = $leads->get($spec['lead_email']);
            $quote = $quotes->get($spec['quote_id']);

            $project = ClientProject::query()->updateOrCreate(
                ['client_id' => $client->id, 'title' => $spec['title']],
                [
                    'lead_profile_id' => $lead?->id,
                    'quote_build_id' => $quote?->id,
                    'created_by' => $admin?->id,
                    'service_type' => $spec['service_type'],
                    'property_address' => $spec['property_address'],
                    'scheduled_at' => $spec['scheduled_at'],
                    'due_at' => $spec['due_at'],
                    'status' => $spec['status'],
                    'notes' => $spec['notes'],
                ]
            );

            foreach (array_filter([$photographer, $editor]) as $assignee) {
                ClientProjectAssignment::query()->updateOrCreate(
                    ['client_project_id' => $project->id, 'user_id' => $assignee->id],
                    ['assigned_by' => $admin?->id]
                );
            }

            foreach ($spec['tasks'] as [$title, $notes, $status, $dueDate, $assignee]) {
                ProjectTask::query()->updateOrCreate(
                    ['client_project_id' => $project->id, 'title' => $title],
                    [
                        'notes' => $notes,
                        'status' => $status,
                        'due_date' => $dueDate,
                        'assigned_to' => $assignee?->id,
                        'created_by' => $admin?->id,
                        'completed_by' => $status === 'done' ? $assignee?->id : null,
                        'completed_at' => $status === 'done' ? now()->subHours(10) : null,
                    ]
                );
            }
        }
    }
}
