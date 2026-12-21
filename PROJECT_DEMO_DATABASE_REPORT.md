# Project Demo Database Report — Dynamic Real Estate Media

**Date:** 2026-12-21  
**Database Engine (Local Verified):** SQLite (`database/database.sqlite`) + In-Memory SQLite for PHPUnit  
**Target Production Engine:** MySQL / MariaDB (Hostinger)

---

## 1. Schema & Migration Verification (61 Migrations)

All **61 migrations** in `database/migrations/` were verified via `php artisan migrate:status` (`[1] Ran`):
- Core auth & queues: `users` (with `phone`, `role`), `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`, `sessions`, `jobs`.
- Lead & AI chat pipeline: `conversations`, `messages`, `lead_profiles`, `lead_events`, `follow_ups`, `ai_usage_logs`, `website_form_submissions`.
- Quote pipeline: `quote_builds`, `quote_events`.
- Client & CRM operations: `clients` (with `address`, `notify_portal`, `notify_invoice_email`), `client_projects`, `client_project_assignments`, `client_project_comments`, `client_project_media` (with `watermark_*`, `delivery_stage`), `project_tasks`, `booking_requests`, `client_service_requests`, `request_edit_logs`.
- Billing & payments: `client_invoices` (with `amount_paid`, `balance_due`, `payment_*`), `client_invoice_payments`, `invoice_settings`, `currency_settings`.
- Communications & system settings: `client_messages`, `user_messages`, `panel_notifications`, `email_logs`, `email_drafts`, `inbound_emails`, `sendgrid_webhook_events`, `lead_auto_email_settings`, `watermark_settings`, `api_integration_settings`, `outbound_webhook_deliveries`, `backup_settings`.

### MySQL Compatibility & Legacy Dump Warning
- **Do NOT use `database_exports/dynamic_real_estate_media_demo_2026-04-05_14-03-54.sql` as the final production database:** it only records **60** migrations and is missing migration #61 (`2026_04_05_210000_add_web_search_settings_to_api_integration_settings_table.php`).
- All 61 migrations use Laravel Schema Builder foreign keys (`constrained()->cascadeOnDelete()` / `nullOnDelete()`) and InnoDB-safe index lengths (`varchar(40)`/`varchar(255)` within MySQL 5.7+/8.0 & MariaDB 10.3+ 3072-byte `utf8mb4` limit).
- Local MySQL server is not installed on this Mac mini; therefore live MySQL execution will be validated on the Hostinger MySQL database during Phase 10 pre-cutover using `php artisan migrate --force` and `php artisan db:seed --force`.

---

## 2. Modular Seeder Architecture (`database/seeders/`)

`DatabaseSeeder.php` executes 10 idempotent seeders in strict foreign-key order:

| Order | Seeder Class | Records Seeded & Relationships |
|---|---|---|
| 1 | `DemoUserSeeder` | 4 predefined demo users (`admin@dynamic.com`, `client@dynamic.com`, `photographer@dynamic.com`, `editor@dynamic.com`) |
| 2 | `DemoClientSeeder` | 5 realistic client profiles (`active`, `vip`, `pending`, `blocked`), linking `client@dynamic.com` to `Client` user |
| 3 | `DemoLeadSeeder` | 5 leads (`new`, `contacted`, `qualified`, `won`, `lost`), conversations, chat messages, AI usage logs, events, follow-ups (including overdue), 5 website form submissions |
| 4 | `DemoQuoteSeeder` | 5 quotes (`Q-DYNAMIC-DEMO-0001`..`0005` across `reviewed`, `contacted`, `booked`, `new`, `lost`) + quote events; `client@dynamic.com` owns only `0001` & `0004` for strict client isolation |
| 5 | `DemoProjectSeeder` | 4 property projects (`accepted`, `shooting`, `editing`, `complete`) linked to clients, leads, quotes; assigned to Photographer & Editor; 5 `ProjectTask`s |
| 6 | `DemoBookingSeeder` | 5 `BookingRequest`s (`new`, `proposed`, `confirmed`, `rescheduled`, `closed`), 4 `ClientServiceRequest`s (`new`, `accepted`, `in_progress`, `completed`), `RequestEditLog` audit entries |
| 7 | `DemoInvoiceSeeder` | 6 `ClientInvoice`s (`sent`, `partial`, `paid`, `draft`, `overdue`) + `ClientInvoicePayment` records |
| 8 | `DemoMediaSeeder` | Real `.webp` property photos from `public/assets/media/portfolio/`, real `.zip` archives (`raw_zip` & `final_zip`) via `ZipArchive` stored under `storage/app/public/demo-media/`, plus 7 multi-role `ClientProjectComment`s |
| 9 | `DemoMessageSeeder` | `ClientMessage` threads, `UserMessage` team chats (Admin/Photographer/Editor/Client), `EmailDraft`s, `EmailLog`s, `InboundEmail`s |
| 10 | `DemoNotificationSeeder` | `PanelNotification`s tailored for Admin, Client, Photographer, and Editor |

### Idempotency Verification
- Ran `php artisan db:seed --no-interaction` consecutively twice: all 10 seeders completed without errors or duplicate rows.
- Verified in `Tests\Feature\DemoPlatformTest::test_modular_demo_seeders_are_idempotent_and_enforce_client_isolation`: row counts across users, clients, projects, bookings, quotes, invoices, media, messages, and notifications remain identical across repeated runs.

---

## 3. Safe Demo Reset Procedure (`app/Console/Commands/DemoReset.php`)

Command:
```zsh
php artisan demo:reset
```
- Refuses to execute if `APP_DEMO_MODE=false` unless `--force` is passed.
- Deletes **only** designated demo records (demo emails, `@dynamic-demo.test`, `@demo-leads.test`, `sales-demo-%` conversations, `Q-DYNAMIC-DEMO-%` quotes, `INV-DYNAMIC-DEMO-%` invoices, demo projects/bookings/media/messages/notifications, and `storage/app/public/demo-media/`) inside a database transaction in child-to-parent order.
- Preserves real customer records, production configuration tables (`api_integration_settings`, `backup_settings`, `currency_settings`, `invoice_settings`, `watermark_settings`), and permanent `public/assets/` files.
- Re-runs `DatabaseSeeder` to restore all curated demo data and relationships.
- Verified by `Tests\Feature\DemoPlatformTest::test_demo_reset_rebuilds_demo_records_and_preserves_real_customer_data`.
