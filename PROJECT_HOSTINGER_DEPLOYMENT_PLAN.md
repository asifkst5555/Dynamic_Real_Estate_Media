# Project Hostinger Deployment Plan — Dynamic Real Estate Media

**Status:** Ready for owner approval (NOT deployed yet)  
**Target Stack:** Hostinger Cloud/Shared Hosting (PHP `>= 8.2`, MySQL/MariaDB, HTTPS, `/public` Document Root)

---

## 1. Pre-Deployment Checklist & Rules

- **Do NOT transfer `database/database.sqlite` to production.**
- **Do NOT import `database_exports/dynamic_real_estate_media_demo_2026-04-05_14-03-54.sql` as final DB** (it only includes 60 of 61 migrations).
- **Do NOT deploy local `.env` credentials.** Create a fresh production `.env` on Hostinger.
- Build frontend assets (`npm run build`) before upload or via deployment pipeline so `public/build/` is present.

---

## 2. Production Environment Configuration (`.env`)

```dotenv
APP_NAME="Dynamic Real Estate Media"
APP_ENV=production
APP_KEY=base64:GENERATE_ON_SERVER
APP_DEBUG=false
APP_URL=https://your-production-domain.com
APP_DEMO_MODE=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_hostinger_mysql_db
DB_USERNAME=your_hostinger_mysql_user
DB_PASSWORD="your_strong_mysql_password"

CACHE_DRIVER=file
QUEUE_CONNECTION=database
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

FILESYSTEM_DISK=local
MEDIA_DISK=public
PAYMENTS_DEMO_MODE=true

MAIL_MAILER=smtp
INBOUND_MAIL_ENABLED=false
```

*(Quote any `.env` values containing spaces, such as `COMPANY_PHONE`, `COMPANY_ADDRESS`, `COMPANY_SERVICE_AREA`, `COMPANY_SUPPORT_NAME`.)*

---

## 3. Hostinger Server Directory & Document Root Setup

1. Place the Laravel repository outside `public_html` (for example `/home/<user>/apps/Dynamic_Real_Estate_Media`), OR point the domain's document root directly to `<project_root>/public` via Hostinger hPanel -> Domains / Advanced -> Document Root (recommended).
2. If Hostinger requires `public_html` as document root, symlink or map `public_html` cleanly to `<project_root>/public` and keep `.env`, `app/`, `storage/`, `vendor/` strictly non-public.
3. Force **HTTPS** (SSL certificate active + HTTPS redirect enabled in Hostinger hPanel).
4. Ensure writable permissions (`775` or `755` owned by account user) on:
   - `storage/` (including `storage/app/public`, `storage/framework/{cache,sessions,views}`, `storage/logs`)
   - `bootstrap/cache/`

---

## 4. Clean MySQL Installation & Demo Seeding Sequence

Run inside `<project_root>` on Hostinger SSH:

```bash
# 1. Install PHP production dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Generate key (if not yet set in .env)
php artisan key:generate --force

# 3. Create public storage symlink for demo & uploaded media
php artisan storage:link

# 4. Run all 61 verified migrations on clean Hostinger MySQL database
php artisan migrate --force
php artisan migrate:status

# 5. Seed the curated 4 demo roles & interconnected CRM data (idempotent)
php artisan db:seed --force

# 6. Cache configuration, routes, and views for production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

*(Ensure `public/assets/` and `public/build/` are deployed cleanly alongside the codebase.)*

---

## 5. Post-Deployment Smoke Verification

1. Visit `https://your-production-domain.com/login` (desktop & mobile).
2. Verify HTTPS lock and zero mixed-content errors.
3. Click each of the 4 demo cards (`Explore as Admin`, `Explore as Client`, `Explore as Photographer`, `Explore as Editor`) and verify redirection and seeded records:
   - Admin -> `/admin/dashboard`
   - Client -> `/user/dashboard`
   - Photographer -> `/admin/projects`
   - Editor -> `/admin/media-delivery`
4. Confirm Demo Mode protections block API integration credential edits and backup/restore actions.
5. Verify Client media preview and paid ZIP download (`/user/deliveries`).

---

## 6. Ongoing Demo Maintenance & Refresh

After prospective client demonstrations, refresh only demo records without touching real customer data or production configuration:

```bash
php artisan demo:reset
```

To disable public demo login later in production, set `APP_DEMO_MODE=false` in `.env` and run `php artisan config:cache`.

---

## 7. Backup & Rollback Plan

1. **Before cutover / updates:** Take a full MySQL snapshot (`mysqldump` or `php artisan system:db-backup --force`) and archive `.env` + `storage/app/public/`.
2. **Rollback trigger:** Any migration failure, 500 error, or broken asset on smoke test.
3. **Rollback steps:**
   - Restore previous code release directory.
   - Restore pre-deploy MySQL backup if schema changed.
   - Run `php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan config:cache`.
