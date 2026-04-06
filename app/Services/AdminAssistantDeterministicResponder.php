<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientProject;
use App\Models\FollowUp;
use App\Models\LeadProfile;
use App\Models\User;
use Illuminate\Support\Str;

class AdminAssistantDeterministicResponder
{
    public function __construct(
        private readonly AdminAssistantContextService $contextService,
    ) {
    }

    /**
     * @param array{page_title?:string,current_path?:string,page_heading?:string} $pageContext
     */
    public function answer(string $query, User $user, array $pageContext = []): ?string
    {
        $normalized = mb_strtolower(trim($query));
        if ($normalized === '') {
            return null;
        }

        if ($this->isSystemOverviewQuestion($normalized)) {
            return $this->systemOverview($user, $pageContext);
        }

        $moduleAnswer = $this->moduleAnswer($normalized, $user);
        if ($moduleAnswer !== null) {
            return $moduleAnswer;
        }

        $snapshotAnswer = $this->snapshotAnswer($normalized);
        if ($snapshotAnswer !== null) {
            return $snapshotAnswer;
        }

        return null;
    }

    /**
     * @param array{page_title?:string,current_path?:string,page_heading?:string} $pageContext
     */
    private function systemOverview(User $user, array $pageContext): string
    {
        $summary = (array) config('product_knowledge.admin.system_summary', []);
        $workflowFacts = (array) config('product_knowledge.admin.workflow_facts', []);
        $modules = (array) config('branding.admin_assistant.modules', []);
        $role = strtolower(trim((string) $user->role));
        $heading = trim((string) ($pageContext['page_heading'] ?? $pageContext['page_title'] ?? ''));

        $keyModules = [];
        foreach (['Dashboard', 'Leads', 'Quotes', 'Invoices', 'Projects', 'Media Delivery', 'Clients', 'Email Center', 'Settings'] as $moduleName) {
            if (isset($modules[$moduleName])) {
                $keyModules[] = $moduleName . ': ' . $modules[$moduleName];
            }
        }

        $lines = ['Here is the system overview for this CRM:'];

        foreach (array_slice($summary, 0, 4) as $fact) {
            $lines[] = '- ' . (string) $fact;
        }

        if ($keyModules !== []) {
            $lines[] = 'Core modules:';
            foreach (array_slice($keyModules, 0, 6) as $moduleLine) {
                $lines[] = '- ' . $moduleLine;
            }
        }

        if ($workflowFacts !== []) {
            $lines[] = 'Main workflow states:';
            foreach (array_slice($workflowFacts, 0, 4) as $fact) {
                $lines[] = '- ' . (string) $fact;
            }
        }

        $lines[] = 'Your current role is ' . $role . ', so answers should stay within that access level.';

        if ($heading !== '') {
            $lines[] = 'You are currently viewing: ' . Str::limit($heading, 80, '') . '.';
        }

        return implode("\n", $lines);
    }

    private function moduleAnswer(string $normalized, User $user): ?string
    {
        $modules = (array) config('branding.admin_assistant.modules', []);
        $moduleName = $this->detectModule($normalized, array_keys($modules));
        if ($moduleName === null) {
            return null;
        }

        if (!$this->containsAny($normalized, ['what is', 'what are', 'explain', 'details', 'detail', 'help', 'where', 'how', 'about'])) {
            return null;
        }

        $role = strtolower(trim((string) $user->role));
        $description = trim((string) ($modules[$moduleName] ?? ''));
        if ($description === '') {
            return null;
        }

        $lines = [
            $moduleName . ': ' . $description,
            'Role context: ' . $role . '.',
        ];

        if (in_array($role, ['photographer', 'editor'], true) && in_array($moduleName, ['Leads', 'Quotes', 'Invoices', 'Email Center', 'Users', 'Settings'], true)) {
            $lines[] = 'This area is usually restricted or limited for your role.';
        } else {
            $lines[] = 'If you want, ask a narrower question about this module and I can explain the workflow or the data shown there.';
        }

        return implode("\n", $lines);
    }

    private function snapshotAnswer(string $normalized): ?string
    {
        if ($this->containsAll($normalized, ['unpaid', 'invoice']) && $this->containsAny($normalized, ['name', 'names', 'client', 'clients', 'who'])) {
            return $this->contextService->unpaidInvoiceRosterLine();
        }

        if ($this->containsAll($normalized, ['unpaid', 'invoice']) && $this->containsAny($normalized, ['how many', 'count', 'total', 'number'])) {
            return 'There are ' . $this->contextService->unpaidInvoiceCount() . ' unpaid invoices in the CRM.';
        }

        if ($this->containsAny($normalized, ['active client names', 'active clients', 'client names', 'clients names'])) {
            return $this->contextService->activeClientNamesLine();
        }

        if ($this->containsAny($normalized, ['how many clients', 'client count', 'total clients', 'number of clients'])) {
            return 'There are ' . $this->contextService->clientCount() . ' total clients in the CRM, with ' . $this->contextService->activeClientCount() . ' active.';
        }

        if ($this->containsAny($normalized, ['how many projects', 'project count', 'total projects'])) {
            return 'There are ' . $this->contextService->projectCount() . ' projects in the CRM. ' . $this->contextService->projectStatusMixLine();
        }

        if ($this->containsAny($normalized, ['lead count', 'how many leads', 'total leads'])) {
            return 'There are ' . $this->contextService->leadCount() . ' leads in the CRM, with ' . $this->contextService->newLeadCount() . ' new and ' . $this->contextService->qualifiedLeadCount() . ' qualified.';
        }

        if ($this->containsAny($normalized, ['booking count', 'how many bookings', 'total bookings', 'booking requests'])) {
            return 'There are ' . $this->contextService->bookingRequestCount() . ' booking requests in the CRM, with ' . $this->contextService->newBookingRequestCount() . ' new.';
        }

        if ($this->containsAny($normalized, ['follow-up count', 'follow up count', 'how many follow-ups', 'how many follow ups', 'overdue follow-ups', 'overdue follow ups'])) {
            return 'There are ' . $this->contextService->followUpCount() . ' follow-ups in the CRM, with ' . $this->contextService->pendingFollowUpCount() . ' pending and ' . $this->contextService->overdueFollowUpCount() . ' overdue.';
        }

        if ($this->containsAny($normalized, ['recent leads', 'lead names', 'latest leads'])) {
            return $this->contextService->recentLeadNamesLine();
        }

        return null;
    }

    /**
     * @param array<int,string> $moduleNames
     */
    private function detectModule(string $normalized, array $moduleNames): ?string
    {
        $aliases = [
            'Email Center' => ['email center', 'emails', 'email inbox', 'mailbox'],
            'Media Delivery' => ['media delivery', 'delivery', 'gallery', 'final zip'],
            'Booking Requests' => ['booking requests', 'bookings', 'booking'],
            'Service Requests' => ['service requests', 'service request'],
            'Follow-Ups' => ['follow ups', 'follow-up', 'follow up', 'follow-ups'],
            'AI Leads' => ['ai leads', 'assistant leads'],
            'Package Leads' => ['package leads'],
            'Exports (CSV)' => ['exports', 'csv export', 'csv'],
            'Request Edit Logs' => ['request edit logs', 'audit log', 'request audit'],
            'Backup & Restore' => ['backup restore', 'restore', 'backup'],
            'Watermark Settings' => ['watermark', 'watermark settings'],
        ];

        foreach ($moduleNames as $moduleName) {
            $variants = array_merge([mb_strtolower($moduleName)], $aliases[$moduleName] ?? []);
            foreach ($variants as $variant) {
                if ($variant !== '' && str_contains($normalized, mb_strtolower($variant))) {
                    return $moduleName;
                }
            }
        }

        return null;
    }

    private function isSystemOverviewQuestion(string $normalized): bool
    {
        return $this->containsAny($normalized, [
            'tell me details about this system',
            'details about this system',
            'about this system',
            'system overview',
            'about this crm',
            'crm overview',
            'what is this system',
            'what can this system do',
            'tell me about this crm',
            'how this system works',
        ]);
    }

    /**
     * @param array<int,string> $needles
     */
    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<int,string> $needles
     */
    private function containsAll(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle === '' || !str_contains($haystack, $needle)) {
                return false;
            }
        }

        return true;
    }
}
