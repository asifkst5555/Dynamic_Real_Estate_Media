# Project Local QA Report — Dynamic Real Estate Media

**Phase:** Phase 2 — Local Verification & QA  
**Date:** 2026-12-21  
**Branch / Commit:** `main` @ `83cfbd7`  
**Local Server Verified:** `http://127.0.0.1:8001` (SQLite `database/database.sqlite`, `APP_ENV=local`)

---

## 1. Automated Test Suite Results (`php artisan test`)

**Command:**
```zsh
DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --no-ansi
```

**Summary:** **`35` passed, `9` failed (`215` assertions) in `5.36s`**

### Passing Suites / Cases (35 passed)
- `Tests\Unit\BrandKnowledgeServiceTest` (1/1)
- `Tests\Unit\ExampleTest` (1/1)
- `Tests\Feature\AdminAssistantFeatureTest` (6/6)
- `Tests\Feature\AdminEmailAttachmentTest` (2/2)
- `Tests\Feature\AdminPageLoadTest` (2/2)
- `Tests\Feature\AdminRoleAccessTest` (5/5)
- `Tests\Feature\AuthLoginFeatureTest` (2/2)
- `Tests\Feature\ClientManagementBackendTest` (5/6 passed)
- `Tests\Feature\ExampleTest` (1/1)
- `Tests\Feature\InvoiceBackendTest` (3/3)
- `Tests\Feature\MediaDeliveryAccessTest` (1/1)
- `Tests\Feature\QuoteEmailThreadTagTest` (2/2)
- `Tests\Feature\UserPortalPageLoadTest` (1/1)
- `Tests\Feature\WebsiteAssistantFeatureTest` (2/2)
- `Tests\Feature\WebsiteContactFormTest` (1/1)

### Documented Test Failures (9 failed — existing repo code/test drift, not modified in Phase 2)
1. **`Tests\Feature\SendGridInboundParseWebhookTest` (5 failures):**
   - Cases: `it stores inbound reply...`, `it maps project from reply headers...`, `it returns stored false...`, `it does not store inbound email when message body is empty`, `it accepts legacy non api webhook path...`.
   - **Cause:** All 5 tests post to `/api/webhooks/sendgrid/inbound` or `/webhooks/sendgrid/inbound` and receive HTTP `404`. `SendGridInboundController` and `SendGridWebhookController` exist in `app/Http/Controllers/Api/`, but no routes for them are registered in `routes/api.php` or `routes/web.php`.
2. **`Tests\Feature\AdminPermissionMatrixTest::test_admin_role_matrix_matches_expected_route_access` (1 failure):**
   - **Cause:** Line 103 expected `200` for an allowed role in the test matrix, but received `403`. Specifically, the test expects `photographer` and `editor` to access `admin.clients.index` and `admin.clients.show`, whereas `routes/web.php` restricts those routes to `role:admin,owner,manager`.
3. **`Tests\Feature\AdminUiVisibilityTest` (2 failures):**
   - `photographer does not see manager only admin links and actions` (line 58): Received `403` on `GET admin.clients.index` as `photographer` (route middleware requires `admin,owner,manager`).
   - `manager sees manager level admin links and actions` (line 122): `GET admin.clients.show` returned `200` (`113,640` bytes), but the rendered page did not contain `'Create Invoice'`.
4. **`Tests\Feature\ClientManagementBackendTest::test_admin_client_store_updates_existing_client_instead_of_creating_duplicate` (1 failure):**
   - **Cause:** Line 102 expected redirect to `http://127.0.0.1:8000/admin/clients/1`, but `POST admin.clients.store` redirected to `http://127.0.0.1:8000` (e.g., `back()` when no prior referer was set in the test).

---

## 2. Live Local HTTP & Endpoint Verification (`http://127.0.0.1:8001`)

All checks were performed against a running `php artisan serve --host=127.0.0.1 --port=8001` process backed by `database/database.sqlite` seeded with `SalesDemoSeeder`.

### Public Marketing Pages & Auth
| Endpoint | HTTP Status | Response Size | Notes |
|---|---|---|---|
| `GET /` | `200` | `157,638` B | Homepage renders cleanly |
| `GET /about-us` | `200` | `125,575` B | About page renders cleanly |
| `GET /our-services` | `200` | `135,155` B | Services page renders cleanly |
| `GET /portfolio` | `200` | `136,085` B | Portfolio page renders cleanly |
| `GET /our-plan` | `200` | `126,584` B | Plans / package page renders cleanly |
| `GET /login` | `200` | `4,483` B | Login page renders cleanly |
| `GET /signup` | `200` | `3,967` B | Signup page renders cleanly |

### Forms / Public API
| Endpoint | HTTP Status | Response |
|---|---|---|
| `POST /api/package-builder/calculate` | `200` | `{"currency":"USD","total":400,"line_items":[...]}` |

### Static Assets, Vite Manifest & Storage Symlink
| Asset Path | HTTP Status | Response Size |
|---|---|---|
| `GET /assets/css/site.css` | `200` | `170,889` B |
| `GET /assets/branding/Logo_w.webp` | `200` | `34,446` B |
| `GET /assets/media/hero.webp` | `200` | `33,712` B |
| `GET /build/manifest.json` | `200` | `292` B |
| `GET /storage/demo-media/45-kingsley-wharf-signature-launch/proof-gallery.svg` | `200` | `656` B |

- Checked asset path references in `welcome.blade.php` (`36` paths), `layouts/panel.blade.php` (`3` paths), and `login.blade.php` (`3` paths) against `public/` on disk — **0 missing assets**.

### Admin Login & CRM Pages (`admin@dynamic.com`)
| Endpoint | HTTP Status | Response Size |
|---|---|---|
| `POST /login` -> `/admin/dashboard` | `200` | Verified redirect & authenticated session |
| `GET /admin/dashboard` | `200` | `127,147` B |
| `GET /admin/clients` | `200` | `130,659` B |
| `GET /admin/projects` | `200` | `128,311` B |
| `GET /admin/leads` | `200` | `128,236` B |
| `GET /admin/quotes` | `200` | `119,779` B |
| `GET /admin/invoices` | `200` | `144,448` B |
| `GET /admin/emails` | `200` | `168,095` B |
| `GET /admin/messages` | `200` | `127,731` B |
| `GET /admin/media-delivery` | `200` | `193,469` B |
| `GET /admin/system-health` | `200` | `109,701` B |

### Client Login & Portal Pages (`client@dynamic.com`)
| Endpoint | HTTP Status | Response Size |
|---|---|---|
| `POST /login` -> `/user/dashboard` | `200` | Verified redirect & authenticated session |
| `GET /user/dashboard` | `200` | `105,254` B |
| `GET /user/projects` | `200` | `97,649` B |
| `GET /user/invoices` | `200` | `91,697` B |
| `GET /user/quotes` | `200` | `92,773` B |
| `GET /user/deliveries` | `200` | `104,936` B |
| `GET /user/messages` | `200` | `101,178` B |
| `GET /user/service-requests` | `200` | `94,371` B |
| `GET /user/booking-requests` | `200` | `94,595` B |

---

## 3. Laravel Logs & Known Issues

### `storage/logs/laravel.log`
- File size: `9.8 KB`.
- Contains only **1** historical error (`[2026-12-21 09:51:02] production.ERROR: SQLSTATE[HY000] [2002] Operation not permitted ...`), generated during `composer install`'s `artisan package:discover` before `.env` existed.
- **Zero errors** were logged during migrations, seeding, or any of the verified HTTP requests above.

### Known Issues Identified
1. **`.env.example` unquoted spaces:** `COMPANY_PHONE`, `COMPANY_ADDRESS`, `COMPANY_SERVICE_AREA`, and `COMPANY_SUPPORT_NAME` contain spaces without quotes, breaking `vlucas/phpdotenv` if `.env` is copied verbatim without quoting them.
2. **`PullInboundEmails::isEnabled()` DB query at Artisan boot:** Overrides Symfony `Command::isEnabled()`, causing every `php artisan` invocation (including `package:discover`) to query `api_integration_settings`.
3. **Port `8000` conflict on this host:** `com.docker` (PID `3466`) is listening on `127.0.0.1:8000`, so Laravel was served and verified on `http://127.0.0.1:8001`.
4. **`phpunit.xml` SQLite config commented out:** `php artisan test` relies on explicitly passing `DB_CONNECTION=sqlite DB_DATABASE=:memory:` on the command line until `phpunit.xml` is updated.
5. **9 pre-existing Feature test failures:** Missing SendGrid webhook routes (`5`), `AdminPermissionMatrixTest` (`1`), `AdminUiVisibilityTest` (`2`), and `ClientManagementBackendTest` (`1`) as detailed in Section 1.
6. **Unavailable extensions:** `ext-imagick` (GD fallback works) and `ext-imap` (inbound IMAP polling disabled locally).
