# Project Demo Platform Audit — Dynamic Real Estate Media

**Date:** 2026-12-21  
**Workspace:** `/Users/macminim4/Projects/Dynamic_Real_Estate_Media`  
**Branch:** `main` (Local First — Not pushed or deployed)

---

## 1. Platform Overview

Dynamic Real Estate Media is a Laravel 10 (`v10.50.0`) monolithic SaaS CRM, client portal, and public marketing website for real estate media teams.

### Core Modules Verified in Codebase
- **Public Marketing & Lead Capture (`routes/web.php`, `routes/api.php`, `resources/views/welcome.blade.php`):**
  - Pages: `/`, `/about-us`, `/our-services`, `/portfolio`, `/our-plan`
  - Website AI Assistant (`ChatSessionController`, `ChatMessageController`, `WebsiteAssistantDeterministicResponder`)
  - Package Builder (`PackageBuilderController`)
  - Contact / Lead Forms (`WebsiteFormSubmissionController`)
- **Authentication & Demo Provisioning (`app/Http/Controllers/AuthOtpController.php`, `app/Services/DemoAccountProvisioner.php`):**
  - Standard email/password login (`POST /login`)
  - Client registration (`GET/POST /signup`)
  - Server-mapped one-click demo role login (`POST /login/demo`) controlled by `APP_DEMO_MODE` (`config/demo.php`)
- **Internal CRM & Staff Workspaces (`app/Http/Controllers/DashboardController.php`):**
  - Overview Dashboard (`admin.dashboard`)
  - Leads, AI Leads, Package Leads, Website Submissions, Follow-ups (`admin.leads.*`, `admin.form-submissions*`)
  - Quotes Pipeline & Line Items (`admin.quotes.*`)
  - Client Management & Registration Approvals (`admin.clients.*`)
  - Projects, Workspace, Tasks, Team Assignments, Calendar `.ics` (`admin.projects.*`)
  - Media Delivery, Raw/Edited Uploads, Raw/Final ZIPs, Watermark Settings (`admin.media-delivery.*`, `admin.projects.media.*`)
  - Booking Requests & Service Requests & Audit Log (`admin.booking-requests.*`, `admin.service-requests.*`, `admin.request-edit-logs.*`)
  - Invoices, Partial/Full Payments, PDF Downloads (`admin.invoices.*`)
  - Email Center (Compose, Inbox, Sent, Drafts, Automation, Inbound Webhooks) (`admin.emails.*`, `/webhooks/sendgrid/inbound`)
  - Client & Team Messages (`admin.messages.*`, `admin.user-messages.*`)
  - Reports & CSV Exports (`admin.reports.*`, `admin.exports.*`)
  - User Accounts (`admin.users.*`)
  - System Health, Settings, API Integrations, Backup & Restore (`admin.system-health.*`, `admin.settings.*`, `admin.api-integrations.*`, `admin.backup-restore.*`)
  - Admin AI Assistant (`AdminAssistantController`)
- **Client Portal (`routes/web.php` under `role:user,client,agent` + `portal.client` middleware):**
  - Client Dashboard (`user.dashboard`)
  - Client Projects & Comments (`user.projects.*`)
  - Booking Requests & Service Requests (`user.booking-requests.*`, `user.service-requests.*`)
  - Quotes & Revision Requests (`user.quotes.*`)
  - Invoices, PDFs & Demo Payment Flows (`user.invoices.*`)
  - Deliveries, Watermarked Previews & Paid ZIP Downloads (`user.deliveries.*`, `user.projects.media.*`)
  - Messages (`user.messages.*`)
  - Account & Notification Preferences (`user.account.*`)
  - Notifications Feed (`notifications.*`)

---

## 2. Key Issues Identified & Resolved Locally

1. **Test Suite Isolation (`phpunit.xml`):**
   - Uncommented `<env name="DB_CONNECTION" value="sqlite"/>` and `<env name="DB_DATABASE" value=":memory:"/>` so `php artisan test` always runs in an isolated in-memory database.
2. **Demo Mode Flag Alignment (`config/demo.php`, `.env.example`, `.env`):**
   - Configured `config('demo.enabled')` to read `APP_DEMO_MODE` (with fallback to `DEMO_MODE`, default `false`). Added `APP_DEMO_MODE=true` to `.env.example` and local `.env`.
3. **Demo Mode Safety Hardening (`DashboardController.php`, `backup-restore.blade.php`, `api-integrations-form.blade.php`, `user-show.blade.php`):**
   - Blocked API/SMTP/S3/payment credential updates, database restore, backup upload/restore, backup schedule edits, live backup creation/export, and backup file downloads while Demo Mode is active.
   - Protected the 4 fixed demo user accounts (`admin@dynamic.com`, `client@dynamic.com`, `photographer@dynamic.com`, `editor@dynamic.com`) and linked demo client profiles from modification, role tampering, anonymization, or deletion.
4. **Role & UI Consistency (`routes/web.php`, `project-workspace.blade.php`, `media-delivery-index.blade.php`):**
   - Updated `/dashboard` route to redirect via `DemoAccountProvisioner::targetRouteForRole()` so Photographer lands on `admin.projects.index` and Editor lands on `admin.media-delivery.index`.
   - Moved `POST /admin/projects` (`admin.projects.store`) into `role:admin,owner,manager` to match controller authorization.
   - Fixed duplicate `data-project-details>` HTML typo in `resources/views/admin/media-delivery-index.blade.php`.
   - Scoped manager-only quick actions (`Open Client`, `Project Invoices`, `Create Invoice` card) in `resources/views/admin/project-workspace.blade.php` so Photographer and Editor do not see broken or unauthorized links, and aligned project status options to `accepted,shooting,editing,complete`.
5. **Modular Idempotent Seeders & Real Media Assets (`database/seeders/*`):**
   - Replaced monolithic `SalesDemoSeeder` usage in `DatabaseSeeder` with 10 modular idempotent seeders (`DemoUserSeeder` through `DemoNotificationSeeder`).
   - Replaced synthetic SVG placeholders in demo media with real local `.webp` property photos from `public/assets/media/portfolio/` and real `.zip` archives created via `ZipArchive` so GD watermark generation and ZIP downloads operate cleanly.
   - Fixed client quote ownership in `DemoQuoteSeeder` so `client@dynamic.com` sees only its own quotes (`Q-DYNAMIC-DEMO-0001`, `Q-DYNAMIC-DEMO-0004`).
6. **Pre-existing Test Failures Resolved (0 remaining failures):**
   - Investigated all 9 originally documented failures (`5` SendGrid webhook route failures, `1` permission matrix drift, `2` UI visibility drift assertions, `1` weak client-store test password). All **52 tests (435 assertions)** now pass.
