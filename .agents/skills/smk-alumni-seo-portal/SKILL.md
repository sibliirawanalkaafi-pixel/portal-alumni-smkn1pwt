---
name: smk-alumni-seo-portal
description: >
  Architecture, privacy, and programmatic SEO guardrail skill for building the
  SMK Graduation Portal, Student Portfolio Logbook, HRD Verification, and
  SEO Alumni Showcase on Laravel 13 + Blade SSR + MySQL 8 (Windows/Apache).
  Use this skill whenever designing, coding, reviewing, or testing any feature
  related to student/alumni profiles, graduation records, SKL PDF/QR
  verification, portfolio logbooks, sitemap/JSON-LD SEO, or UU PDP visibility
  controls in this project—even for seemingly small controller or Blade edits.
---

# SMK Alumni SEO & Graduation Portal Guardrails

Build and maintain a **modular monolith** in **Laravel 13 + Blade SSR + Tailwind + Alpine.js + MySQL 8.0** that keeps student graduation records immutable, enforces strict UU PDP privacy boundaries, and produces search-engine-ready alumni/portfolio pages without over-engineering.

## 1. Non-Negotiable Architecture Rules

### Stack & Windows/Apache Compatibility
- **Use Laravel 13.x (PHP 8.3+)** — never target Laravel 11 (EOL March 2026).
- **Render all public pages via Blade SSR.** Never convert `/alumni/*`, `/karya/*`, or directory hubs into client-side SPAs (React/Vue/Inertia), because search crawlers must receive complete HTML, `<meta>` tags, and JSON-LD in the initial response.
- **Keep v1 daemon-free for Windows + Apache (Laragon/XAMPP):**
  - Run `intervention/image` v3 (GD driver) WebP conversion (`max-width 1200px` + `400px` thumb, max upload ≤ 3MB) synchronously inside the upload action.
  - Cache `sitemap.xml` for 6 hours (`Cache::remember`) and call `Cache::forget` via observers/actions whenever portfolio approval or profile visibility changes. Do not require Linux `supervisor` workers for core flows.
  - Store sensitive files (original certificates, headmaster signature/stamp, CSV imports) on the `private` (`local`) disk and stream only through authorized controller routes. Public gallery images go on the `public` disk.

### Trust Boundary Separation (Privacy & UU PDP)
Treat **Public SEO**, **HRD Verification**, and **Private Gate/Portal** as strictly isolated zones:

| Zone | Routes | Robots & Cache Headers | Allowed Data |
|---|---|---|---|
| **Public SEO** | `/`, `/alumni`, `/alumni/{slug}`, `/karya/{slug}`, `/angkatan/{tahun}`, `/jurusan/{slug}`, `/keahlian/{slug}` | `index, follow` only when quality gate passes; otherwise `noindex` | Strict DTO/ViewModel only: name, slug, major, cohort, bio, approved works, verified skill tags/cert titles, career status |
| **HRD Verify** | `/verify/{verification_code}` | **ALWAYS** `X-Robots-Tag: noindex, nofollow`, `no-store, private`; rate-limit 30/min | ULID token only; displays name, major, graduation year, pass status, SKL number, verified cert names—zero PII |
| **Private** | `/cek-kelulusan`, `/skl/download`, `/portal/*`, `/admin/*` | **ALWAYS** `X-Robots-Tag: noindex, nofollow`, `no-store, private` | Auth / NISN + 6-digit PIN + DOB (rate-limited 5 attempts / 15 min) |

**NEVER expose** `nisn`, `birth_date`, `access_pin_hash`, NIK, home address, phone number, or raw numeric report grades in any public Blade view, JSON-LD payload, sitemap, or `/verify/{code}` response.

## 2. Lifecycle & Immutability Rules

### Anti-Cold Start (Class XI–XII → Alumni)
- Students build `portfolio_items` (`project`, `pkl`, `ukk`, `competition`) and upload `certificates` incrementally from grade XI–XII.
- Productive teachers (`teacher` role) can only review and endorse students belonging to their assigned `majors` (`teacher_major` pivot). Enforce this via Policies, returning `403` on cross-major attempts.
- Require students to bind a `personal_email` before graduation—and force a bind-email screen on first post-graduation login if missing—so school email deactivation never locks out alumni.

### Immutable School Record vs. Living Alumni Profile
When `LockGraduationBatchAction` runs:
1. Transition `passed` students from `lifecycle_status = 'active'` to `'graduated'` (`current_grade = 'ALUMNI'`).
2. Generate a non-guessable 26-char ULID `verification_code` and hashed 6-digit `access_pin_hash`.
3. Write `immutable_snapshot` (JSON + SHA-256 integrity hash) and set `locked_at`.
4. Set `is_locked = true` on all `approved` `portfolio_items` and `verified` `certificates`.
5. Block any `UPDATE`/`DELETE` via Model Observer and Policies on locked school records (`403`), while allowing alumni to:
   - Toggle `is_hidden_by_owner` or `visibility` (`public`/`unlisted`/`private`).
   - Update living profile fields (`headline`, `bio_narrative`, `career_status`, `current_company_or_campus`, `external_links`).
   - Add new post-graduation works with `source_type = 'alumni_self'`.

## 3. Programmatic SEO & Anti-Thin Content Rules

Compute `student_profiles.seo_indexable` through a single dedicated action (`RecalculateSeoIndexabilityAction`) whenever profile bio, consent, portfolio approval, or certificate verification changes.

Set `seo_indexable = true` **ONLY WHEN ALL** conditions pass:
1. `visibility === 'public'`
2. `consent_by_guardian === true` (mandatory UU PDP guard for grade XI/XII & alumni opt-in)
3. `bio_narrative` has ≥ 100 words
4. At least 1 `portfolio_item` with `approval_status === 'approved'`, `is_hidden_by_owner === false`, and combined case-study narrative (`problem_statement` + `process_and_role` + `outcome_summary`) ≥ 120 words
5. At least 1 non-empty `teacher_endorsement_note` OR 1 `verified` certificate

### SEO Implementation Checklist
- **Robots & Sitemap consistency:** Never `Disallow: /verify` in `robots.txt`—keep it crawlable so bots read its `X-Robots-Tag: noindex, nofollow` header. Disallow `/admin`, `/portal`, `/cek-kelulusan`, `/skl`.
- **Clean Slugs:** Use `{slug-nama}-{jurusan}-{angkatan}` (with short disambiguation suffix on collisions), never numeric IDs or NISN.
- **Internal Linking Hubs:** Cross-link profiles bidirectionally with `/angkatan/{tahun}`, `/jurusan/{slug}`, `/keahlian/{slug}`, and `/karya/{slug}` so no profile is an orphan page. Mark skill hubs with `<meta name="robots" content="noindex, follow">` if they have < 2 published items.
- **Valid JSON-LD:** Render `ProfilePage` + `Person` + `EducationalOccupationalCredential` on `/alumni/{slug}` and `CreativeWork` + `BreadcrumbList` on `/karya/{slug}`. Always encode with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE` and escape safely.

## 4. Required Automated Tests (Before Any Feature Counts as Done)

Run `php artisan test` (Pest/PHPUnit) verifying all 5 critical invariants:
1. **Cross-Major RBAC:** Teacher from Major A receives `403` approving Major B student work.
2. **Privacy Leak Guard:** `private` profile returns `404`; `unlisted` returns `200` with `noindex, nofollow` and is absent from `/alumni` & `sitemap.xml`; public HTML & JSON-LD never contain `nisn`, `birth_date`, or `skl_number` leak where forbidden.
3. **Immutable Lock:** Alumni receives `403` mutating `is_locked = true` work/certificate, and `200` updating `career_status` or adding `alumni_self` work.
4. **Graduation Gate & PDF:** `/cek-kelulusan` blocks before `published_at`, throttles > 5 bad attempts (`429`), and streams valid `application/pdf` with QR SVG pointing to `/verify/{code}`.
5. **SEO Quality Gate:** Incomplete `public` profile stays `seo_indexable = false` (`noindex, follow`, omitted from sitemap); complete profile emits valid decodable JSON-LD.
