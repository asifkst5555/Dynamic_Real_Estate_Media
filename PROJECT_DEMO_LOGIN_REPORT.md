# Project Demo Login Report — Dynamic Real Estate Media

**Date:** 2026-12-21  
**Login URL (Local):** `http://127.0.0.1:8001/login`

---

## 1. Implementation Summary

### Routes & Controller
- `GET /login` -> `AuthOtpController@showLogin` (`guest` middleware)
- `POST /login` -> `AuthOtpController@login` (`guest` + `throttle:login` middleware)
- `POST /login/demo` -> `AuthOtpController@demoLogin` (`guest` + `throttle:login` middleware)
- `POST /logout` -> `AuthOtpController@logout` (`auth` middleware)
- `GET /dashboard` -> redirects authenticated users via `DemoAccountProvisioner::targetRouteForRole()`

### Security Controls Verified
1. **CSRF Protection:** All demo role buttons submit standard `<form method="post" action="{{ route('login.demo') }}">` forms with `@csrf`.
2. **Server-Side Role Mapping:** Browser submits only `role` (`admin`, `client`, `photographer`, `editor`), validated strictly against `config('demo.accounts')`. Never accepts arbitrary emails or user IDs.
3. **Environment Gating:** When `APP_DEMO_MODE=false` (`config('demo.enabled') === false`), demo cards are hidden on `/login` and `POST /login/demo` returns `403 Forbidden`.
4. **Rate Limiting:** `RouteServiceProvider` configures `RateLimiter::for('login')` at `10` requests per minute keyed by `demo:<role>|<ip>` (or `<email>|<ip>`). Verified HTTP `429` after 10 attempts in `DemoPlatformTest`.
5. **Session Regeneration & Open Redirect Prevention:** `AuthOtpController::demoLogin()` calls `$request->session()->regenerate()` after `Auth::login($user)` and redirects strictly to named routes resolved by `DemoAccountProvisioner::targetRouteForRole()` (no `intended` or user-supplied redirect URL).
6. **Blocked Client Check:** Both `login()` and `demoLogin()` reject portal login if the linked client status is `blocked`, invalidating the session.

---

## 2. Demo Role Mapping & Verified Redirections

| Role Card | CTA Button | Email | Password | Target Route |
|---|---|---|---|---|
| **Admin** | `Explore as Admin` | `admin@dynamic.com` | `admin@1234` | `admin.dashboard` (`/admin/dashboard`) |
| **Client** | `Explore as Client` | `client@dynamic.com` | `client@1234` | `user.dashboard` (`/user/dashboard`) |
| **Photographer** | `Explore as Photographer` | `photographer@dynamic.com` | `photographer@1234` | `admin.projects.index` (`/admin/projects`) |
| **Editor** | `Explore as Editor` | `editor@dynamic.com` | `editor@1234` | `admin.media-delivery.index` (`/admin/media-delivery`) |

---

## 3. Verification Results

- **PHPUnit (`DemoPlatformTest`, `AuthLoginFeatureTest`):**
  - Demo cards visible when enabled, hidden when disabled, `POST /login/demo` returns `403` when disabled.
  - All 4 demo roles authenticate and redirect to exact target routes.
  - Invalid role (`superadmin`) rejected with validation error; 11th request within 1 minute returns `429`.
  - Standard email/password login continues working when `APP_DEMO_MODE=false`.
- **Playwright Browser Verification (`http://127.0.0.1:8001/login`):**
  - Clicked each of the 4 `Explore as ...` buttons in headless Chromium (`1440 × 900`), confirmed redirect URL, `DEMO` indicator in panel sidebar, zero HTTP `>= 400` responses, and clean logout back to `/`.
