@extends('layouts.panel', [
  'title' => 'User Accounts',
  'heading' => 'User Accounts',
  'subheading' => 'Create internal team and client login accounts by role.',
])

@section('content')
<style>
  .users-filter-row {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 0.85rem;
    margin-bottom: 1rem;
  }

  .users-filter-fields {
    flex: 1 1 auto;
    min-width: 0;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 0.85rem;
  }

  .users-filter-fields .panel-input,
  .users-filter-fields .panel-select {
    width: 100%;
    min-width: 0;
  }

  .users-filter-row .panel-btn,
  .users-filter-row .panel-link {
    flex: 0 0 auto;
    white-space: nowrap;
  }

  .users-action-row {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    flex-wrap: wrap;
  }

  @media (max-width: 640px) {
    .users-filter-row {
      flex-wrap: wrap;
      align-items: stretch;
    }

    .users-filter-fields {
      flex: 1 1 100%;
      width: 100%;
      grid-template-columns: 1fr;
    }

    .users-filter-row .panel-btn,
    .users-filter-row .panel-link {
      flex: 1 1 100%;
      width: 100%;
    }
  }
</style><section class="panel-card">
  <h2 class="panel-section-title">Create Account</h2>
  <form method="post" action="{{ route('admin.users.store') }}" class="panel-form-row">
    @csrf
    <input class="panel-input" type="text" name="name" placeholder="Full name" required>
    <input class="panel-input" type="email" name="email" placeholder="Email (login)" required>
    <input class="panel-input" type="text" name="phone" placeholder="Phone">
    <select class="panel-select" name="role" required>
      <option value="">Select role</option>
      @foreach($roles as $role)
      <option value="{{ $role }}">{{ ucfirst($role) }}</option>
      @endforeach
    </select>
    <input class="panel-input" type="text" name="password" placeholder="Password (optional, auto-generated if empty)">
    <input class="panel-input" type="text" name="company" placeholder="Company (client)">
    <textarea class="panel-textarea" name="notes" placeholder="Notes (optional)"></textarea>
    <button class="panel-btn panel-btn-primary" type="submit">Create Account</button>
  </form>
</section>

<section class="panel-card">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
    <div>
      <h2 class="panel-section-title">All Accounts</h2>
      <p class="panel-muted" style="margin:4px 0 0;">Fixed demo users are protected and cannot be deleted from the admin panel.</p>
    </div>
  </div>

  <form method="get" class="panel-form-row users-filter-row">
    <div class="users-filter-fields">
      <input class="panel-input" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search name/email/phone">
      <select class="panel-select" name="role">
        <option value="">All roles</option>
        @foreach($roles as $role)
        <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ ucfirst($role) }}</option>
        @endforeach
      </select>
    </div>
    <button class="panel-btn panel-btn-primary" type="submit">Filter</button>
    <a class="panel-link" href="{{ route('admin.users.index') }}">Clear</a>
  </form>

  <div class="panel-table-wrap">
    <table class="panel-table">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($users as $user)
        @php($isProtectedDemoUser = method_exists($user, 'isProtectedDemoUser') && $user->isProtectedDemoUser())
        <tr>
          <td>#{{ $user->id }}</td>
          <td>
            {{ $user->name }}
            @if($isProtectedDemoUser)
            <div><span class="panel-badge">Fixed Demo User</span></div>
            @endif
          </td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->phone ?: '-' }}</td>
          <td><span class="panel-badge">{{ $user->role }}</span></td>
          <td>{{ $user->created_at?->format('Y-m-d H:i') ?: '-' }}</td>
          <td>
            <div class="users-action-row">
              @if(!$isProtectedDemoUser)
              <a class="panel-btn" href="{{ route('admin.users.show', $user) }}">Edit</a>
              @endif
              @if((int) auth()->id() === (int) $user->id)
              <span class="panel-badge">Current user</span>
              @endif
              @if($isProtectedDemoUser)
              <span class="panel-badge">Protected</span>
              @elseif((int) auth()->id() !== (int) $user->id)
              <form method="post" action="{{ route('admin.users.delete', $user) }}" data-confirm="Delete this user account?">
                @csrf
                <button class="panel-btn panel-btn-danger panel-btn-icon" type="submit" title="Delete user account" aria-label="Delete user account"><span class="panel-icon-trash" aria-hidden="true"><x-panel-icon name="trash" /></span></button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="panel-muted">No user accounts found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <x-panel-pagination :paginator="$users" />
</section>
@endsection





