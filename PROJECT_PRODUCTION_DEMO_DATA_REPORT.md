# Project Production Demo Data Report — Dynamic Real Estate Media

**Production URL:** `https://media.ddgbd.com`  
**Demo Mode Flag:** `APP_DEMO_MODE=true`  
**Date:** 2026-12-21

---

## 1. Seeded Record Counts (Verified Directly in MariaDB)

| Module / Table | Verified Row Count | Coverage & Relationships |
|---|---:|---|
| `users` | `4` | Admin, Client, Photographer, Editor (credentials preserved from `config/demo.php`) |
| `clients` | `5` | Primary linked portal client (`active`), `vip`, repeat `active`, `pending`, `blocked` |
| `lead_profiles` | `5` | `new`, `contacted`, `qualified`, `won`, `lost` |
| `conversations` | `5` | `website_widget` & `package_builder` channels |
| `messages` | `10` | Multi-turn AI chat conversations linked to leads |
| `follow_ups` | `5` | Pending, overdue, and completed follow-ups assigned to Admin |
| `website_form_submissions` | `5` | `new`, `reviewed`, `qualified`, `won`, `lost` |
| `quote_builds` | `5` | `Q-DYNAMIC-DEMO-0001`..`0005` (`reviewed`, `contacted`, `booked`, `new`, `lost`), strict client isolation |
| `client_projects` | `4` | `accepted`, `shooting`, `editing`, `complete` linked to clients, leads, quotes |
| `client_project_assignments` | `8` | Photographer & Editor assigned to all 4 production projects |
| `project_tasks` | `5` | `open`, `in_progress`, `blocked`, `done` assigned to Photographer & Editor |
| `booking_requests` | `5` | `new`, `proposed`, `confirmed`, `rescheduled`, `closed` |
| `client_service_requests` | `4` | `new`, `accepted`, `in_progress`, `completed` |
| `client_invoices` | `6` | `sent`, `partial`, `paid`, `draft`, `overdue` |
| `client_invoice_payments` | `3` | Simulated demo Stripe payment records (`mode: demo`) linked to partial & paid invoices |
| `client_project_media` | `13` | 10 `.webp` property photos (`raw` & `edited`), 2 `raw_zip` archives, 1 `final_zip` delivery |
| `client_project_comments` | `7` | Multi-role discussions including client instructions and editor revision notes |
| `client_messages` | `8` | Project-linked Admin ↔ Client threads |
| `user_messages` | `6` | Internal team chats (Admin ↔ Photographer, Admin ↔ Editor, Photographer ↔ Editor, Client ↔ Admin) |
| `email_drafts` | `2` | Client portal welcome & proof gallery drafts |
| `email_logs` | `3` | Sent & delivered demo email logs |
| `inbound_emails` | `3` | Linked client replies |
| `panel_notifications` | `9` | Role-targeted notifications across Admin, Client, Photographer, and Editor |

---

## 2. Demo Media Files Deployed (`storage/app/public/demo-media/`)

- `12-aurora-tower-skyline-collection/`: `aurora-skyline-drone-raw.webp`, `aurora-penthouse-raw.webp`, `aurora-tower-raw-footage.zip`
- `240-crescent-harbor-loft-reveal/`: `crescent-loft-raw.webp`, `crescent-loft-final.webp`, `crescent-terrace-final.webp`, `crescent-harbor-final-delivery.zip`
- `45-kingsley-wharf-signature-launch/`: `kingsley-exterior-raw.webp`, `kingsley-living-proof.webp`
- `88-bellevue-heights-estate-premiere/`: `bellevue-estate-raw.webp`, `bellevue-salon-edited.webp`, `bellevue-aerial-edited.webp`, `bellevue-raw-capture.zip`
