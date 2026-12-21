<?php

namespace Database\Seeders;

use App\Models\BookingRequest;
use App\Models\Client;
use App\Models\ClientProject;
use App\Models\ClientServiceRequest;
use App\Models\LeadProfile;
use App\Models\RequestEditLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();

        $clients = Client::query()
            ->whereIn('email', [
                'client@dynamic.com',
                'vip.client@dynamic-demo.test',
                'repeat.client@dynamic-demo.test',
            ])
            ->get()
            ->keyBy('email');

        $projects = ClientProject::query()
            ->whereIn('title', [
                '45 Kingsley Wharf - Signature Launch',
                '12 Aurora Tower - Skyline Collection',
                '88 Bellevue Heights - Estate Premiere',
                '240 Crescent Harbor - Loft Reveal',
            ])
            ->get()
            ->keyBy('title');

        $leads = LeadProfile::query()
            ->whereIn('email', [
                'lead.olivia@dynamic-demo.test',
                'lead.daniel@dynamic-demo.test',
                'lead.maya@dynamic-demo.test',
                'lead.sophia@dynamic-demo.test',
            ])
            ->get()
            ->keyBy('email');

        $bookingSpecs = [
            [
                'client_email' => 'client@dynamic.com',
                'project_title' => '45 Kingsley Wharf - Signature Launch',
                'lead_email' => 'lead.olivia@dynamic-demo.test',
                'requester' => $clientUser,
                'requested_service' => 'Golden-hour exterior session',
                'preferred_date' => now()->addDay(),
                'preferred_time_window' => '4pm-7pm',
                'status' => 'new',
            ],
            [
                'client_email' => 'repeat.client@dynamic-demo.test',
                'project_title' => '12 Aurora Tower - Skyline Collection',
                'lead_email' => 'lead.daniel@dynamic-demo.test',
                'requester' => $admin,
                'requested_service' => 'Skyline condo capture session',
                'preferred_date' => now()->addDays(2),
                'preferred_time_window' => '10am-1pm',
                'status' => 'proposed',
            ],
            [
                'client_email' => 'vip.client@dynamic-demo.test',
                'project_title' => '88 Bellevue Heights - Estate Premiere',
                'lead_email' => 'lead.maya@dynamic-demo.test',
                'requester' => $admin,
                'requested_service' => 'Estate signature production day',
                'preferred_date' => now()->addDay(),
                'preferred_time_window' => '9am-4pm',
                'status' => 'confirmed',
            ],
            [
                'client_email' => 'client@dynamic.com',
                'project_title' => '240 Crescent Harbor - Loft Reveal',
                'lead_email' => 'lead.sophia@dynamic-demo.test',
                'requester' => $clientUser,
                'requested_service' => 'Loft styling refresh session',
                'preferred_date' => now()->addDays(3),
                'preferred_time_window' => '11am-2pm',
                'status' => 'rescheduled',
            ],
            [
                'client_email' => 'vip.client@dynamic-demo.test',
                'project_title' => '88 Bellevue Heights - Estate Premiere',
                'lead_email' => 'lead.maya@dynamic-demo.test',
                'requester' => $admin,
                'requested_service' => 'Final detail and signage capture',
                'preferred_date' => now()->subDay(),
                'preferred_time_window' => '8am-10am',
                'status' => 'closed',
            ],
        ];

        $firstBooking = null;
        foreach ($bookingSpecs as $spec) {
            $clientRecord = $clients->get($spec['client_email']);
            $project = $projects->get($spec['project_title']);
            if (!$clientRecord || !$project) {
                continue;
            }

            $lead = $leads->get($spec['lead_email']);
            $booking = BookingRequest::query()->updateOrCreate(
                ['client_id' => $clientRecord->id, 'requested_service' => $spec['requested_service']],
                [
                    'client_project_id' => $project->id,
                    'lead_profile_id' => $lead?->id,
                    'requester_user_id' => $spec['requester']?->id,
                    'preferred_date' => $spec['preferred_date'],
                    'preferred_time_window' => $spec['preferred_time_window'],
                    'alternate_slots' => [
                        ['date' => now()->addDays(4)->toDateString(), 'window' => '1pm-4pm'],
                        ['date' => now()->addDays(5)->toDateString(), 'window' => '9am-12pm'],
                    ],
                    'notes' => 'Scheduling request with preferred windows, alternate slots, and access notes for production.',
                    'status' => $spec['status'],
                ]
            );

            $firstBooking ??= $booking;
        }

        $serviceRequestSpecs = [
            [
                'client_email' => 'client@dynamic.com',
                'project_title' => '45 Kingsley Wharf - Signature Launch',
                'requester' => $clientUser,
                'requested_service' => 'Social Launch Teaser Edit',
                'subject' => 'Rush launch teaser request',
                'details' => 'Please prepare a short vertical launch teaser before the listing campaign goes live.',
                'preferred_date' => now()->addDays(2),
                'status' => 'new',
            ],
            [
                'client_email' => 'repeat.client@dynamic-demo.test',
                'project_title' => '12 Aurora Tower - Skyline Collection',
                'requester' => $admin,
                'requested_service' => 'Premium Floor Plan Revision',
                'subject' => 'Floor plan refinement request',
                'details' => 'Please refine the den and balcony labeling so the final floor plan reads cleanly.',
                'preferred_date' => now()->addDay(),
                'status' => 'accepted',
            ],
            [
                'client_email' => 'vip.client@dynamic-demo.test',
                'project_title' => '88 Bellevue Heights - Estate Premiere',
                'requester' => $admin,
                'requested_service' => 'Luxury Color Grade Revision',
                'subject' => 'Luxury finishing adjustment',
                'details' => 'Please bring warmer luxury tones into the sunset interior sequence for the final review cut.',
                'preferred_date' => now()->addDay(),
                'status' => 'in_progress',
            ],
            [
                'client_email' => 'client@dynamic.com',
                'project_title' => '240 Crescent Harbor - Loft Reveal',
                'requester' => $clientUser,
                'requested_service' => 'MLS + Social Export Suite',
                'subject' => 'MLS and social export bundle',
                'details' => 'Please prepare a polished square social set along with an MLS-ready delivery folder.',
                'preferred_date' => now()->subDay(),
                'status' => 'completed',
            ],
        ];

        foreach ($serviceRequestSpecs as $spec) {
            $clientRecord = $clients->get($spec['client_email']);
            $project = $projects->get($spec['project_title']);
            if (!$clientRecord || !$project) {
                continue;
            }

            $serviceRequest = ClientServiceRequest::query()->updateOrCreate(
                ['client_id' => $clientRecord->id, 'subject' => $spec['subject']],
                [
                    'client_project_id' => $project->id,
                    'requester_user_id' => $spec['requester']?->id,
                    'requested_service' => $spec['requested_service'],
                    'details' => $spec['details'],
                    'preferred_date' => $spec['preferred_date'],
                    'status' => $spec['status'],
                ]
            );

            RequestEditLog::query()->updateOrCreate(
                ['request_type' => 'service_request', 'request_id' => $serviceRequest->id, 'action' => 'status_synced'],
                [
                    'entity_type' => ClientServiceRequest::class,
                    'entity_id' => $serviceRequest->id,
                    'client_id' => $serviceRequest->client_id,
                    'actor_user_id' => $admin?->id,
                    'actor_role' => 'admin',
                    'summary' => 'Status history entry showing how service requests are reviewed and updated.',
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'DemoBookingSeeder',
                    'changes' => ['status' => ['to' => $serviceRequest->status]],
                ]
            );
        }

        if ($firstBooking instanceof BookingRequest) {
            RequestEditLog::query()->updateOrCreate(
                ['request_type' => 'booking_request', 'request_id' => $firstBooking->id, 'action' => 'seeded_overview'],
                [
                    'entity_type' => BookingRequest::class,
                    'entity_id' => $firstBooking->id,
                    'client_id' => $firstBooking->client_id,
                    'actor_user_id' => $admin?->id,
                    'actor_role' => 'admin',
                    'summary' => 'Activity entry showing how scheduling updates are captured for auditing.',
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'DemoBookingSeeder',
                    'changes' => ['seeded' => true],
                ]
            );
        }
    }
}
