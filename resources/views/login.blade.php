<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Dynamic Real Estate Media') }} | Sign In</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/media/favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ @filemtime(public_path('assets/css/site.css')) ?: time() }}">
</head>
<body class="auth-page auth-page-signin glass-login-body">
  <div class="glass-login-backdrop" aria-hidden="true">
    <img
      class="glass-login-bg-img"
      src="{{ asset('assets/media/login-villa-bg.webp') }}"
      alt=""
      loading="eager"
      decoding="async"
    >
    <div class="glass-login-bg-scrim"></div>
  </div>

  <main class="glass-login-stage">
    <section class="glass-login-panel" aria-labelledby="signin-title">
      <header class="glass-login-header">
        <a class="glass-login-brand" href="{{ route('home') }}" aria-label="{{ config('branding.name', 'Dynamic Real Estate Media') }} Home">
          <img
            class="glass-login-logo"
            src="{{ asset(file_exists(public_path('assets/branding/Logo_w.webp')) ? 'assets/branding/Logo_w.webp' : config('branding.assets.logo', 'assets/media/Logo.webp')) }}"
            alt="{{ config('branding.assets.logo_alt', 'Dynamic Real Estate Media logo') }}"
          >
          <span class="glass-login-brand-sep" aria-hidden="true"></span>
        </a>

        <a class="glass-login-back" href="{{ route('home') }}">
          <svg class="glass-login-back-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M11 3.5h5.5V9M16.2 3.8L9.5 10.5M14.5 11.5v3a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>Back to Website</span>
        </a>
      </header>

      <div class="glass-login-hero">
        <h1 id="signin-title" class="glass-login-title">Welcome <span class="glass-login-title-accent">Back</span></h1>
        <p class="glass-login-subtitle">Sign in to access your dashboard</p>
      </div>

      @if (session('status'))
      <div class="glass-login-alert glass-login-alert-success" role="status">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
      <div class="glass-login-alert glass-login-alert-error" role="alert">{{ $errors->first() }}</div>
      @endif

      <form class="glass-login-form" method="post" action="{{ route('login.store') }}" data-glass-login-form>
        @csrf
        <div class="glass-login-field">
          <label class="glass-sr-only" for="auth-email">Email address</label>
          <span class="glass-input-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
              <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
              <path d="M4.5 7l7.5 5.5L19.5 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <input
            id="auth-email"
            class="glass-login-input"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Email address"
            autocomplete="email"
            required
          >
        </div>

        <div class="glass-login-field">
          <label class="glass-sr-only" for="auth-password">Password</label>
          <span class="glass-input-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
              <rect x="5" y="10.5" width="14" height="10" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
              <path d="M8 10.5V7.8a4 4 0 1 1 8 0v2.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
          </span>
          <input
            id="auth-password"
            class="glass-login-input glass-login-input-password"
            type="password"
            name="password"
            placeholder="Password"
            autocomplete="current-password"
            required
          >
          <button
            class="glass-pw-toggle"
            type="button"
            aria-label="Show password"
            aria-pressed="false"
            data-pw-toggle
          >
            <svg class="glass-pw-icon-closed" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M3 3l18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.2A10.7 10.7 0 0 1 12 5c5.5 0 9.5 4.3 10.4 7-.3.9-1 2.2-2.2 3.5M6.6 6.7C4.2 8.2 2.4 10.5 1.6 12c1 2.7 5 7 10.4 7 1.7 0 3.2-.4 4.6-1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg class="glass-pw-icon-open" viewBox="0 0 24 24" fill="none" aria-hidden="true" hidden>
              <path d="M1.6 12C2.6 9.3 6.5 5 12 5s9.4 4.3 10.4 7c-1 2.7-4.9 7-10.4 7S2.6 14.7 1.6 12z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/>
            </svg>
          </button>
        </div>

        <div class="glass-login-options">
          <label class="glass-remember-label">
            <input class="glass-remember-input" type="checkbox" name="remember" value="1" @checked((bool) old('remember'))>
            <span class="glass-remember-box" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M3.5 8.3l2.9 2.9 6.1-6.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <span>Remember me</span>
          </label>

          @if (Route::has('password.request'))
          <a class="glass-forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
          @else
          <button class="glass-forgot-link" type="button" data-forgot-toggle aria-expanded="false" aria-controls="glass-forgot-note">Forgot password?</button>
          @endif
        </div>

        @if (!Route::has('password.request'))
        <div id="glass-forgot-note" class="glass-forgot-note" hidden>
          Contact your workspace administrator to reset your password, or use one of the demo roles below.
        </div>
        @endif

        <button class="glass-submit-btn" type="submit" data-login-submit>
          <span class="glass-submit-spacer" aria-hidden="true"></span>
          <span class="glass-submit-label" data-submit-label>Sign In</span>
          <span class="glass-submit-arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M4 12h15m0 0l-5.5-5.5M19 12l-5.5 5.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </button>
      </form>

      @php($demoCards = config('demo.login_cards', []))
      @if(config('demo.enabled') && !empty($demoCards))
      <section class="glass-demo-section" aria-labelledby="demo-access-title">
        <div class="glass-demo-divider">
          <span class="glass-demo-line" aria-hidden="true"></span>
          <span id="demo-access-title" class="glass-demo-pill">
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M4.5 3.3L12.5 8l-8 4.7V3.3z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
            <span>Interactive Demo Mode</span>
          </span>
          <span class="glass-demo-line" aria-hidden="true"></span>
        </div>

        <div class="glass-demo-grid">
          @foreach($demoCards as $card)
          @php($roleKey = strtolower((string) ($card['role'] ?? '')))
          <form class="glass-demo-form" method="post" action="{{ route('login.demo') }}">
            @csrf
            <input type="hidden" name="role" value="{{ $card['role'] }}">
            <button
              class="glass-demo-card"
              type="submit"
              data-demo-card
              data-demo-role="{{ $card['role'] }}"
              data-demo-login-btn="{{ $card['role'] }}"
              aria-label="{{ $card['cta'] ?? ('Explore as ' . $card['label']) }}"
            >
              <span class="glass-demo-icon-box" aria-hidden="true">
                @if($roleKey === 'admin')
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 17h16l1.2-8.5-4.8 3.6L12 5.5 7.6 12.1 2.8 8.5 4 17zm1.5 2.5h13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @elseif($roleKey === 'client')
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M16.5 19v-1.2a3.8 3.8 0 0 0-3.8-3.8H7.3a3.8 3.8 0 0 0-3.8 3.8V19M10 10.5a3.3 3.3 0 1 0 0-6.6 3.3 3.3 0 0 0 0 6.6zm10.5 8.5v-1.1a3.2 3.2 0 0 0-2.4-3.1M15.8 4.1a3.3 3.3 0 0 1 0 6.4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @elseif($roleKey === 'photographer')
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4.5 8.5h2.6l1.6-2.2h6.6l1.6 2.2h2.6a2 2 0 0 1 2 2v7.2a2 2 0 0 1-2 2h-15a2 2 0 0 1-2-2v-7.2a2 2 0 0 1 2-2z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                  <circle cx="12" cy="13.8" r="3.2" stroke="currentColor" stroke-width="1.75"/>
                </svg>
                @else
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 20h4.2L19.1 9.1a1.9 1.9 0 0 0 0-2.7l-1.5-1.5a1.9 1.9 0 0 0-2.7 0L4 15.8V20zM13.5 6.5l4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @endif
              </span>
              <span class="glass-demo-meta">
                <span class="glass-demo-role">{{ $card['label'] }}</span>
                <span class="glass-demo-email">{{ $card['email'] }}</span>
                <span class="glass-demo-pass">{{ $card['password'] }}</span>
              </span>
            </button>
          </form>
          @endforeach
        </div>
      </section>
      @endif

      <footer class="glass-login-footer">
        <p class="glass-login-signup">
          Don't have an account?
          <a href="{{ route('signup') }}">Create Account</a>
        </p>
      </footer>
    </section>
  </main>

  <script>
    (function () {
      var pwInput = document.getElementById('auth-password');
      var pwToggle = document.querySelector('[data-pw-toggle]');
      if (pwInput && pwToggle) {
        var closedIcon = pwToggle.querySelector('.glass-pw-icon-closed');
        var openIcon = pwToggle.querySelector('.glass-pw-icon-open');
        pwToggle.addEventListener('click', function () {
          var reveal = pwInput.type === 'password';
          pwInput.type = reveal ? 'text' : 'password';
          pwToggle.setAttribute('aria-pressed', reveal ? 'true' : 'false');
          pwToggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
          if (closedIcon) closedIcon.hidden = reveal;
          if (openIcon) openIcon.hidden = !reveal;
        });
      }

      var forgotToggle = document.querySelector('[data-forgot-toggle]');
      var forgotNote = document.getElementById('glass-forgot-note');
      if (forgotToggle && forgotNote) {
        forgotToggle.addEventListener('click', function () {
          var open = forgotNote.hidden;
          forgotNote.hidden = !open;
          forgotToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
      }

      var loginForm = document.querySelector('[data-glass-login-form]');
      var submitBtn = document.querySelector('[data-login-submit]');
      var submitLabel = document.querySelector('[data-submit-label]');
      if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function () {
          submitBtn.disabled = true;
          submitBtn.classList.add('is-loading');
          if (submitLabel) submitLabel.textContent = 'Signing In...';
        });
      }
    })();
  </script>
</body>
</html>
