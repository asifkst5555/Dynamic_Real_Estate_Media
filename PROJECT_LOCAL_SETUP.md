# Project Local Setup — Dynamic Real Estate Media

**Phase:** Phase 2 — Safe Local Development Setup (Mac mini M4)  
**Repository Path:** `/Users/macminim4/Projects/Dynamic_Real_Estate_Media`  
**Branch / Commit:** `main` @ `83cfbd7`  

---

## 1. Verified Environment Versions

| Tool / Component | Version / Status | Source |
|---|---|---|
| **PHP CLI** | `8.2.36` (NTS, Zend OPcache) | `/opt/homebrew/bin/php` (`php@8.2`) |
| **Composer** | `2.11.3` | `/opt/homebrew/bin/composer` |
| **Node.js** | `v22.23.5` (via `nvm`) | `/Users/macminim4/.nvm/versions/node/v22.23.5/bin/node` |
| **NPM** | `10.9.9` (via `nvm`) | `/Users/macminim4/.nvm/versions/node/v22.23.5/bin/npm` |
| **Laravel Framework** | `10.50.0` | `composer.lock` (`php artisan --version`) |
| **Vite** | `5.4.21` | `package-lock.json` |
| **Database (Local)** | SQLite `3.54.1` (`pdo_sqlite`) | `/Users/macminim4/Projects/Dynamic_Real_Estate_Media/database/database.sqlite` |
| **PHP Extensions Active** | `gd`, `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `zip`, `exif`, `intl`, `mbstring`, `openssl`, `curl`, `bcmath`, `pcntl`, `xml` | `php -m` |
| **PHP Extensions Unavailable** | `imagick` (falls back to `gd`), `imap` (disabled via `INBOUND_MAIL_ENABLED=false`) | `php -r 'extension_loaded(...)'` |

---

## 2. Exact Setup Commands Executed

### Step 1 & 2 — Dependencies (No Lockfile Upgrades)
```zsh
composer install --no-interaction
export NVM_DIR="$HOME/.nvm" && . "$NVM_DIR/nvm.sh" && nvm use 22
npm ci
```
- **Composer result:** Installed 116 locked packages (`78` production + `38` dev) into `vendor/`.
  - *Note:* The initial `post-autoload-dump` (`@php artisan package:discover --ansi`) exited with code `1` before `.env` existed because `PullInboundEmails::isEnabled()` queries the database during Artisan console registration, defaulting to `mysql`/`forge`. After `.env` was created, `php artisan package:discover --ansi` succeeded cleanly.
- **NPM result:** Installed 40 packages into `node_modules/` cleanly.

### Step 3 — Local Environment & SQLite Database
```zsh
mkdir -p storage/framework/views
touch database/database.sqlite
cp .env.example .env
```

`.env` was configured with:
```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=/Users/macminim4/Projects/Dynamic_Real_Estate_Media/database/database.sqlite

MAIL_MAILER=log
INBOUND_MAIL_ENABLED=false
QUEUE_CONNECTION=sync
CACHE_DRIVER=file
SESSION_DRIVER=file
```
- **Important `.env.example` fix applied in local `.env`:** Four unquoted values containing spaces in `.env.example` (`COMPANY_PHONE`, `COMPANY_ADDRESS`, `COMPANY_SERVICE_AREA`, `COMPANY_SUPPORT_NAME`) caused `vlucas/phpdotenv` to fail parsing. All spaced values were quoted in local `.env` (without modifying `.env.example`).

### Step 4 — Laravel Initialization & Migrations
```zsh
php artisan package:discover --ansi
php artisan key:generate --ansi
php artisan storage:link --ansi
php artisan migrate --no-interaction
php artisan migrate:status
```
- `public/storage` symlink connected to `storage/app/public`.
- All **61 migrations** executed cleanly (`[1] Ran`) against `database/database.sqlite`.

### Step 5 — Safe Demo Data Seeding
Inspected `DatabaseSeeder.php` and `SalesDemoSeeder.php` before running:
- `DatabaseSeeder` invokes `SalesDemoSeeder` only.
- `SalesDemoSeeder` uses idempotent `updateOrCreate` / `firstOrNew`, writes synthetic SVG media under `storage/app/public/demo-media/`, and creates only local demo accounts/records.

```zsh
php artisan db:seed --no-interaction
```

#### Seeded Local Demo Credentials (`SalesDemoSeeder` & `config/demo.php`)
| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@dynamic.com` | `admin@1234` |
| **Client** | `client@dynamic.com` | `client@1234` |
| **Photographer** | `photographer@dynamic.com` | `photographer@1234` |
| **Editor** | `editor@dynamic.com` | `editor@1234` |

### Step 6 — Frontend Build
```zsh
export NVM_DIR="$HOME/.nvm" && . "$NVM_DIR/nvm.sh" && nvm use 22
npm run build
```
- Built cleanly in `242ms` (`53` modules transformed):
  - `public/build/manifest.json` (`292` bytes)
  - `public/build/assets/app-CKl8NZMC.js` (`36,689` bytes)
  - `public/build/assets/app-l0sNRNKZ.js` (`1` byte)

---

## 3. Running Locally

### Port Note (`8000` vs `8001`)
On this Mac mini, `127.0.0.1:8000` is currently occupied by `com.docker` (PID `3466`), which prevents `php artisan serve --host=127.0.0.1 --port=8000` from binding (`Address already in use`).

- **Live local server started on port `8001`:**
  ```zsh
  php artisan serve --host=127.0.0.1 --port=8001
  ```
- **Local Access URL:** `http://127.0.0.1:8001` (or free port `8000` by stopping the service holding `:8000` and running `php artisan serve --host=127.0.0.1 --port=8000`).
- **Running the isolated test suite:**
  ```zsh
  DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test
  ```
