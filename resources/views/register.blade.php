<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Dynamic Real Estate Media') }} | Create Account</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/media/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ @filemtime(public_path('assets/css/site.css')) ?: time() }}">
</head>
<body class="auth-page auth-page-signup">
  <main class="auth-wrap auth-wrap-signup">
    <section class="auth-card auth-card-signup auth-card-signup-pro">
      <div class="auth-signup-head">
        <p class="auth-kicker">Dynamic Real Estate Media Portal</p>
        <h1 class="auth-title">Client Registration</h1>
        <p class="auth-subtitle">Create your client account to manage projects, request services, and track delivery from one workspace.</p>
      </div>

      @if ($errors->any())
      <div class="auth-alert auth-alert-error">{{ $errors->first() }}</div>
      @endif

      <form class="auth-form auth-register-form auth-register-form-pro" action="{{ route('signup.store') }}" method="post">
        @csrf

        <div class="auth-grid auth-grid-two">
          <div class="auth-field auth-field-full">
            <label class="auth-label" for="auth-name">Full Name</label>
            <input id="auth-name" class="auth-input auth-input-md" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
          </div>

          <div class="auth-field">
            <label class="auth-label" for="auth-company">Company</label>
            <input id="auth-company" class="auth-input auth-input-md" type="text" name="company" value="{{ old('company') }}" placeholder="Company or brokerage name">
          </div>

          <div class="auth-field">
            <label class="auth-label" for="auth-phone">Phone</label>
            <input id="auth-phone" class="auth-input auth-input-md" type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 000 000 0000">
          </div>

          <div class="auth-field auth-field-full">
            <label class="auth-label" for="auth-address">Address</label>
            <input id="auth-address" class="auth-input auth-input-md" type="text" name="address" value="{{ old('address') }}" placeholder="Street address">
          </div>

          <div class="auth-field auth-field-full">
            <label class="auth-label" for="auth-email">Email Address</label>
            <input id="auth-email" class="auth-input auth-input-md" type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required>
          </div>

          <div class="auth-field">
            <label class="auth-label" for="auth-password">Password</label>
            <input id="auth-password" class="auth-input auth-input-md" type="password" name="password" placeholder="Create a secure password" required>
          </div>

          <div class="auth-field">
            <label class="auth-label" for="auth-password-confirmation">Confirm Password</label>
            <input id="auth-password-confirmation" class="auth-input auth-input-md" type="password" name="password_confirmation" placeholder="Re-enter password" required>
          </div>
        </div>

        <div class="auth-register-submit">
          <button class="auth-btn auth-btn-verify" type="submit">Create Client Account</button>
        </div>
      </form>

      <div class="auth-register-foot">
        <p class="auth-create">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
        <p class="auth-terms">
          By creating an account you agree to our
          <a href="#">Terms of use</a> &amp; <a href="#">Privacy Policy</a>.
        </p>
      </div>
    </section>

    <aside class="auth-media auth-media--signup">
      <img loading="eager" decoding="async" src="{{ asset('assets/media/package-1.webp') }}" alt="Luxury property interior">
      <a class="auth-pricing" href="{{ route('plan') }}">See Pricing</a>
    </aside>
  </main>
</body>
</html>
