@extends('layouts.panel', [
  'title' => 'Website Form Submissions',
  'heading' => 'Website Form Submissions',
  'subheading' => 'Inbound website leads from contact forms.',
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
  <form method="get" class="panel-form-row panel-lead-filter-row">
    <div class="panel-lead-filter-fields">
      <input class="panel-input panel-lead-filter-search" type="text" name="search" placeholder="Search name, email, phone..." value="{{ $filters['search'] }}">
      <select class="panel-select panel-lead-filter-status" name="status">
        <option value="">All statuses</option>
        @foreach(['new','reviewed','qualified','won','lost'] as $status)
        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst($status) }}</option>
        @endforeach
      </select>
    </div>
    <button class="panel-btn panel-btn-primary panel-lead-filter-action" type="submit">Filter</button>
    <a class="panel-link panel-lead-filter-action" href="{{ route('admin.form-submissions') }}">Clear</a>
  </form>
  <div class="panel-table-wrap">
    <table class="panel-table">
      <thead><tr><th>ID</th><th>Submitted</th><th>Name</th><th>Contact</th><th>Service</th><th>Region</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($submissions as $submission)
        <tr>
          <td>#{{ $submission->id }}</td>
          <td>{{ $submission->submitted_at?->format('Y-m-d H:i') ?: '-' }}</td>
          <td>{{ $submission->name ?: '-' }}</td>
          <td>
            @if(!blank($submission->email))
            <span class="lead-contact-copy">
              <span>{{ $submission->email }}</span>
              <button class="lead-copy-btn" type="button" data-copy-email="{{ $submission->email }}" title="Copy email" aria-label="Copy email">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <rect x="7" y="3" width="10" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/>
                  <path d="M5 7H4a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </span>
            @else
            {{ $submission->phone ?: '-' }}
            @endif
          </td>
          <td>{{ $submission->service ?: '-' }}</td>
          <td>{{ $submission->region ?: '-' }}</td>
          <td><span class="panel-badge">{{ $submission->status }}</span></td>
          <td>
            <a class="panel-link panel-btn-icon" href="{{ route('admin.form-submissions.show', $submission) }}" title="Open submission" aria-label="Open submission"><span class="panel-icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M4 10h12M10 4l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
            @if(!blank($submission->email))
            <a class="panel-link panel-btn-icon" style="margin-left:8px;" href="{{ route('admin.emails.inbox', ['compose' => 1, 'compose_to' => $submission->email, 'compose_subject' => 'Follow-up from Dynamic Real Estate Media CRM', 'compose_message' => 'Hi ' . ($submission->name ?: 'there') . ",\n\nThanks for reaching out through our website. We would love to learn more about your listing and help you with the right media solution.\n\nBest regards,\nClient Success Team\nDynamic Real Estate Media", 'recipient_name' => $submission->name, 'compose_template' => 'cold_followup', 'compose_goal' => 'Send a short warm follow-up and ask for a 10-minute call this week.']) }}" title="Email submission" aria-label="Email submission"><span class="panel-icon" aria-hidden="true"><x-panel-icon name="mail" /></span></a>
            @endif
            <form method="post" action="{{ route('admin.form-submissions.delete', $submission) }}" data-app-confirm="1" data-confirm-message="Delete this submission?" data-confirm="Delete this submission?" style="display:inline-block;margin-left:8px;">
              @csrf
              <button class="panel-btn panel-btn-danger panel-btn-icon" type="submit" title="Delete submission" aria-label="Delete submission"><span class="panel-icon-trash" aria-hidden="true"><x-panel-icon name="trash" /></span></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="panel-muted">No submissions.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <x-panel-pagination :paginator="$submissions" />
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





