# Project Responsive UI Report — Dynamic Real Estate Media

**Date:** 2026-12-21  
**Tested URL:** `http://127.0.0.1:8001/login`  
**Tool:** Playwright (`chromium_headless_shell-1248`)

---

## 1. Layout & Styling Architecture

- **Files:** `resources/views/login.blade.php`, `public/assets/css/site.css`
- **Desktop (`>= 961px`):**
  - Viewport-aware two-column grid (`.auth-wrap-signin`, `min-height: calc(100dvh - 2 * padding)`).
  - Left column: Branded portal header, Back to Website link, compact 2-column email/password form, 2×2 Interactive Demo Mode grid (Admin, Client, Photographer, Editor), and footer links.
  - Right column: Full-height responsive real estate showcase (`assets/media/package-3.webp`, `object-fit: cover`) with dark gradient overlay and "See Pricing" CTA.
  - Compact laptop height media query (`@media (max-height: 790px) and (min-width: 961px)`) ensures `1366 × 768` and `1024 × 768` fit cleanly inside `768px` viewport height with zero vertical scrolling.
- **Tablet (`768px`–`960px`):**
  - Single-column layout (`grid-template-columns: 1fr`), preserving the 2×2 demo card grid and responsive showcase banner below.
- **Mobile (`<= 640px`):**
  - Compact single-column layout for form fields and demo cards (`grid-template-columns: 1fr`), `16px` input font size (prevents mobile browser auto-zoom), full-width buttons, zero horizontal overflow.
- **Accessibility & Keyboard Navigation:**
  - Explicit `<label for="...">` associations, `autocomplete` attributes, `role="status"` / `role="alert"` alerts, `:focus-visible` red outline rings, native `<button type="submit">` controls inside every demo card, plus safe card-click progressive enhancement that preserves text selection on credentials.

---

## 2. Playwright Viewport Matrix Results

| Viewport | Layout | `scrollWidth / innerWidth` | `scrollHeight / innerHeight` | Horizontal Overflow | Cards Overlap | Image Loaded | Console / Page Errors |
|---|---|---|---|---|---|---|---|
| `1920 × 1080` | 2-col | `1920 / 1920` | `1080 / 1080` | No | No | Yes | 0 / 0 |
| `1440 × 900` | 2-col | `1440 / 1440` | `900 / 900` | No | No | Yes | 0 / 0 |
| `1366 × 768` | 2-col | `1366 / 1366` | `768 / 768` | No | No | Yes | 0 / 0 |
| `1024 × 768` | 2-col | `1024 / 1024` | `768 / 768` | No | No | Yes | 0 / 0 |
| `768 × 1024` | 1-col | `768 / 768` | `1024 / 1024` | No | No | Yes | 0 / 0 |
| `430 × 932` | 1-col | `430 / 430` | `1352 / 932` | No | No | Yes | 0 / 0 |
| `390 × 844` | 1-col | `390 / 390` | `1368 / 844` | No | No | Yes | 0 / 0 |
| `375 × 812` | 1-col | `375 / 375` | `1383 / 812` | No | No | Yes | 0 / 0 |

All form inputs, all 4 demo cards, and all "Explore as ..." buttons measured visible and unclipped across all 8 viewports.
