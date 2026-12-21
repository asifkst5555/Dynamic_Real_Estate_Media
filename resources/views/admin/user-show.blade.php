@extends('layouts.panel', [
  'title' => 'User #' . $account->id,
  'heading' => $account->name,
  'subheading' => 'Update account details, reset login password, and review linked client access.',
])

@section('content')
<style>
  .user-edit-shell {
    display: grid;
    gap: 1rem;
  }

  .user-edit-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(300px, 0.8fr);
    gap: 1rem;
  }

  .user-edit-form {
    display: grid;
    gap: 0.9rem;
  }

  .user-edit-form .panel-form-row {
    margin-bottom: 0;
    gap: 0.85rem;
    flex-wrap: wrap;
  }

  .user-edit-form .panel-form-row > * {
    flex: 1 1 240px;
    min-width: 0;
  }

  .user-edit-side {
    display: grid;
    gap: 0.9rem;
    align-content: start;
  }

  .user-edit-actions {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    flex-wrap: wrap;
  }

  .user-edit-kv {
    display: grid;
    gap: 0.45rem;
  }

  .user-edit-help {
    margin: 0;
    color: #6b7b90;
    font-size: 0.92rem;
  }

  @media (max-width: 900px) {
    .user-edit-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="user-edit-shell">
  <section class="panel-card" style="display:grid; gap:16px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
      <div>
        <h2 class="panel-section-title" style="margin-bottom:6px;">Account Details</h2>
        <p class="panel-muted" style="margin:0;">Admin can update the profile and set a new password here if the user forgets their login.</p>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="panel-btn" href="{{ route('admin.users.index') }}">Back to User Accounts</a>
        @if($linkedClient)
        <a class="panel-btn" href="{{ route('admin.clients.show', $linkedClient) }}">Open Linked Client</a>
        @endif
      </div>
    </div>

    @php
      $isProtectedDemoUser = (bool) config('demo.enabled', false) && method_exists($account, 'isProtectedDemoUser') && $account->isProtectedDemoUser();
    @endphp
    @if($isProtectedDemoUser)
    <div class="panel-alert panel-alert-info" style="padding: 10px 14px; border-radius: 10px; border: 1px solid #c7d6f0; background: #eef4ff; color: #1e3a8a; font-size: 0.9rem;">
      <strong>Demo Mode Protection:</strong> Protected demo account credentials and roles cannot be modified while Demo Mode is active.
    </div>
    @endif

    <div class="user-edit-grid">
      <form method="post" action="{{ route('admin.users.update', $account) }}" class="user-edit-form">
        @csrf
        <div class="panel-form-row">
          <input class="panel-input" type="text" name="name" value="{{ old('name', $account->name) }}" placeholder="Full name" @disabled($isProtectedDemoUser) required>
          <input class="panel-input" type="email" name="email" value="{{ old('email', $account->email) }}" placeholder="Email (login)" @disabled($isProtectedDemoUser) required>
        </div>
        <div class="panel-form-row">
          <input class="panel-input" type="text" name="phone" value="{{ old('phone', $account->phone) }}" placeholder="Phone" @disabled($isProtectedDemoUser)>
          <select class="panel-select" name="role" @disabled($isProtectedDemoUser) required>
            @foreach($roles as $role)
            <option value="{{ $role }}" @selected(old('role', $account->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
          </select>
        </div>
        <div class="panel-form-row">
          <input class="panel-input" type="password" name="password" placeholder="New password (leave blank to keep current)" @disabled($isProtectedDemoUser)>
          <input class="panel-input" type="password" name="password_confirmation" placeholder="Confirm new password" @disabled($isProtectedDemoUser)>
        </div>
        <p class="user-edit-help">Leave the password fields empty if you only want to update profile details.</p>
        <div class="panel-form-row">
          <input class="panel-input" type="text" name="company" value="{{ old('company', $linkedClient?->company) }}" placeholder="Company / Team" @disabled($isProtectedDemoUser)>
        </div>
        <textarea class="panel-textarea" name="notes" placeholder="Client or account notes" @disabled($isProtectedDemoUser)>{{ old('notes', $linkedClient?->notes) }}</textarea>
        <div class="user-edit-actions">
          <button class="panel-btn panel-btn-primary" type="submit" @disabled($isProtectedDemoUser)>{{ $isProtectedDemoUser ? 'Protected in Demo Mode' : 'Save User' }}</button>
          @if((int) auth()->id() === (int) $account->id)
          <span class="panel-badge">Current user</span>
          @endif
          @if(method_exists($account, 'isProtectedDemoUser') && $account->isProtectedDemoUser())
          <span class="panel-badge">Protected demo user</span>
          @endif
        </div>
      </form>

      <div class="user-edit-side">
        <article class="panel-card" style="margin:0; display:grid; gap:10px;">
          <span class="panel-kpi-label">Account Snapshot</span>
          <p class="panel-kpi-value" style="margin-bottom:0;">{{ ucfirst($account->role) }}</p>
          <div class="user-edit-kv">
            <span><strong>Email:</strong> {{ $account->email ?: '-' }}</span>
            <span><strong>Phone:</strong> {{ $account->phone ?: '-' }}</span>
            <span><strong>Created:</strong> {{ $account->created_at?->format('Y-m-d H:i') ?: '-' }}</span>
            <span><strong>Password reset:</strong> Admin can set a new one here anytime.</span>
          </div>
        </article>

        <article class="panel-card" style="margin:0; display:grid; gap:10px;">
          <span class="panel-kpi-label">Linked Client</span>
          @if($linkedClient)
          <div class="user-edit-kv">
            <span><strong>Name:</strong> {{ $linkedClient->name ?: '-' }}</span>
            <span><strong>Status:</strong> {{ ucfirst($linkedClient->status ?: 'active') }}</span>
            <span><strong>Company:</strong> {{ $linkedClient->company ?: '-' }}</span>
            <span><strong>Address:</strong> {{ $linkedClient->address ?: '-' }}</span>
          </div>
          @else
          <p class="panel-muted" style="margin:0;">No linked client record yet. If this account is set to the client role, the linked client profile will be created or synced on save.</p>
          @endif
        </article>
      </div>
    </div>
  </section>
</div>
@endsection
