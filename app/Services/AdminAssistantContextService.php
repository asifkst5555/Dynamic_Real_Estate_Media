<?php

namespace App\Services;

use App\Models\BookingRequest;
use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientProject;
use App\Models\FollowUp;
use App\Models\InboundEmail;
use App\Models\LeadProfile;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AdminAssistantContextService
{
    public function snapshotText(): string
    {
        try {
            $lines = [
                'Live CRM snapshot: available for this reply.',
                'Clients: total ' . $this->clientCount() . ', active ' . $this->activeClientCount() . '.',
                $this->activeClientNamesLine(),
                'Projects: total ' . $this->projectCount() . '.',
                $this->projectStatusMixLine(),
                'Invoices: total ' . $this->invoiceCount() . ', paid ' . $this->paidInvoiceCount() . ', unpaid ' . $this->unpaidInvoiceCount() . '.',
                $this->unpaidInvoiceRosterLine(),
                'Leads: total ' . $this->leadCount() . ', new ' . $this->newLeadCount() . ', qualified ' . $this->qualifiedLeadCount() . '.',
                $this->recentLeadNamesLine(),
                'Booking requests: total ' . $this->bookingRequestCount() . ', new ' . $this->newBookingRequestCount() . '.',
                $this->pendingBookingRosterLine(),
                'Follow-ups: total ' . $this->followUpCount() . ', pending ' . $this->pendingFollowUpCount() . ', overdue ' . $this->overdueFollowUpCount() . '.',
                $this->overdueFollowUpRosterLine(),
                'Inbound emails: total ' . $this->inboundEmailCount() . ', received status ' . $this->receivedInboundEmailCount() . '.',
            ];

            return implode("\n", $lines);
        } catch (Throwable) {
            return 'Live CRM snapshot: unavailable.';
        }
    }

    public function clientCount(): int
    {
        return $this->safeCount(Client::class);
    }

    public function activeClientCount(): int
    {
        return $this->safeCount(Client::class, ['status' => 'active']);
    }

    public function projectCount(): int
    {
        return $this->safeCount(ClientProject::class);
    }

    public function invoiceCount(): int
    {
        return $this->safeCount(ClientInvoice::class);
    }

    public function paidInvoiceCount(): int
    {
        return $this->safeCount(ClientInvoice::class, ['status' => 'paid']);
    }

    public function unpaidInvoiceCount(): int
    {
        return $this->safeCountWhereNot(ClientInvoice::class, 'status', 'paid');
    }

    public function leadCount(): int
    {
        return $this->safeCount(LeadProfile::class);
    }

    public function newLeadCount(): int
    {
        return $this->safeCount(LeadProfile::class, ['status' => 'new']);
    }

    public function qualifiedLeadCount(): int
    {
        return $this->safeCountNotNull(LeadProfile::class, 'qualified_at');
    }

    public function bookingRequestCount(): int
    {
        return $this->safeCount(BookingRequest::class);
    }

    public function newBookingRequestCount(): int
    {
        return $this->safeCount(BookingRequest::class, ['status' => 'new']);
    }

    public function followUpCount(): int
    {
        return $this->safeCount(FollowUp::class);
    }

    public function pendingFollowUpCount(): int
    {
        return $this->safeCount(FollowUp::class, ['status' => 'pending']);
    }

    public function overdueFollowUpCount(): int
    {
        return $this->safeOverdueFollowUps();
    }

    public function inboundEmailCount(): int
    {
        return $this->safeCount(InboundEmail::class);
    }

    public function receivedInboundEmailCount(): int
    {
        return $this->safeCount(InboundEmail::class, ['status' => 'received']);
    }

    public function activeClientNamesLine(): string
    {
        return 'Active client names: ' . $this->activeClientNames();
    }

    public function unpaidInvoiceRosterLine(): string
    {
        return 'Unpaid invoice roster: ' . $this->unpaidInvoiceRoster();
    }

    public function recentLeadNamesLine(): string
    {
        return 'Recent lead names: ' . $this->recentLeadNames();
    }

    public function pendingBookingRosterLine(): string
    {
        return 'Pending booking roster: ' . $this->pendingBookingRoster();
    }

    public function overdueFollowUpRosterLine(): string
    {
        return 'Overdue follow-up roster: ' . $this->overdueFollowUpRoster();
    }

    public function projectStatusMixLine(): string
    {
        return 'Project status mix: ' . $this->statusBreakdown(ClientProject::class);
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     * @param array<string, mixed> $conditions
     */
    private function safeCount(string $modelClass, array $conditions = []): int
    {
        if (!$this->tableExistsFor($modelClass)) {
            return 0;
        }

        $query = $modelClass::query();

        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }

        return $query->count();
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     */
    private function safeCountWhereNot(string $modelClass, string $column, string $value): int
    {
        if (!$this->tableExistsFor($modelClass)) {
            return 0;
        }

        return $modelClass::query()
            ->where(function ($query) use ($column, $value): void {
                $query->whereNull($column)->orWhere($column, '!=', $value);
            })
            ->count();
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     */
    private function safeCountNotNull(string $modelClass, string $column): int
    {
        if (!$this->tableExistsFor($modelClass)) {
            return 0;
        }

        return $modelClass::query()->whereNotNull($column)->count();
    }

    private function activeClientNames(): string
    {
        if (!$this->tableExistsFor(Client::class)) {
            return 'none.';
        }

        $names = Client::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->limit(8)
            ->pluck('name')
            ->filter()
            ->values()
            ->all();

        return $this->listOrNone($names);
    }

    private function unpaidInvoiceRoster(): string
    {
        if (!$this->tableExistsFor(ClientInvoice::class)) {
            return 'none.';
        }

        $items = ClientInvoice::query()
            ->with('client:id,name')
            ->where(function ($query): void {
                $query->whereNull('status')->orWhere('status', '!=', 'paid');
            })
            ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->limit(8)
            ->get()
            ->map(function (ClientInvoice $invoice): string {
                $clientName = trim((string) ($invoice->client?->name ?? 'Unknown client'));
                $invoiceNumber = trim((string) ($invoice->invoice_number ?? 'No invoice number'));
                $status = trim((string) ($invoice->status ?? 'unpaid'));
                $amount = $invoice->balance_due ?? $invoice->amount ?? 0;

                return sprintf('%s [%s, %s, %s]', $clientName, $invoiceNumber, $status, $this->formatMoney((float) $amount, (string) ($invoice->currency ?? 'USD')));
            })
            ->all();

        return $this->listOrNone($items);
    }

    private function recentLeadNames(): string
    {
        if (!$this->tableExistsFor(LeadProfile::class)) {
            return 'none.';
        }

        $names = LeadProfile::query()
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->latest('id')
            ->limit(8)
            ->pluck('name')
            ->all();

        return $this->listOrNone($names);
    }

    private function pendingBookingRoster(): string
    {
        if (!$this->tableExistsFor(BookingRequest::class)) {
            return 'none.';
        }

        $items = BookingRequest::query()
            ->with('client:id,name')
            ->where('status', 'new')
            ->orderBy('preferred_date')
            ->limit(8)
            ->get()
            ->map(function (BookingRequest $booking): string {
                $clientName = trim((string) ($booking->client?->name ?? 'Unknown client'));
                $service = trim((string) ($booking->requested_service ?? 'unspecified service'));
                $date = $booking->preferred_date ? $booking->preferred_date->format('Y-m-d') : 'no preferred date';

                return sprintf('%s [%s, %s]', $clientName, $service, $date);
            })
            ->all();

        return $this->listOrNone($items);
    }

    private function safeOverdueFollowUps(): int
    {
        if (!$this->tableExistsFor(FollowUp::class)) {
            return 0;
        }

        return FollowUp::query()
            ->where('status', 'pending')
            ->where('due_at', '<', now())
            ->count();
    }

    private function overdueFollowUpRoster(): string
    {
        if (!$this->tableExistsFor(FollowUp::class)) {
            return 'none.';
        }

        $items = FollowUp::query()
            ->with('leadProfile:id,name,email')
            ->where('status', 'pending')
            ->where('due_at', '<', now())
            ->orderBy('due_at')
            ->limit(8)
            ->get()
            ->map(function (FollowUp $followUp): string {
                $leadName = trim((string) ($followUp->leadProfile?->name ?? $followUp->leadProfile?->email ?? 'Unknown lead'));
                $method = trim((string) ($followUp->method ?? 'follow-up'));
                $dueAt = $followUp->due_at ? $followUp->due_at->format('Y-m-d H:i') : 'unknown time';

                return sprintf('%s [%s, due %s]', $leadName, $method, $dueAt);
            })
            ->all();

        return $this->listOrNone($items);
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     */
    private function statusBreakdown(string $modelClass): string
    {
        if (!$this->tableExistsFor($modelClass)) {
            return 'none.';
        }

        $rows = $modelClass::query()
            ->selectRaw('status, COUNT(*) as aggregate_count')
            ->groupBy('status')
            ->orderByDesc('aggregate_count')
            ->limit(5)
            ->get();

        if ($rows->isEmpty()) {
            return 'none.';
        }

        return $rows
            ->map(static fn ($row): string => trim((string) ($row->status ?? 'unknown')) . ' ' . (int) $row->aggregate_count)
            ->implode(', ') . '.';
    }

    private function listOrNone(array $items): string
    {
        $items = array_values(array_filter(array_map(static fn ($item): string => trim((string) $item), $items)));

        return $items === [] ? 'none.' : implode('; ', $items) . '.';
    }

    private function formatMoney(float $amount, string $currency): string
    {
        return strtoupper(trim($currency)) . ' ' . number_format($amount, 2, '.', ',');
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $modelClass
     */
    private function tableExistsFor(string $modelClass): bool
    {
        $model = new $modelClass();

        return Schema::hasTable($model->getTable());
    }
}
