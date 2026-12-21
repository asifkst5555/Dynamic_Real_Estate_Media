# Project Production Deployment Report — Dynamic Real Estate Media

**Deployment Status:** Live & Verified  
**Production Domain:** `https://media.ddgbd.com`  
**GitHub Repository:** `git@github.com:asifkst5555/Dynamic_Real_Estate_Media.git` (`main`)  
**GitHub Release Commit Hash:** `12d48a4` (`12d48a45d243935fc310811c4690f0dbead51404`)  
**Date:** 2026-12-21

---

## 1. Hostinger Server Environment

| Component | Verified Value |
|---|---|
| **Runtime PHP (Web & CLI)** | `PHP 8.3.38` (Zend OPcache enabled) |
| **PHP Extensions Loaded** | `pdo_mysql`, `mysqli`, `gd`, `imagick`, `imap`, `zip`, `intl`, `mbstring`, `openssl`, `curl`, `bcmath`, `exif`, `fileinfo` |
| **Database Engine** | `12.3.4-MariaDB-log` (`u776743488_media`) |
| **Composer Version** | `2.9.8` |
| **Application Source Root (Private)** | `/home/u776743488/media_ddgbd_app` |
| **Subdomain Document Root (Public)** | `/home/u776743488/domains/ddgbd.com/public_html/media` |
| **Backup Storage (Private)** | `/home/u776743488/media_ddgbd_backups` |
| **Public Storage Symlink** | `public_html/media/storage -> /home/u776743488/media_ddgbd_app/storage/app/public` |

---

## 2. Deployment Steps Executed

1. Updated `.gitignore` to exclude `config.txt`, `.env`, backups, SQLite files, and reference binaries; updated `.cpanel.yml` to target `media_ddgbd_app` and `public_html/media`.
2. Verified all 52 PHPUnit tests (`435` assertions) and Vite production build (`npm run build`) locally; pushed release commit `12d48a4` to `origin/main`.
3. Created pre-deployment MariaDB dump (`pre_deploy_u776743488_media_20261221_182750.sql`) outside `public_html` before modifying the database.
4. Cloned `origin/main` into `/home/u776743488/media_ddgbd_app`, uploaded compiled Vite assets (`public/build/`), configured production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://media.ddgbd.com`, `APP_DEMO_MODE=true`, `SESSION_SECURE_COOKIE=true`, `PAYMENTS_DEMO_MODE=true`), and generated `APP_KEY`.
5. Installed production Composer dependencies (`--no-dev --optimize-autoloader`), executed `php artisan package:discover --ansi`, ran all 61 migrations (`php artisan migrate --force`), and ran idempotent modular seeders (`php artisan db:seed --force` twice).
6. Published `public/` assets, `index.php` (pointing to `media_ddgbd_app` with `$app->usePublicPath(__DIR__)`), `.htaccess`, and `storage` symlink to `/home/u776743488/domains/ddgbd.com/public_html/media`.
7. Built production caches (`config:cache`, `route:cache`, `view:cache`) and created post-deployment MariaDB backup (`post_deploy_u776743488_media_20261221_124941.sql`).

---

## 3. SSL, Domain & Media Verification

- **HTTPS / SSL:** `https://media.ddgbd.com` and `https://media.ddgbd.com/login` return `HTTP/2 200` with `content-security-policy: upgrade-insecure-requests` and `Secure; HttpOnly; SameSite=Lax` session cookies.
- **Public & Demo Media Assets:** `public/assets/`, `public/build/`, `public/assets/media/login-villa-bg.webp`, `public/assets/branding/Logo_w.webp`, and 13 seeded files under `storage/app/public/demo-media/` (10 `.webp` images + 2 raw `.zip` + 1 final delivery `.zip`) are deployed and verified accessible via authenticated portal routes.
