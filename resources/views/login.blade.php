<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Dynamic Real Estate Media') }} | Sign In</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/media/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ @filemtime(public_path('assets/css/site.css')) ?: time() }}">
</head>
<body class="auth-page auth-page-signin">
  <main class="auth-wrap auth-wrap-signin">
    <section class="auth-card auth-card-signin auth-card-signin-demo">
      <div class="signin-head">
        <p class="auth-kicker">Dynamic Real Estate Media Portal</p>
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Sign in to access bookings, projects, delivery files, and the live SaaS demo roles.</p>
      </div>

      @if (session('status'))
      <div class="auth-alert auth-alert-success">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
      <div class="auth-alert auth-alert-error">{{ $errors->first() }}</div>
      @endif

      <form class="auth-form" method="post" action="{{ route('login.store') }}">
        @csrf
        <label class="auth-label" for="auth-email">Email Address</label>
        <input id="auth-email" class="auth-input auth-input-signin" type="email" name="email" value="{{ old('email') }}" placeholder="you@agency.com" required>

        <label class="auth-label" for="auth-password">Password</label>
        <input id="auth-password" class="auth-input auth-input-signin" type="password" name="password" placeholder="Enter your password" required>

        <label class="auth-check"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="auth-btn auth-btn-verify" type="submit">Sign In</button>
      </form>

      @php($demoCards = config('demo.login_cards', []))
      @if(config('demo.enabled') && !empty($demoCards))
      <section class="auth-demo-access">
        <div class="auth-demo-head">
          <p class="auth-demo-kicker">Live Demo Access</p>
          <h2 class="auth-demo-title">Try every role instantly</h2>
          <p class="auth-demo-copy">These fixed demo accounts are visible on purpose so buyers can explore the admin, client, photographer, and editor experiences without creating new users.</p>
        </div>
        <div class="auth-demo-grid">
          @foreach($demoCards as $card)
          <article class="auth-demo-card">
            <span class="auth-demo-role">{{ $card['label'] }}</span>
            <div class="auth-demo-line">
              <span>Email</span>
              <strong>{{ $card['email'] }}</strong>
            </div>
            <div class="auth-demo-line">
              <span>Password</span>
              <strong>{{ $card['password'] }}</strong>
            </div>
          </article>
          @endforeach
        </div>
      </section>
      @endif

      <div class="signin-foot">
        <p class="auth-create">Don't have an account? <a href="{{ route('signup') }}">Create Account</a></p>
        <p class="auth-terms">
          By signing in you accept Company's
          <a href="#">Terms of use</a> &amp; <a href="#">Privacy Policy</a>.
        </p>
      </div>
    </section>

    <aside class="auth-media auth-media--signin">
      <img loading="eager" decoding="async" src="{{ asset('assets/media/package-3.webp') }}" alt="Luxury real estate exterior">
      <a class="auth-pricing" href="{{ route('plan') }}">See Pricing</a>
    </aside>
  </main>
</body>
</html>
