<?php

namespace Database\Seeders;

use App\Models\PanelNotification;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();
        $photographer = User::query()->where('email', 'photographer@dynamic.com')->first();
        $editor = User::query()->where('email', 'editor@dynamic.com')->first();

        $notificationSpecs = [
            ['user' => $admin, 'type' => 'new_quote_submission', 'title' => 'New quote ready', 'body' => 'Q-DYNAMIC-DEMO-0001 is waiting for admin review.', 'action' => '/admin/quotes'],
            ['user' => $admin, 'type' => 'new_client_registration', 'title' => 'Pending client registration', 'body' => 'Ava Campbell is waiting for approval in client registrations.', 'action' => '/admin/clients?status=pending'],
            ['user' => $admin, 'type' => 'new_service_request', 'title' => 'Client request update', 'body' => 'A rush teaser edit request was submitted from the client portal.', 'action' => '/admin/service-requests'],
            ['user' => $clientUser, 'type' => 'quote_status_updated', 'title' => 'Quote reviewed', 'body' => 'Your premium quote Q-DYNAMIC-DEMO-0001 is ready for review.', 'action' => '/user/quotes'],
            ['user' => $clientUser, 'type' => 'delivery_ready', 'title' => 'Final delivery unlocked', 'body' => '240 Crescent Harbor - Loft Reveal final delivery ZIP is ready to download.', 'action' => '/user/deliveries'],
            ['user' => $photographer, 'type' => 'project_assigned', 'title' => 'Upcoming shoot assigned', 'body' => '12 Aurora Tower - Skyline Collection shoot is scheduled today.', 'action' => '/admin/projects'],
            ['user' => $photographer, 'type' => 'new_message', 'title' => 'Team note from Admin', 'body' => 'Please prioritize the condo package exterior set first thing tomorrow.', 'action' => '/admin/messages'],
            ['user' => $editor, 'type' => 'editing_assigned', 'title' => 'Editing queue updated', 'body' => '88 Bellevue Heights - Estate Premiere has a revision note waiting in Media Delivery.', 'action' => '/admin/media-delivery'],
            ['user' => $editor, 'type' => 'new_message', 'title' => 'Raw footage ready', 'body' => 'Raw aerial and interior sets for Aurora Tower are uploaded and tagged.', 'action' => '/admin/media-delivery'],
        ];

        foreach ($notificationSpecs as $spec) {
            if (!$spec['user']) {
                continue;
            }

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
    }
}
