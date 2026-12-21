# Project Production Security Report — Dynamic Real Estate Media

**Production URL:** `https://media.ddgbd.com`  
**Date:** 2026-12-21

---

## 1. Infrastructure & Environment Security Checks

| Check | Expected | Observed on `https://media.ddgbd.com` | Status |
|---|---|---|---|
| HTTPS / TLS | Active HTTPS (`HTTP/2 200`) | `HTTP/2 200` + `upgrade-insecure-requests` | Pass |
| Session Cookies | `Secure; HttpOnly; SameSite=Lax` | Verified in response headers | Pass |
| `.env` Outside Public Root | Stored in `/home/u776743488/media_ddgbd_app/.env` (`0600`) | Verified (`/.env` returns `403`) | Pass |
| `.git` Exposure | Blocked from HTTP access | `/.git/config` returns `403` | Pass |
| `config.txt` Exposure | Not deployed / not in GitHub | `/config.txt` returns `404` | Pass |
| `APP_DEBUG=false` | No stack traces on 404/error | `/nonexistent-route-qa-check` returns `404` with zero stack trace or DB info | Pass |
| Database Backups | Stored outside `public_html` | Stored in `/home/u776743488/media_ddgbd_backups/` | Pass |

---

## 2. Application Authentication, RBAC & Demo Mode Controls

- **CSRF & Rate Limiting:** `POST /login` and `POST /login/demo` enforce `@csrf`, `throttle:login` (`10/min`), server-side role whitelist (`admin,client,photographer,editor`), session regeneration, and named-route redirects (no open redirects).
- **Demo Mode Hardening (`APP_DEMO_MODE=true`):**
  - API/SMTP/S3/payment integration credentials are masked and saving is blocked (`admin.api-integrations.update`).
  - Database backup settings updates, live backup exports/downloads, and backup restore/upload-restore actions are blocked.
  - Protected demo user accounts and linked demo client profiles cannot be edited, anonymized, or deleted.
- **Role-Based Access Control (Verified Live):**
  - Photographer accesses `/admin/projects`, `/admin/media-delivery`, `/admin/messages` (`200`), and receives `403` on `/admin/leads`.
  - Editor accesses `/admin/media-delivery`, `/admin/projects`, `/admin/messages` (`200`), and receives `403` on `/admin/invoices`.
  - Client sees only own records (`45 Kingsley Wharf`) on `/user/dashboard`, does not see other clients' records (`88 Bellevue Heights`), and can download paid final ZIPs (`200`).
- **GitHub Hygiene:** `config.txt`, `.env`, `.sqlite`, and `.sql` files are excluded via `.gitignore` and absent from commit `12d48a4`.
