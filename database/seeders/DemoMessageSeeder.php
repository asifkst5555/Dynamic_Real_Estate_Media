<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientMessage;
use App\Models\ClientProject;
use App\Models\EmailDraft;
use App\Models\EmailLog;
use App\Models\InboundEmail;
use App\Models\User;
use App\Models\UserMessage;
use Illuminate\Database\Seeder;

class DemoMessageSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@dynamic.com')->first();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->first();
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

        $projects = ClientProject::query()
            ->with('client')
            ->whereIn('title', [
                '45 Kingsley Wharf - Signature Launch',
                '12 Aurora Tower - Skyline Collection',
                '88 Bellevue Heights - Estate Premiere',
                '240 Crescent Harbor - Loft Reveal',
            ])
            ->get()
            ->values();

        foreach ($projects as $index => $project) {
            $clientRecord = $project->client;
            if (!$clientRecord) {
                continue;
            }
            $clientSenderId = $clientRecord->user_id ?: null;

            ClientMessage::query()->updateOrCreate(
                [
                    'client_id' => $clientRecord->id,
                    'client_project_id' => $project->id,
                    'sender_role' => 'admin',
                    'message' => 'Production is moving ahead. Please review the latest schedule and note any access changes.',
                ],
                [
                    'sender_user_id' => $admin?->id,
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

        $userMessages = [
            [$admin, $photographer, 'Please prioritize the condo package exterior set first thing tomorrow.'],
            [$photographer, $admin, 'Confirmed. I will upload raw selects and the ZIP package right after the shoot.'],
            [$admin, $editor, 'The estate project proof gallery should be ready before client review this evening.'],
            [$editor, $admin, 'Understood. I am exporting the proof gallery now and will upload the final ZIP once approved.'],
            [$photographer, $editor, 'Raw aerial and interior sets for Aurora Tower are uploaded and tagged for color grading.'],
            [$clientUser, $admin, 'Can you also include a social teaser option on the completed loft delivery?'],
        ];

        foreach ($userMessages as $index => [$sender, $recipient, $message]) {
            if (!$sender || !$recipient) {
                continue;
            }

            UserMessage::query()->updateOrCreate(
                ['sender_user_id' => $sender->id, 'recipient_user_id' => $recipient->id, 'message' => $message],
                ['sent_at' => now()->subHours(12 - $index)]
            );
        }

        $primaryClient = $clients->get('client@dynamic.com');
        $vipClient = $clients->get('vip.client@dynamic-demo.test');
        $repeatClient = $clients->get('repeat.client@dynamic-demo.test');
        $firstProject = $projects->firstWhere('title', '45 Kingsley Wharf - Signature Launch');
        $secondProject = $projects->firstWhere('title', '12 Aurora Tower - Skyline Collection');
        $thirdProject = $projects->firstWhere('title', '88 Bellevue Heights - Estate Premiere');

        if ($primaryClient && $firstProject) {
            EmailDraft::query()->updateOrCreate(
                ['recipient_email' => $primaryClient->email, 'subject' => 'Welcome to your Dynamic client portal'],
                [
                    'created_by' => $admin?->id,
                    'reply_to' => 'info@dynamicrem.com',
                    'cc' => null,
                    'bcc' => null,
                    'client_project_id' => $firstProject->id,
                    'message' => 'Welcome to the portal. Your launch schedule, billing, messaging, and delivery links are ready.',
                    'status' => 'draft',
                    'last_opened_at' => now()->subHours(3),
                ]
            );
        }

        if ($vipClient && $thirdProject) {
            EmailDraft::query()->updateOrCreate(
                ['recipient_email' => $vipClient->email, 'subject' => 'Proof gallery ready for review'],
                [
                    'created_by' => $editor?->id,
                    'reply_to' => 'info@dynamicrem.com',
                    'cc' => 'admin@dynamic.com',
                    'bcc' => null,
                    'client_project_id' => $thirdProject->id,
                    'message' => 'Your proof gallery is ready for review. Let us know if any framing or grading revisions are needed.',
                    'status' => 'draft',
                    'last_opened_at' => now()->subHour(),
                ]
            );
        }

        $emailLogs = [
            ['mode' => 'manual', 'recipient' => $primaryClient?->email, 'subject' => 'Invoice reminder for premium launch', 'status' => 'sent'],
            ['mode' => 'automation', 'recipient' => $vipClient?->email, 'subject' => 'Your proof gallery is ready', 'status' => 'sent'],
            ['mode' => 'manual', 'recipient' => $repeatClient?->email, 'subject' => 'Booking window updated', 'status' => 'delivered'],
        ];

        foreach ($emailLogs as $index => $item) {
            if (empty($item['recipient'])) {
                continue;
            }

            EmailLog::query()->updateOrCreate(
                ['recipient_email' => $item['recipient'], 'subject' => $item['subject']],
                [
                    'created_by' => $admin?->id,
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
            [$primaryClient, $firstProject, 'client@dynamic.com', 'Client', 'Re: Welcome to your Dynamic client portal'],
            [$vipClient, $thirdProject, 'vip.client@dynamic-demo.test', 'Sophie Laurent', 'Re: Proof gallery ready for review'],
            [$repeatClient, $secondProject, 'repeat.client@dynamic-demo.test', 'Daniel Mercer', 'Re: Booking window updated'],
        ];

        foreach ($inboundEmails as [$clientRecord, $project, $fromEmail, $fromName, $subject]) {
            if (!$clientRecord || !$project) {
                continue;
            }

            InboundEmail::query()->updateOrCreate(
                ['from_email' => $fromEmail, 'subject' => $subject],
                [
                    'provider' => 'demo_mailbox',
                    'from_name' => $fromName,
                    'to_email' => 'info@dynamicrem.com',
                    'body_text' => 'Thank you. The schedule and delivery timing look good on our end.',
                    'body_html' => '<p>Thank you. The schedule and delivery timing look good on our end.</p>',
                    'status' => 'received',
                    'client_id' => $clientRecord->id,
                    'client_project_id' => $project->id,
                    'raw_headers' => 'X-Demo-Mailbox: true',
                    'raw_payload' => ['seeded' => true],
                    'received_at' => now()->subHours(2),
                ]
            );
        }
    }
}
