@php($demoModeActive = (bool) config('demo.enabled', false))
<form method="post" action="{{ route('admin.api-integrations.update') }}" class="panel-card panel-stack">
  @csrf
  @if($demoModeActive)
  <div class="panel-alert panel-alert-info" style="padding: 10px 14px; border-radius: 10px; border: 1px solid #c7d6f0; background: #eef4ff; color: #1e3a8a; font-size: 0.9rem;">
    <strong>Demo Mode Protection:</strong> Sensitive credentials are masked and saving API/mail/storage integration changes is disabled while Demo Mode is active.
  </div>
  @endif
  <div class="panel-stack" style="gap: 1.5rem;">
    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Stripe</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="stripe_publishable_key" value="{{ $demoModeActive ? '' : $settings->stripe_publishable_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Stripe publishable key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="stripe_secret_key" value="{{ $demoModeActive ? '' : $settings->stripe_secret_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Stripe secret key' }}" @disabled($demoModeActive)>
      </div>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">PayPal</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="paypal_client_id" value="{{ $demoModeActive ? '' : $settings->paypal_client_id }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'PayPal client ID' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="paypal_secret" value="{{ $demoModeActive ? '' : $settings->paypal_secret }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'PayPal secret' }}" @disabled($demoModeActive)>
      </div>
      <label class="panel-inline-check" style="margin-top: 0.5rem;">
        <input type="hidden" name="paypal_sandbox" value="0">
        <input type="checkbox" name="paypal_sandbox" value="1" @checked((bool) $settings->paypal_sandbox)>
        Use PayPal sandbox
      </label>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Email (SMTP)</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="mail_mailer" value="{{ $settings->mail_mailer }}" placeholder="Mailer (smtp, ses, mailgun)">
        <input class="panel-input" type="text" name="mail_host" value="{{ $settings->mail_host }}" placeholder="SMTP host">
        <input class="panel-input" type="number" name="mail_port" value="{{ $settings->mail_port }}" placeholder="Port">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="mail_username" value="{{ $settings->mail_username }}" placeholder="SMTP username">
        <input class="panel-input" type="password" name="mail_password" value="{{ $demoModeActive ? '' : $settings->mail_password }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'SMTP password' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="mail_encryption" value="{{ $settings->mail_encryption }}" placeholder="Encryption (tls/ssl)">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="email" name="mail_from_address" value="{{ $settings->mail_from_address }}" placeholder="From address">
        <input class="panel-input" type="text" name="mail_from_name" value="{{ $settings->mail_from_name }}" placeholder="From name">
      </div>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Inbound Email (IMAP/POP3)</h3>
      <label class="panel-inline-check" style="margin-top: 0.25rem;">
        <input type="hidden" name="inbound_mail_enabled" value="0">
        <input type="checkbox" name="inbound_mail_enabled" value="1" @checked((bool) $settings->inbound_mail_enabled)>
        Enable inbound mailbox sync
      </label>
      <div class="panel-form-row">
        <select class="panel-input" name="inbound_mail_provider">
          @php($inboundProvider = strtolower(trim((string) ($settings->inbound_mail_provider ?? 'imap'))))
          <option value="imap" @selected($inboundProvider === 'imap')>IMAP</option>
          <option value="pop3" @selected($inboundProvider === 'pop3')>POP3</option>
        </select>
        <input class="panel-input" type="text" name="inbound_mail_host" value="{{ $settings->inbound_mail_host }}" placeholder="Incoming host">
        <input class="panel-input" type="number" name="inbound_mail_port" value="{{ $settings->inbound_mail_port }}" placeholder="Port">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="inbound_mail_username" value="{{ $settings->inbound_mail_username }}" placeholder="Username">
        <input class="panel-input" type="password" name="inbound_mail_password" value="{{ $demoModeActive ? '' : $settings->inbound_mail_password }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Password' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="inbound_mail_encryption" value="{{ $settings->inbound_mail_encryption }}" placeholder="Encryption (ssl/tls)">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="inbound_mail_mailbox" value="{{ $settings->inbound_mail_mailbox }}" placeholder="Mailbox (INBOX)">
        <input class="panel-input" type="text" name="inbound_mail_search" value="{{ $settings->inbound_mail_search }}" placeholder="Search (UNSEEN)">
        <input class="panel-input" type="number" name="inbound_mail_max_per_run" value="{{ $settings->inbound_mail_max_per_run }}" placeholder="Max per run">
      </div>
      <label class="panel-inline-check" style="margin-top: 0.5rem;">
        <input type="hidden" name="inbound_mail_delete_after_process" value="0">
        <input type="checkbox" name="inbound_mail_delete_after_process" value="1" @checked((bool) $settings->inbound_mail_delete_after_process)>
        Delete messages after processing
      </label>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Storage (S3)</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="media_disk" value="{{ $settings->media_disk }}" placeholder="Media disk (public or s3)">
        <input class="panel-input" type="text" name="s3_bucket" value="{{ $settings->s3_bucket }}" placeholder="S3 bucket">
        <input class="panel-input" type="text" name="s3_region" value="{{ $settings->s3_region }}" placeholder="S3 region">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="s3_key" value="{{ $demoModeActive ? '' : $settings->s3_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'S3 access key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="password" name="s3_secret" value="{{ $demoModeActive ? '' : $settings->s3_secret }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'S3 secret' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="s3_endpoint" value="{{ $settings->s3_endpoint }}" placeholder="S3 endpoint (optional)">
      </div>
      <label class="panel-inline-check" style="margin-top: 0.5rem;">
        <input type="hidden" name="s3_path_style" value="0">
        <input type="checkbox" name="s3_path_style" value="1" @checked((bool) $settings->s3_path_style)>
        Use path style endpoint
      </label>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Outbound Webhook</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="url" name="outbound_webhook_url" value="{{ $settings->outbound_webhook_url }}" placeholder="Webhook URL">
        <input class="panel-input" type="text" name="outbound_webhook_secret" value="{{ $demoModeActive ? '' : $settings->outbound_webhook_secret }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Webhook secret (HMAC)' }}" @disabled($demoModeActive)>
      </div>
      <label class="panel-inline-check" style="margin-top: 0.5rem;">
        <input type="hidden" name="outbound_webhook_enabled" value="0">
        <input type="checkbox" name="outbound_webhook_enabled" value="1" @checked((bool) $settings->outbound_webhook_enabled)>
        Enable outbound webhook delivery
      </label>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Chat API</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="chat_provider" value="{{ $settings->chat_provider }}" placeholder="Provider (Twilio, Intercom, etc.)">
        <input class="panel-input" type="text" name="chat_api_key" value="{{ $demoModeActive ? '' : $settings->chat_api_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Chat API key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="url" name="chat_webhook_url" value="{{ $settings->chat_webhook_url }}" placeholder="Webhook URL">
      </div>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">AI Providers</h3>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="ai_provider" value="{{ $settings->ai_provider }}" placeholder="Active provider (openrouter, openai, gemini)">
        <input class="panel-input" type="text" name="ai_model" value="{{ $settings->ai_model }}" placeholder="Default model (AI_MODEL)">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="openrouter_api_key" value="{{ $demoModeActive ? '' : $settings->openrouter_api_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'OpenRouter API key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="openrouter_base_url" value="{{ $settings->openrouter_base_url }}" placeholder="OpenRouter base URL">
        <input class="panel-input" type="text" name="openrouter_model" value="{{ $settings->openrouter_model }}" placeholder="OpenRouter model">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="openai_api_key" value="{{ $demoModeActive ? '' : $settings->openai_api_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'OpenAI (ChatGPT) API key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="openai_base_url" value="{{ $settings->openai_base_url }}" placeholder="OpenAI base URL">
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="gemini_api_key" value="{{ $demoModeActive ? '' : $settings->gemini_api_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Gemini API key' }}" @disabled($demoModeActive)>
        <input class="panel-input" type="text" name="gemini_base_url" value="{{ $settings->gemini_base_url }}" placeholder="Gemini base URL">
        <input class="panel-input" type="text" name="gemini_model" value="{{ $settings->gemini_model }}" placeholder="Gemini model">
      </div>
    </div>

    <div class="panel-stack">
      <h3 class="panel-section-title" style="margin: 0;">Web Search</h3>
      <label class="panel-inline-check" style="margin-top: 0.25rem;">
        <input type="hidden" name="web_search_enabled" value="0">
        <input type="checkbox" name="web_search_enabled" value="1" @checked((bool) $settings->web_search_enabled)>
        Enable live web search for current or web-dependent AI questions
      </label>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="web_search_provider" value="{{ $settings->web_search_provider ?: 'tavily' }}" placeholder="Provider (tavily)">
        <input class="panel-input" type="text" name="web_search_api_key" value="{{ $demoModeActive ? '' : $settings->web_search_api_key }}" placeholder="{{ $demoModeActive ? 'Masked in Demo Mode' : 'Web search API key' }}" @disabled($demoModeActive)>
      </div>
      <div class="panel-form-row">
        <input class="panel-input" type="text" name="web_search_base_url" value="{{ $settings->web_search_base_url ?: 'https://api.tavily.com/search' }}" placeholder="Web search base URL">
        <input class="panel-input" type="number" name="web_search_max_results" value="{{ $settings->web_search_max_results ?: 5 }}" min="1" max="8" placeholder="Max results">
      </div>
    </div>
    <div class="panel-form-row" style="justify-content: flex-end;">
      <button class="panel-btn panel-btn-primary" type="submit" @disabled($demoModeActive)>{{ $demoModeActive ? 'Disabled in Demo Mode' : ($submitLabel ?? 'Save API Settings') }}</button>
    </div>
  </div>
</form>

