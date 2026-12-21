# Project Production Database Report — Dynamic Real Estate Media

**Production Database:** `u776743488_media` (`12.3.4-MariaDB-log` on `127.0.0.1:3306`)  
**Total Tables Verified:** `42`  
**Migrations Applied:** `61 / 61` (`[1] Ran`)  
**Date:** 2026-12-21

---

## 1. Migration & Schema Integrity

All 61 migrations executed cleanly on Hostinger MariaDB `12.3.4` via `php artisan migrate --force`, including migration #61 (`2026_04_05_210000_add_web_search_settings_to_api_integration_settings_table`).  
No legacy SQLite file or incomplete SQL dump was used to initialize the production schema.

### Core Application Tables Verified (`42` total)
- Auth & Sessions: `users`, `password_reset_tokens`, `personal_access_tokens`, `sessions`, `jobs`, `failed_jobs`, `migrations`.
- Lead & AI Assistant Pipeline: `conversations`, `messages`, `lead_profiles`, `lead_events`, `follow_ups`, `ai_usage_logs`, `website_form_submissions`.
- Quotes & CRM Operations: `quote_builds`, `quote_events`, `clients`, `client_projects`, `client_project_assignments`, `project_tasks`, `booking_requests`, `client_service_requests`, `request_edit_logs`.
- Media & Delivery: `client_project_media`, `client_project_comments`, `watermark_settings`.
- Billing & Settings: `client_invoices`, `client_invoice_payments`, `invoice_settings`, `currency_settings`, `api_integration_settings`, `outbound_webhook_deliveries`, `backup_settings`.
- Messaging, Email & Notifications: `client_messages`, `user_messages`, `panel_notifications`, `email_logs`, `email_drafts`, `inbound_emails`, `sendgrid_webhook_events`, `lead_auto_email_settings`.

---

## 2. Backups & Non-Destructive Operations

- **Pre-deployment backup:** `/home/u776743488/media_ddgbd_backups/pre_deploy_u776743488_media_20261221_182750.sql` (`1.4K`)
- **Post-deployment backup:** `/home/u776743488/media_ddgbd_backups/post_deploy_u776743488_media_20261221_124941.sql` (`106K`)
- Both backups are stored outside `public_html`. No destructive reset (`migrate:fresh`, `db:wipe`, `DROP DATABASE`, or `TRUNCATE`) was run on production.

---

## 3. Idempotency & Reset Support

- `php artisan db:seed --force` was executed twice consecutively on Hostinger MariaDB with zero duplicate rows or constraint errors.
- `php artisan demo:reset` is available on production to refresh only designated demo records while preserving any real customer records and system settings.
