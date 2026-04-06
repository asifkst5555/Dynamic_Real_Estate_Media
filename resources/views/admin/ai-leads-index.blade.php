@extends('layouts.panel', [
  'title' => 'Leads from AI Assistant',
  'heading' => 'Leads from AI Assistant',
  'subheading' => 'Only leads captured via AI chat widget (channel: website_widget).',
])

@section('content')
<style>
  .lead-contact-copy {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
  }

  .lead-copy-btn {
    width: 28px;
    height: 28px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #efc6cd;
    border-radius: 8px;
    background: #fff5f6;
    color: #b71d34;
    cursor: pointer;
    transition: border-color .18s ease, background-color .18s ease, color .18s ease;
  }

  .lead-copy-btn:hover {
    border-color: #d78c97;
    background: #ffecee;
    color: #9f162b;
  }

  .lead-copy-btn.is-copied {
    border-color: #b71d34;
    background: #b71d34;
    color: #ffffff;
  }

  .lead-copy-btn svg {
    width: 14px;
    height: 14px;
  }
</style><section class="panel-card">
  <div class="panel-sticky-filters">
    <form method="get" class="panel-form-row panel-lead-filter-row">
      <div class="panel-lead-filter-fields">
        <input class="panel-input panel-lead-filter-search" type="text" name="lead_search" placeholder="Search AI lead" value="{{ $filters['lead_search'] }}">
        <select class="panel-select panel-lead-filter-status" name="lead_status">
          <option value="">All statuses</option>
          @foreach(['new','qualified','contacted','won','lost','nurturing'] as $status)
          <option value="{{ $status }}" @selected($filters['lead_status'] === $status)>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      </div>
      <button class="panel-btn panel-btn-primary panel-lead-filter-action" type="submit">Filter</button>
      <a class="panel-link panel-lead-filter-action" href="{{ route('admin.leads.ai.index') }}">Clear</a>
    </form>
    <div class="panel-form-row panel-lead-export-row">
      @if($widgetVisibility['can_export_data'])
      <form method="get" action="{{ route('admin.exports.leads') }}" class="panel-form-row panel-lead-export-form">
        <input type="hidden" name="lead_search" value="{{ $filters['lead_search'] }}">
        <input type="hidden" name="lead_status" value="{{ $filters['lead_status'] }}">
        <input type="hidden" name="lead_channel" value="website_widget">
        <input class="panel-input panel-lead-export-date" type="date" name="from_date" value="{{ $filters['leads_from_date'] }}">
        <input class="panel-input panel-lead-export-date" type="date" name="to_date" value="{{ $filters['leads_to_date'] }}">
        <button class="panel-btn panel-lead-export-btn" type="submit">Export CSV</button>
      </form>
      @else
      <span class="panel-badge">Manager: export disabled</span>
      @endif
    </div>
  </div>

  <div class="panel-table-wrap">
    <table class="panel-table">
      <thead><tr><th>ID</th><th>Name</th><th>Contact</th><th>Service</th><th>Status</th><th>Score</th><th>Source</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($leads as $lead)
        <tr>
          <td>#{{ $lead->id }}</td>
          <td>{{ $lead->name ?: '-' }}</td>
          <td>
            @if(!blank($lead->email))
            <span class="lead-contact-copy">
              <span>{{ $lead->email }}</span>
              <button class="lead-copy-btn" type="button" data-copy-email="{{ $lead->email }}" title="Copy email" aria-label="Copy email">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <rect x="7" y="3" width="10" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/>
                  <path d="M5 7H4a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </span>
            @else
            {{ $lead->phone ?: '-' }}
            @endif
          </td>
          <td>{{ $lead->service_type ?: '-' }}</td>
          <td><span class="panel-badge">{{ $lead->status }}</span></td>
          <td>{{ $lead->score }}</td>
          <td><span class="panel-badge">{{ $lead->conversation?->channel ?: 'website_widget' }}</span></td>
          <td>
            <a class="panel-link panel-btn-icon" href="{{ route('admin.leads.show', $lead) }}" title="Open lead" aria-label="Open lead"><span class="panel-icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M4 10h12M10 4l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
            @if(!blank($lead->email))
            <a class="panel-link panel-btn-icon" style="margin-left:8px;" href="{{ route('admin.emails.inbox', ['compose' => 1, 'compose_to' => $lead->email, 'compose_subject' => 'Follow-up from Dynamic Real Estate Media CRM', 'compose_message' => 'Hi ' . ($lead->name ?: 'there') . ",\n\nThanks for connecting with us through our AI assistant. We would love to help you move forward with the right media plan for your listing.\n\nBest regards,\nClient Success Team\nDynamic Real Estate Media", 'lead_id' => $lead->id, 'recipient_name' => $lead->name, 'compose_template' => 'cold_followup', 'compose_goal' => 'Send a short warm follow-up and ask for a 10-minute call this week.']) }}" title="Email lead" aria-label="Email lead"><span class="panel-icon" aria-hidden="true"><x-panel-icon name="mail" /></span></a>
            @endif
            <form method="post" action="{{ route('admin.leads.delete', $lead) }}" style="display:inline-block; margin-left:8px;" data-confirm="Delete this lead?">
              @csrf
              <button class="panel-btn panel-btn-danger panel-btn-icon" type="submit" title="Delete lead" aria-label="Delete lead"><span class="panel-icon-trash" aria-hidden="true"><x-panel-icon name="trash" /></span></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="panel-muted">No AI assistant leads yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <x-panel-pagination :paginator="$leads" />
</section>
<script>
  document.addEventListener('click', async function (event) {
    const button = event.target.closest('[data-copy-email]');
    if (!button) {
      return;
    }

    const email = button.getAttribute('data-copy-email') || '';
    if (!email) {
      return;
    }

    const originalTitle = button.getAttribute('title') || 'Copy email';

    try {
      await navigator.clipboard.writeText(email);
      button.classList.add('is-copied');
      button.setAttribute('title', 'Copied');
      button.setAttribute('aria-label', 'Copied');
      window.setTimeout(function () {
        button.classList.remove('is-copied');
        button.setAttribute('title', originalTitle);
        button.setAttribute('aria-label', originalTitle);
      }, 1400);
    } catch (error) {
      console.warn('Email copy failed', error);
    }
  });
</script>
@endsection





