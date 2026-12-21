<?php

namespace App\Console\Commands;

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
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DemoReset extends Command
{
    protected $signature = 'demo:reset {--force : Allow resetting demo records even if APP_DEMO_MODE is false}';
    protected $description = 'Safely reset only curated demo records and rebuild demo relationships without affecting real customer data or production configuration.';

    /**
     * @var array<int, string>
     */
    private const DEMO_CLIENT_EMAILS = [
        'client@dynamic.com',
        'vip.client@dynamic-demo.test',
        'repeat.client@dynamic-demo.test',
        'pending.client@dynamic-demo.test',
        'blocked.client@dynamic-demo.test',
    ];

    /**
     * @var array<int, string>
     */
    private const DEMO_PROJECT_TITLES = [
        '45 Kingsley Wharf - Signature Launch',
        '12 Aurora Tower - Skyline Collection',
        '88 Bellevue Heights - Estate Premiere',
        '240 Crescent Harbor - Loft Reveal',
    ];

    public function handle(): int
    {
        if (!config('demo.enabled') && !$this->option('force')) {
            $this->error('Demo mode is disabled. Enable APP_DEMO_MODE=true or pass --force to run demo:reset.');
            return self::FAILURE;
        }

        $demoUserEmails = array_values(array_unique(array_filter(array_map(
            static fn ($email): string => strtolower(trim((string) $email)),
            array_merge(
                User::protectedDemoEmails(),
                ['admin@dynamic.com', 'client@dynamic.com', 'photographer@dynamic.com', 'editor@dynamic.com']
            )
        ))));

        DB::transaction(function () use ($demoUserEmails): void {
            $demoUserIds = User::query()
                ->whereIn('email', $demoUserEmails)
                ->pluck('id')
                ->all();

            $demoClientIds = Client::query()
                ->whereIn('email', self::DEMO_CLIENT_EMAILS)
                ->when($demoUserIds !== [], function ($query) use ($demoUserIds): void {
                    $query->orWhereIn('user_id', $demoUserIds);
                })
                ->pluck('id')
                ->all();

            $demoProjectIds = ClientProject::query()
                ->whereIn('title', self::DEMO_PROJECT_TITLES)
                ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                    $query->orWhereIn('client_id', $demoClientIds);
                })
                ->pluck('id')
                ->all();

            $demoConversationIds = Conversation::query()
                ->where('visitor_id', 'like', 'sales-demo-%')
                ->pluck('id')
                ->all();

            $demoLeadIds = LeadProfile::query()
                ->where('email', 'like', '%@dynamic-demo.test')
                ->when($demoConversationIds !== [], function ($query) use ($demoConversationIds): void {
                    $query->orWhereIn('conversation_id', $demoConversationIds);
                })
                ->pluck('id')
                ->all();

            $demoQuoteIds = QuoteBuild::query()
                ->where('quote_id', 'like', 'Q-DYNAMIC-DEMO-%')
                ->when($demoLeadIds !== [], function ($query) use ($demoLeadIds): void {
                    $query->orWhereIn('lead_profile_id', $demoLeadIds);
                })
                ->pluck('id')
                ->all();

            $demoInvoiceIds = ClientInvoice::query()
                ->where('invoice_number', 'like', 'INV-DYNAMIC-DEMO-%')
                ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                    $query->orWhereIn('client_id', $demoClientIds);
                })
                ->when($demoProjectIds !== [], function ($query) use ($demoProjectIds): void {
                    $query->orWhereIn('client_project_id', $demoProjectIds);
                })
                ->pluck('id')
                ->all();

            $demoBookingIds = BookingRequest::query()
                ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                    $query->whereIn('client_id', $demoClientIds);
                })
                ->when($demoProjectIds !== [], function ($query) use ($demoProjectIds): void {
                    $query->orWhereIn('client_project_id', $demoProjectIds);
                })
                ->pluck('id')
                ->all();

            $demoServiceRequestIds = ClientServiceRequest::query()
                ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                    $query->whereIn('client_id', $demoClientIds);
                })
                ->when($demoProjectIds !== [], function ($query) use ($demoProjectIds): void {
                    $query->orWhereIn('client_project_id', $demoProjectIds);
                })
                ->pluck('id')
                ->all();

            if ($demoUserIds !== []) {
                PanelNotification::query()->whereIn('user_id', $demoUserIds)->delete();
                UserMessage::query()
                    ->whereIn('sender_user_id', $demoUserIds)
                    ->orWhereIn('recipient_user_id', $demoUserIds)
                    ->delete();
            }

            if ($demoClientIds !== [] || $demoBookingIds !== [] || $demoServiceRequestIds !== []) {
                RequestEditLog::query()
                    ->where(function ($query) use ($demoClientIds, $demoBookingIds, $demoServiceRequestIds): void {
                        if ($demoClientIds !== []) {
                            $query->orWhereIn('client_id', $demoClientIds);
                        }
                        if ($demoBookingIds !== []) {
                            $query->orWhere(function ($inner) use ($demoBookingIds): void {
                                $inner->where('request_type', 'booking_request')
                                    ->whereIn('request_id', $demoBookingIds);
                            });
                        }
                        if ($demoServiceRequestIds !== []) {
                            $query->orWhere(function ($inner) use ($demoServiceRequestIds): void {
                                $inner->where('request_type', 'service_request')
                                    ->whereIn('request_id', $demoServiceRequestIds);
                            });
                        }
                    })
                    ->delete();
            }

            InboundEmail::query()
                ->where('provider', 'demo_mailbox')
                ->orWhereIn('from_email', self::DEMO_CLIENT_EMAILS)
                ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                    $query->orWhereIn('client_id', $demoClientIds);
                })
                ->delete();

            EmailLog::query()
                ->where('template_key', 'sales-demo-template')
                ->orWhereIn('recipient_email', self::DEMO_CLIENT_EMAILS)
                ->delete();

            EmailDraft::query()
                ->whereIn('recipient_email', self::DEMO_CLIENT_EMAILS)
                ->when($demoProjectIds !== [], function ($query) use ($demoProjectIds): void {
                    $query->orWhereIn('client_project_id', $demoProjectIds);
                })
                ->delete();

            if ($demoClientIds !== [] || $demoProjectIds !== []) {
                ClientMessage::query()
                    ->when($demoClientIds !== [], function ($query) use ($demoClientIds): void {
                        $query->whereIn('client_id', $demoClientIds);
                    })
                    ->when($demoProjectIds !== [], function ($query) use ($demoProjectIds): void {
                        $query->orWhereIn('client_project_id', $demoProjectIds);
                    })
                    ->delete();
            }

            if ($demoInvoiceIds !== []) {
                ClientInvoicePayment::query()->whereIn('client_invoice_id', $demoInvoiceIds)->delete();
                ClientInvoice::query()->whereIn('id', $demoInvoiceIds)->delete();
            }

            if ($demoProjectIds !== []) {
                ClientProjectMedia::query()->whereIn('client_project_id', $demoProjectIds)->delete();
                ClientProjectComment::query()->whereIn('client_project_id', $demoProjectIds)->delete();
                ClientProjectAssignment::query()->whereIn('client_project_id', $demoProjectIds)->delete();
                ProjectTask::query()->whereIn('client_project_id', $demoProjectIds)->delete();
            }

            if ($demoBookingIds !== []) {
                BookingRequest::query()->whereIn('id', $demoBookingIds)->delete();
            }

            if ($demoServiceRequestIds !== []) {
                ClientServiceRequest::query()->whereIn('id', $demoServiceRequestIds)->delete();
            }

            if ($demoProjectIds !== []) {
                ClientProject::query()->whereIn('id', $demoProjectIds)->delete();
            }

            if ($demoQuoteIds !== []) {
                QuoteEvent::query()->whereIn('quote_build_id', $demoQuoteIds)->delete();
                QuoteBuild::query()->whereIn('id', $demoQuoteIds)->delete();
            }

            if ($demoLeadIds !== []) {
                FollowUp::query()->whereIn('lead_profile_id', $demoLeadIds)->delete();
                LeadEvent::query()->whereIn('lead_profile_id', $demoLeadIds)->delete();
                LeadProfile::query()->whereIn('id', $demoLeadIds)->delete();
            }

            if ($demoConversationIds !== []) {
                AiUsageLog::query()->whereIn('conversation_id', $demoConversationIds)->delete();
                Message::query()->whereIn('conversation_id', $demoConversationIds)->delete();
                Conversation::query()->whereIn('id', $demoConversationIds)->delete();
            }

            WebsiteFormSubmission::query()
                ->where('email', 'like', '%@demo-leads.test')
                ->delete();

            if ($demoClientIds !== []) {
                Client::query()->whereIn('id', $demoClientIds)->delete();
            }

            if ($demoUserIds !== []) {
                User::query()->whereIn('id', $demoUserIds)->delete();
            }
        });

        if (Storage::disk('public')->exists('demo-media')) {
            Storage::disk('public')->deleteDirectory('demo-media');
        }

        $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);

        $this->info('Demo dataset reset cleanly. Real customer records and system configuration were preserved.');

        return self::SUCCESS;
    }
}
