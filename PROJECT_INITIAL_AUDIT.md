# Project Initial Audit — Dynamic Real Estate Media

**Audit Mode:** Phase 1 — Read-Only Environment & Repository Audit  
**Repository:** `asifkst5555/Dynamic_Real_Estate_Media`  
**Local Path:** `/Users/macminim4/Projects/Dynamic_Real_Estate_Media`  
**Branch / Commit:** `main` @ `83cfbd7` (working tree clean before generating this report)

---

## 1. Executive Summary

The repository is a Laravel 10 (`v10.50.0`) monolithic web application combining a public marketing website, AI website assistant, custom package builder, client portal, and multi-role CRM (`owner`, `admin`, `manager`, `photographer`, `editor`).

The local Mac mini has compatible PHP (`8.2.36`) and Composer (`2.11.3`), and Node.js (`v22.23.5` / `npm 10.9.9`) is installed under `nvm` (`~/.nvm`), though **not exposed on the default non-interactive `PATH`**. Neither `vendor/` nor `node_modules/` is installed yet, `.env` has not been created, and **no local MySQL/MariaDB server or client is installed** (Docker Desktop is installed, but its daemon is stopped). Several blockers and configuration gaps were identified—most notably missing SendGrid webhook routes referenced by feature tests, commented-out SQLite test settings in `phpunit.xml`, a demo SQL dump that lags behind the latest migration, and leftover `Maccento` brand/deployment references.

---

## 2. Environment & Toolchain Versions

| Component | Detected Status / Version | Path / Notes |
|---|---|---|
| **PHP CLI** | `8.2.36` (NTS, Zend OPcache) | `/opt/homebrew/bin/php` -> `../Cellar/php@8.2/8.2.36/bin/php` |
| **Other Homebrew PHP** | `8.6.0` (installed, unlinked) | Do **not** switch to `8.6.0`; locked packages restrict PHP ceiling to `<=8.5` |
| **Composer** | `2.11.3` | `/opt/homebrew/bin/composer` |
| **Node.js (default PATH)** | Not on default non-interactive `PATH` | `nvm` manages Node at `/Users/macminim4/.nvm` (`default` -> `lts/*`) |
| **Node.js (via nvm)** | `v16.20.2`, `v18.20.8`, `v22.23.5`, `v24.22.0` | Verified `v22.23.5` (`npm 10.9.9`) and `v24.22.0` (`npm 11.19.1`) |
| **SQLite** | `3.54.1` (Homebrew) / `/usr/bin/sqlite3` | `pdo_sqlite` and `sqlite3` PHP extensions loaded |
| **MySQL / MariaDB** | **Not installed** (`mysql` / `mariadb` not found) | `pdo_mysql` and `mysqli` PHP extensions are loaded, but no local DB server/client binary exists |
| **Docker** | CLI `29.9.3` (`/Applications/Docker.app`) | Daemon is **not running** (`docker.sock` missing) |
| **Redis / Nginx / Herd / Valet** | **Not installed** | PHP built-in server (`php artisan serve`) or Docker needed for local serving |
| **Playwright Cache** | Present (`chromium-1248`, `chromium_headless_shell-1248`, `ffmpeg-1013`) | `/Users/macminim4/Library/Caches/ms-playwright` |

### PHP 8.2.36 Extensions Audit
- **Loaded & usable:** `bcmath`, `ctype`, `curl`, `dom`, `exif`, `fileinfo`, `filter`, `gd`, `hash`, `intl`, `json`, `mbstring`, `mysqli`, `mysqlnd`, `openssl`, `pcntl`, `pcre`, `PDO`, `pdo_mysql`, `pdo_sqlite`, `phar`, `session`, `sodium`, `sqlite3`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zip`, `zlib`, `Zend OPcache`.
- **Missing (with code impact):**
  - `ext-imagick`: **Not loaded.** `DashboardController` watermark generation tries `Imagick` and automatically falls back to `GD` (which **is** loaded and supports JPEG/PNG/WebP/GIF).
  - `ext-imap`: **Not loaded.** `app/Console/Commands/PullInboundEmails.php` (`php artisan inbound:pull`) requires `imap_open()` and will fail cleanly with an error message if executed.

---

## 3. Laravel & Dependency Compatibility

### `composer.json` & `composer.lock`
- **Declared constraints:** `php: ^8.1`, `laravel/framework: ^10.10`, `laravel/sanctum: ^3.3`, `laravel/tinker: ^2.8`, `barryvdh/laravel-dompdf: ^2.0`, `guzzlehttp/guzzle: ^7.2`.
- **Dev dependencies:** `fakerphp/faker: ^1.9.1`, `laravel/pint: ^1.0`, `laravel/sail: ^1.18`, `mockery/mockery: ^1.4.4`, `nunomaduro/collision: ^7.0`, `phpunit/phpunit: ^10.1`, `spatie/laravel-ignition: ^2.0`.
- **Locked counts (`composer.lock`):** 78 production packages, 38 dev packages, `platform: {"php": "^8.1"}`.
- **Key locked versions:**
  - `laravel/framework` `v10.50.0`
  - `laravel/sanctum` `v3.3.3`
  - `barryvdh/laravel-dompdf` `v2.2.0` (`dompdf/dompdf v2.0.8`)
  - `guzzlehttp/guzzle` `7.10.0`
  - `laravel/pint` `v1.27.0` (requires `php: ^8.2.0` — compatible with `8.2.36`)
  - `phpunit/phpunit` `10.5.63`
- **Compatibility verdict:** All 116 locked packages in `composer.lock` are compatible with local **PHP `8.2.36`**. (`composer validate --no-check-publish` passed.)
- **Install status:** `vendor/` directory does **not** exist yet.

### `package.json` & `package-lock.json`
- **Dependencies (`devDependencies` only):** `axios: ^1.6.4` (`1.13.5` locked), `laravel-vite-plugin: ^1.0.0` (`1.3.0` locked), `playwright: ^1.58.2` (`1.58.2` locked), `vite: ^5.0.0` (`5.4.21` locked).
- **Engine constraints:** `vite` (`^18.0.0 || >=20.0.0`), `laravel-vite-plugin` (`^18.0.0 || ^20.0.0 || >=22.0.0`), `playwright` (`>=18`). Fully compatible with `nvm` **Node `v22.23.5`** (`npm 10.9.9`).
- **Install & build status:** `node_modules/` does **not** exist yet. Note that Blade templates (`resources/views/welcome.blade.php` and `resources/views/layouts/panel.blade.php`) currently load `public/assets/css/site.css` directly rather than using `@vite(...)` (`resources/css/app.css` is empty; `resources/js/app.js` only imports `./bootstrap`). Legacy `"name": "maccento v2"` remains in `package-lock.json`.

---

## 4. `.env.example` Audit (No Secrets Exposed)

`.env` does not exist yet. `.env.example` (119 lines) uses placeholders and contains several gaps/defaults that must be adjusted for safe local Mac mini operation:

1. **`APP_KEY` is blank** — must be generated via `php artisan key:generate`.
2. **Database defaults to MySQL** (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=laravel`, `DB_USERNAME=root`, empty password) — unusable out-of-the-box without installing/starting MySQL, unless switching local `.env` to `DB_CONNECTION=sqlite`.
3. **Mail & Inbound IMAP enabled against placeholder hosts:**
   - `MAIL_MAILER=smtp`, `MAIL_HOST=mail.example.com`, `MAIL_PORT=465`
   - `INBOUND_MAIL_ENABLED=true`, `INBOUND_MAIL_PROVIDER=imap`, `INBOUND_MAIL_HOST=mail.example.com`
   - **Recommendation:** Set `MAIL_MAILER=log` and `INBOUND_MAIL_ENABLED=false` locally.
4. **Queue & Storage:** `QUEUE_CONNECTION=database`, `FILESYSTEM_DISK=local`, `MEDIA_DISK=public`, `CACHE_DRIVER=file`, `SESSION_DRIVER=file`, `PAYMENTS_DEMO_MODE=true`.
5. **Env keys read by `config/` / `app/` but omitted from `.env.example`:**
   - `DEMO_MODE` (defaults to `true` in `config/demo.php`)
   - `AI_PROVIDER` (`auto`), `AI_MODEL` (`gpt-4o-mini`), `OPENAI_API_KEY`, `OPENROUTER_API_KEY`, `GEMINI_API_KEY` (falls back to `StubAiProvider` when keys are blank)
   - `WEB_SEARCH_ENABLED` (`false`), `WEB_SEARCH_PROVIDER` (`tavily`), `WEB_SEARCH_API_KEY`
   - `SENDGRID_INBOUND_WEBHOOK_TOKEN`, `SENDGRID_WEBHOOK_SIGNING_KEY`

---

## 5. Database Migrations, Seeders & Exports

### Migrations (`database/migrations/`)
- **Total files:** `61` migrations (`2014_10_12_000000` through `2026_04_05_210000_add_web_search_settings_to_api_integration_settings_table.php`).
- **SQLite compatibility:** No raw MySQL `enum()`, `MODIFY`, `CHANGE`, or `FULLTEXT` statements were found in migrations. Two foreign-key drop migrations (`2026_03_07_000005` and `2026_03_08_000002`) explicitly branch on `sqlite` vs MySQL; `dropColumn` is used in several `down()` methods (relevant only on rollbacks).
- **Empty `database/` state:** No `database/database.sqlite` file exists yet.

### Seeders (`database/seeders/`)
- `DatabaseSeeder.php` calls `SalesDemoSeeder::class`.
- `SalesDemoSeeder.php` creates demo accounts matching `config/demo.php` (`admin@dynamic.com`, `client@dynamic.com`, `photographer@dynamic.com`, `editor@dynamic.com` + `@dynamic-demo.test` clients).
- Legacy seeders (`CleanDemoSeeder.php`, `DemoDataSeeder.php`, `HeavyDemoSeeder.php`) still use `@example.test` emails and are not invoked by `DatabaseSeeder`.

### Database Export (`database_exports/`)
- File: `database_exports/dynamic_real_estate_media_demo_2026-04-05_14-03-54.sql` (`101,855` bytes, MySQL dump generated by `export_demo_sql.php`).
- **Format:** MySQL-specific DDL (`ENGINE=InnoDB`, `AUTO_INCREMENT`, `bigint(20) unsigned`, `SET FOREIGN_KEY_CHECKS=0`). Cannot be imported directly into SQLite without conversion.
- **Schema drift warning:** Its `migrations` table only records **60** migrations (through `2026_04_05_121500_add_address_to_clients_table`). Migration #61 (`2026_04_05_210000_add_web_search_settings_to_api_integration_settings_table`) is **missing** from this SQL dump, so importing this dump into MySQL requires running `php artisan migrate` afterward.

---

## 6. `.cpanel.yml` & Maccento Legacy References

### `.cpanel.yml` Inspection (DO NOT EXECUTE)
`.cpanel.yml` contains hardcoded cPanel shared-hosting paths and commands specific to a different account/project:
- `APPPATH=/home/cotp5210/repositories/maccento`
- `PUBLICPATH=/home/cotp5210/public_html`
- Uses `rsync --delete`, rewrites `public/index.php` via `sed` to point to `/home/cotp5210/repositories/maccento/...`, runs `/usr/local/bin/ea-php83 /opt/cpanel/composer/bin/composer`, executes `artisan migrate --force`, and writes `deploy.json` with `"app":"maccento"`.
- **Action:** Keep untouched and never execute locally or in a new deployment target.

### Other Residual `Maccento` References Found
- `app/Http/Controllers/DashboardController.php` (lines 815, 1717, 1871, 3422, 5300, 5302, 7886, 7910, 8843, 8925): hardcodes `'Maccento Real Estate Media'`, `'info@maccento.ca'`, `'@maccento.local'`, `'Maccento@...'` fallback passwords, `'MACCENTO PREVIEW'` watermark fallback text, and `'Maccento Pipeline Snapshot'` / `'Maccento Follow-up Digest'` email subjects.
- `tools/supervisor/laravel-worker.conf.example` (`/var/www/maccento`, `maccento-queue-worker`).
- `tools/verify_invoice_pdf_flow.php`, `tools/generate_client_pdf*.php`, `tools/generate_crm_manual_pdf.mjs`.
- `public/assets/css/site.css` (`.why-maccento` CSS class) and `package-lock.json` (`"name": "maccento v2"`).

---

## 7. Storage & Public Directory Structure

- **Present directories:** `storage/app/public`, `storage/framework/cache/data`, `storage/framework/sessions`, `storage/framework/testing`, `storage/logs`, `bootstrap/cache` (all `drwxr-xr-x`).
- **Missing directory:** `storage/framework/views` does **not** exist yet (it is gitignored; must be created before rendering Blade views or running tests).
- **Missing symlink:** `public/storage` symlink does **not** exist yet (`MEDIA_DISK=public` requires `php artisan storage:link`).
- **Public assets:** `public/assets/` (`branding/`, `css/site.css`, `flags/`, `media/`) is present and includes `Logo_w.webp` and `watermark.png` referenced in `.env.example`. `public/favicon.ico` is `0` bytes (`public/assets/media/favicon.ico` is `4,286` bytes).

---

## 8. Tests, QA Scripts & Tooling

- **PHPUnit (`phpunit.xml`):**
  - 16 Feature test files (`tests/Feature/`) + 2 Unit test files (`tests/Unit/`).
  - **Critical finding:** `<env name="DB_CONNECTION" value="sqlite"/>` and `<env name="DB_DATABASE" value=":memory:"/>` are **commented out** in `phpunit.xml`. Running `php artisan test` with a MySQL `.env` will fail (without MySQL) or wipe/migrate the configured MySQL database via `RefreshDatabase`.
  - **Critical finding (broken route wiring):** `tests/Feature/SendGridInboundParseWebhookTest.php` posts to `/api/webhooks/sendgrid/inbound` and `/webhooks/sendgrid/inbound`. Neither `routes/api.php` nor `routes/web.php` registers `SendGridInboundController` or `SendGridWebhookController`, even though both controllers exist under `app/Http/Controllers/Api/`.
- **QA & Utility Scripts:**
  - `qa-batch-1.json`, `qa-device-matrix-quick.json`, `qa-device-matrix.json`: Playwright browser matrix outputs targeting `http://127.0.0.1:8099/`.
  - `audit_patch.py`: one-off historical patch script at repo root (already applied or superseded; do not run blindly).
  - `export_demo_sql.php`, `tools/mysql_dump.php`, `tools/sqlite_to_mysql.php`, `tools/sync_sqlite_to_mysql.php`, `tools/cleanup_test_data.php`, `tools/verify_invoice_pdf_flow.php`, `tools/generate_crm_manual_pdf.mjs`.
- **Scheduled Tasks (`app/Console/Kernel.php`):** Schedules `invoices:unpaid-reminders`, `invoices:send-due-reminders`, `system:db-backup --prune --respect-settings` (every 15 min), `system:health-check --notify` (hourly), `projects:task-reminders --notify`, `system:prune-data`, and `inbound:pull` (every minute — fails without `ext-imap`).

---

## 9. Blockers & Requirements for Local Mac mini Development

### Blockers / Risks Before Running Locally
1. **No MySQL/MariaDB server running locally:** Default `.env.example` requires MySQL on `127.0.0.1:3306`. Local dev must either use **SQLite** (quickest, zero external service) or install **MySQL 8 / MariaDB** via Homebrew (or start Docker) if testing MySQL-specific behavior or importing `database_exports/*.sql`.
2. **Missing PHP `vendor/` and Node `node_modules/`:** Fresh clone has neither installed.
3. **Missing `.env` and `APP_KEY`:** Application cannot boot until `.env` exists and `APP_KEY` is generated.
4. **Missing `storage/framework/views` and `public/storage` symlink:** Blade compilation and public media delivery require both.
5. **Node/NPM not on default non-interactive `PATH`:** Must load `nvm` (e.g. `nvm use 22`) before running `npm` / Playwright scripts.
6. **Test suite blockers:** `phpunit.xml` has SQLite `:memory:` commented out, and `SendGridInboundParseWebhookTest` expects webhook routes not currently registered in `routes/api.php` / `routes/web.php`.
7. **Missing `ext-imap`:** `inbound:pull` scheduler command cannot run locally unless `php-imap` is compiled/installed (safe to disable via `INBOUND_MAIL_ENABLED=false`).

### Recommended Next Steps (Phase 2)
1. Install Composer dependencies (`composer install`) and Node dependencies (`nvm use 22 && npm ci`).
2. Create local `.env` from `.env.example`, generate `APP_KEY`, and set safe local overrides (`DB_CONNECTION=sqlite`, `MAIL_MAILER=log`, `INBOUND_MAIL_ENABLED=false`, `QUEUE_CONNECTION=sync`).
3. Create `storage/framework/views`, create `database/database.sqlite`, and run `php artisan storage:link`.
4. Run `php artisan migrate --seed` (for local SQLite dev) or install MySQL via Homebrew if you want to import `database_exports/dynamic_real_estate_media_demo_2026-04-05_14-03-54.sql` + run `php artisan migrate` for migration #61.
5. Run `php artisan test` with `DB_CONNECTION=sqlite DB_DATABASE=:memory:` (or inspect/uncomment `phpunit.xml` in Phase 2) and investigate the missing SendGrid webhook routes and legacy `Maccento` strings in `DashboardController.php`.
