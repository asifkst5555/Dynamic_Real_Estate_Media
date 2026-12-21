# Project Role Access Report — Dynamic Real Estate Media

**Date:** 2026-12-21  
**Middleware:** `RoleMiddleware` (`role:...`), `ClientPortalAccessMiddleware` (`portal.client`), `VerifyCsrfToken`, `Authenticate`

---

## 1. Role Access Matrix

| Area / Route Group | Owner / Admin | Manager | Photographer | Editor | Client |
|---|---|---|---|---|---|
| `admin.dashboard` | `200` | `200` (Manager Mode) | `200` | `200` | `403` |
| `admin.projects.index` | `200` (All) | `200` (All) | `200` (Assigned only) | `200` (Assigned only) | `403` |
| `admin.projects.store` | `200/302` | `200/302` | `403` | `403` | `403` |
| `admin.projects.workspace` | `200` | `200` | `200` if assigned / `403` if unassigned | `200` if assigned / `403` if unassigned | `403` |
| `admin.media-delivery.index` | `200` | `200` | `200` (Assigned only) | `200` (Assigned only) | `403` |
| `admin.projects.media.store` / `raw-zip` / `delivery-zip` | `302` | `302` | `302` (Assigned only) | `302` (Assigned only) | `403` |
| `admin.media-delivery.watermark.*` | `200` | `200` | `403` | `403` | `403` |
| `admin.messages.index` | `200` (Clients + Team) | `200` (Team) | `200` (Team) | `200` (Team) | `403` |
| `admin.clients.*` / `admin.leads.*` / `admin.quotes.*` / `admin.invoices.*` / `admin.emails.*` | `200` | `200` | `403` | `403` | `403` |
| `admin.users.*` / `admin.clients.store` / `admin.clients.delete` / `admin.projects.delete` | `200` | `403` | `403` | `403` | `403` |
| `user.dashboard` & Client Portal (`user.*`) | `403` | `403` | `403` | `403` | `200` (Own records only; `403` on other clients) |

---

## 2. Production-Safe Demo Mode Protections (`APP_DEMO_MODE=true`)

- **API Integrations (`admin.api-integrations.update`, `api-integrations-form.blade.php`):** Secret keys, passwords, and webhook secrets are masked in the UI and saving changes is blocked with validation errors.
- **Database Backup & Restore (`admin.system-health.backup-*`, `backup-restore.blade.php`):** Backup settings updates, live backup runs/downloads, backup file downloads, backup restore, and upload-and-restore are disabled in UI and blocked server-side.
- **Protected Demo Accounts (`User::isProtectedDemoUser()`, `Client::isProtectedDemoClient()`):** Demo user credentials/roles cannot be modified or deleted (`admin.users.update`, `admin.users.delete`), and protected demo clients cannot be edited, anonymized, or deleted (`admin.clients.update`, `admin.clients.delete`, `admin.clients.anonymize`).
- **Client Data Isolation:** Verified in `DemoPlatformTest` that `client@dynamic.com` receives `403 Forbidden` when requesting another client's project, quote, or invoice, and receives `403 Forbidden` when downloading unpaid project media/ZIPs while unlocking paid project media/ZIPs.
