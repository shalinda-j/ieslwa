# IESL WA — Deep Project Investigation Report

- **Project:** IESL WA — Institution of Engineers, Sri Lanka (Western Australia Chapter) website & management system
- **Live domain:** https://ieslwa.org (from `.env` `APP_URL`)
- **Investigation date:** 2026-12-18
- **Code snapshot:** `/Users/user/Development/IESL-2`
- **Snapshot state:** No git repository. The copy looks like a working copy/snapshot of the production deployment on shared hosting (`/home/ieslavhy/public_html` appears in `error_log` traces and in the `public/storage` symlink target). `.env` contains production settings (`APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`, DB `ieslavhy_ieslwa`).

---

## 1. Executive Summary

IESL WA is a **Laravel 12** server-rendered web application (Blade + Tailwind CSS + Alpine.js + Vite) that serves three surfaces in one codebase:

1. **Public website** — home, about, events, news, gallery, newsletters, membership application, sponsors/partners, FAQ, contact, search, dynamic CMS pages.
2. **Admin panel** (`/admin`) — a full back-office for content, members, membership applications, events, sponsors, menus, committee, gallery, contact inbox, email, chatbot, security and issues.
3. **Super-admin console** (`/super-admin`) — separate guard/table for user management, analytics, SMTP/email settings, SEO settings, and site-wide maintenance mode.

**Scale:** 177 PHP files in `app/` (42 models, 64 controllers, 10 middleware, 13 policies, 11 services, 5 enums), 83 migrations, 20 seeders, 20 factories, 174 Blade views, ~180 route declarations, 4 test files.

**Overall health:** The application is **feature-rich and notably security-conscious** — CSP and security headers, HTTPS enforcement, honeypot + IP blocklist + rate limiting + optional reCAPTCHA, upload content sniffing, transactional file replacement, locking + unique identity constraints for the membership flow, signed email-verification links, audit logging.

The main risks are **engineering discipline and consistency**, not missing hardening:

| Severity | Finding (see §7) |
|---|---|
| **Critical** | No version control; deploy backups, `error_log` files and `.env` inside the web root / working copy |
| **Critical** | `membership_number_sequences` table is used by `Member::generateMembershipNumber()` but **no migration or seeder creates it** |
| **Critical** | Fresh `php artisan migrate` will fail — duplicate `create_news` and `create_newsletters` migrations without guards |
| **Critical** | Test suite cannot run (missing `tests/TestCase.php`, `phpunit.xml`, PHPUnit not installed; stale test expectations) |
| **High** | Role-name inconsistency (DB capitalized roles vs lowercase seeder; ~15 ad-hoc case-variant checks; members never assigned the `Member` role) |
| **High** | Maintenance-mode toggle does not invalidate its 1-hour cache (`maintenance_settings`), so changing it can take up to an hour to apply |
| **Medium** | README/docs drift (claims Laravel 11, Bootstrap 5, member portal, CPD, job board, event registration/payment/certificates that do not exist) |
| **Medium** | Legacy static media in `public/` (117 MB) mixed with new `storage/app/public` uploads; `public/storage` symlink is a server-absolute path |
| **Medium** | Background queue configured (`database`) with queued jobs but no worker/scheduler setup in the repo |

---

## 2. Technology Stack (actual vs documented)

| Layer | Actually installed / used | README says |
|---|---|---|
| Framework | `laravel/framework` `^12.0` (composer.json) | Laravel 11.x |
| PHP | `^8.2` required; local CLI is PHP 8.5.8 | PHP 8.2.12 |
| Database | MySQL in production (`mysql`, `ieslavhy_ieslwa`); local SQLite snapshot is stale (45 of 83 migrations applied, last batch March 2026) | MySQL 8.0+ |
| Frontend | Blade templates, Tailwind CSS 3 (`tailwindcss ^3.1`, PostCSS + `tailwind.config.js`), Alpine.js 3 (+ collapse plugin), Swiper 12 bundled via Vite 7 | Bootstrap 5, Alpine.js |
| Build | Vite 7 (`laravel-vite-plugin ^2.0`), built assets in `public/build` | — |
| Auth | Laravel Breeze scaffolding; **two guards**: `web` (users) and `super_admin` (super_admins table) | Breeze + Sanctum |
| Permissions | `spatie/laravel-permission ^6.24` (roles/permissions tables exist) | Spatie Laravel Permission |
| Images | `intervention/image ^3.11` installed, but `ImageOptimizer` uses **Imagick** directly (falls back to unmodified upload if Imagick unavailable) | Intervention Image |
| Chatbot | `openai-php/laravel ^0.18` (OpenAI chat completions) | — |
| Other installed but unused | `filament/filament ^5.2` (no `app/Filament`, no Filament usage), `laravel/pennant ^1.18` (only config file), `laravel/sanctum` (no tokens usage) | Sanctum listed |
| Dev tooling | `laravel/pint`, `phpunit ^11.5` declared in composer.json but **not present in `vendor/`** (dev deps not installed) | — |
| Hosting model | Shared hosting, app root is web root; root `.htaccess` rewrites all requests into `public/`; `public/.htaccess` front controller | — |

**Frontend note:** `package.json` includes both `@tailwindcss/vite ^4.0.0` (Tailwind v4 plugin, unused in `vite.config.js`) and `tailwindcss ^3.1.0` (v3, actually used via PostCSS). This is a leftover and a build-confusion hazard.

---

## 3. Architecture

### 3.1 Layering
- **Controllers** split by surface: `app/Http/Controllers/{Frontend, Admin, SuperAdmin, Api, Auth}` plus top-level `SitemapController`, `LlmsTxtController`, `HealthCheckController`.
- **Form Requests** validate input: `app/Http/Requests/{Frontend, Admin, Auth}`. Frontend requests carry the anti-spam pipeline (regex rules, disposable-email check, spam pattern signals, optional reCAPTCHA, strike/auto-block via `SpamSignals`/`IpBlocklistEntry`).
- **Services** (`app/Services`): `MemberService` (application state machine + approval transaction), `FileReplacement` (transactional upload/stage/rollback), `ImageOptimizer` (Imagick resize/compress/strip), `ChatbotService` (OpenAI + history), `RecaptchaService` (settings + verify), `SeoService` (meta/schema/llms.txt), `MenuService` (cached menu tree + HTML), `SecurityService` (audit logging + dashboard stats), `EmailService` (templates/newsletter), `SessionRevoker`, `SpamSignals`.
- **Enums** (`app/Enums`): `ApplicationStatus` (PENDING_EMAIL_VERIFICATION → PENDING_SECRETARY_APPROVAL → APPROVED/REJECTED/CANCELLED), `MemberStatus`, `EventStatus`, `NewsStatus`, `PartnerApplicationStatus`.
- **Policies** (`app/Policies`, 13): model-level authorization (Member, Event, News, Page, Sponsor, Announcement, Carousel, CommitteeMember, EventCategory, Faq, GalleryAlbum, Issue, Newsletter). `Gate::before` in `AppServiceProvider` grants everything to Super Admins.
- **Support** (`app/Support`): `AdministrativeRole` (case-insensitive admin/super-admin role normalization), `RichTextSanitizer` (DOM allowlist sanitizer for CMS HTML).
- **Notifications / Mail**: 5 notification classes, 8 mailables (contact auto-reply & admin notification, membership submitted/received/rejected, partner application submitted/notification, contact reply).
- **Listeners**: `LogSuccessfulLogin` / `LogFailedLogin` → `login_activities`.
- **View Composers**: global `siteSettings` + `publishedPages` cache shared with every view (credential-like keys filtered out); `SponsorComposer` for the sponsor strip.

### 3.2 Providers
`bootstrap/providers.php` registers only `AppServiceProvider`. `AuthServiceProvider` exists but is **not registered** — Laravel 12 auto-discovers policies; `Gate::before` for Super Admin is intentionally in `AppServiceProvider` (commented in code).

### 3.3 Middleware pipeline (`bootstrap/app.php`)
- **Global web** (appended): `ForceHttps`, `SecurityHeaders`, `RateLimitRequests` (60/min per IP+route), `CheckUserStatus` (logs out deactivated users), `CheckMaintenanceMode`.
- **API**: `ForceHttps`, `SecurityHeaders`, `CheckMaintenanceMode`; CSRF excluded for `api/*`.
- **Aliases / route middleware**: `admin.access` (`CheckAdminAccess`: super_admin guard, or `web` user with Admin/Super Admin role, or Secretary restricted to an allow-list of route prefixes; `:privileged` parameter blocks Secretary), `ip.restrict` (`CheckIpRestriction`: blacklist + whitelist-mode), `honeypot`, `ip.blocklist:public_form` (`BlockSpamIp`), Spatie role/permission middleware aliases.
- **Trusted hosts** restricted to `APP_URL` host (and `www.` variant) — prevents host header poisoning of signed URLs.
- **Redirects**: `redirectUsersTo` routes super_admin guard → super-admin dashboard, Admin role → admin dashboard, else home.

### 3.4 Security controls already present
- HSTS (production), strict-ish CSP for dev/prod/Replit plus optional strict **report-only** CSP (`config/security.php`, `CSP_REPORT_ONLY_ENABLED`), `X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, `COOP`, `CORP`, `X-XSS-Protection: 0`, removes `X-Powered-By`.
- Signed URL email verification for membership application (`signed` middleware + `sha1(email)` hash comparison); cancel link flow.
- Rate limits: login 10/min + 5-failure lockout key (`LoginRequest`), register 5/min, contact 5/min, membership apply 3/min, partner apply 3/min, search 30/min, super-admin login 5/min, chat per-IP + global.
- Spam: honeypot field `website_url_hp` + `form_loaded_at` speed trap (min 2s), disposable email domain list, spam regex signals, strike counting → temporary IP block (`ip_blocklist_entries`), contact dedupe hash for 24h.
- Upload safety: CV mimes pdf/doc/docx ≤5MB + real-content signature sniff (MZ, ELF, Mach-O, `#!`, `<?php`, `<script`); private `local` disk storage for CVs, download only via authenticated admin route; image optimizer memory guards (`Imagick` resource limits, skip >40 MB).
- Transactional file replacement (`FileReplacement`) stages old file, persists in DB transaction, restores on rollback, deletes after commit.
- Member/application integrity: `lockForUpdate` transactions, state-machine transitions (`MemberService::ensureApplicationCanTransitionTo`), unique `members.email`, virtual `email_normalized` unique, unique `user_id`, unique `member_application_id` FK; historical-data migrations that **abort** rather than silently delete duplicates.
- Session revocation on credential change (`SessionRevoker`, database sessions required).
- Rich text sanitization (`RichTextSanitizer`) with URL-scheme allowlist.
- CSV/export, search LIKE wildcard escaping (`str_replace(['%','_'], ...)`).
- `robots.txt` disallows `/admin/`, `/super-admin/`, `/api/`, auth pages and document files.

### 3.5 SEO / AEO / GEO
`SeoService` + `<x-seo-meta>` + `<x-schema-org>` components, `config/seo.php` defaults (honest-empty policy for unverified phone/address/rating so no fabricated structured data), `sitemap.xml` (with image/video extensions, events/news/pages), `llms.txt` for AI crawlers (toggleable), rich `robots.txt` with AI-bot allowlist. Super Admin → SEO settings screen persists overrides in the `settings` table (`group_name = seo`).

---

## 4. Routes & Modules

### 4.1 Public routes (`routes/web.php`)
| Area | Routes |
|---|---|
| SEO/ops | `GET /sitemap.xml`, `GET /llms.txt`, `GET /health` (DB + cache + storage deep check; bypasses maintenance) |
| Home | `GET /` |
| About | `GET /about`, `/about/mission`, `/about/history`, `/committees` |
| Events | `GET /events` (timeframe upcoming/now/past, category/type/search filters), `GET /events/{slug}` (Event schema.org) |
| Membership | `GET/POST /membership/apply`, `GET /membership/requirements`, `GET /membership/ethics`, signed `GET /membership/verify/{id}/{hash}`, signed `GET/POST /membership/cancel/{id}/{hash}` |
| News | `GET /news`, `GET /news/{slug}` |
| Gallery | `GET /gallery`, `GET /gallery/{album}` |
| Search | `GET /search` |
| Contact | `GET/POST /contact` |
| FAQ | `GET /faq` |
| Newsletters | `GET /newsletters`, `GET /newsletters/{newsletter}` |
| Announcements | `GET /announcements/{announcement}` |
| Sponsors/Partners | `GET /sponsors`, `GET/POST /become-a-partner`, `GET /become-a-partner/thank-you` |
| Auth (`routes/auth.php`) | register, login, logout, forgot/reset password, email verify, confirm password, password update |
| Profile | `GET /profile` → redirects to admin profile |
| CMS catch-all | `GET /{slug}` → `PageController@show` (must remain last) |

### 4.2 Admin routes (`routes/admin.php`, prefix `/admin`, middleware `admin.access` + `ip.restrict`)
118 route declarations. Modules:
- Dashboard; Knowledge Space (renders `resources/markdown/admin-guide.md` as searchable in-app manual with sticky TOC).
- **Carousel**, **Announcements** (+toggle), **News**, **Newsletters** (PDF upload to `public` disk `newsletters/`), **Pages**, **FAQs**, **Gallery** (albums, image upload with optimization, YouTube videos with toggle), **Sponsors** (+settings + toggle), **Partner Applications** (index/show/reviewing/approve/reject/destroy).
- **Members** (single hub with tabs: members list + filters/search; `pending_applications` tab = approval queue; `rejected_applications` tab; create/store/update/destroy; `store-application` for paper applications; approve/reject; confirm-cancellation), **Membership Types** (index/edit/update only), **Applications** (index/show/CV download; privileged: approve/reject/cancel/destroy — destroy only allowed from terminal REJECTED/CANCELLED states).
- **Events** (resource + categories store), **Committees** (+settings), **Sub-committees**, **History**, **About Page** (stats, core values, activities, documents CRUD + toggles), **Issues** (assign/resolve/close).
- **Menus** (builder, load by location, item CRUD, reorder, visibility).
- **Contact** (contact info CRUD, submissions list/show/mark-read/delete/export/reply).
- **Email** (templates + test send; subscribers + export).
- **Chatbot** (settings — privileged, history, stats).
- **Users & Roles** (privileged resource + bulk destroy), **Security** (privileged: audit dashboard, IP restrictions, reCAPTCHA settings), **Settings** (privileged), **Profile** (edit/update/destroy + membership cancellation request).

### 4.3 Super-admin routes (`/super-admin`, middleware `ip.restrict`)
- Guest login (throttled 5/min), logout.
- Dashboard analytics (users, admins, logins today, 7-day login chart, top IPs, latest logins).
- Users CRUD + bulk destroy + toggle status (protected-super-admin safeguards).
- System settings (SMTP/mail + test email), SEO settings, **Site Status / maintenance mode** (title, message, on/off, preview override with `?maintenance_preview=1`).

### 4.4 API (`routes/api.php`, prefix `/api/v1`)
- `POST /chat` (throttle `chatbot.per_ip_per_minute` default 5/min; requires `chatbot_enabled` setting; session_id + encrypted `session_token` bound to session/user; global admission limiter).
- `GET /chat/history` (session_token via `X-Session-Token` header required).
- No other API endpoints exist; Sanctum is installed but unused (no `HasApiTokens`, no token table migration seen).

---

## 5. Data Model

Tables observed in migrations (grouped):

| Domain | Tables |
|---|---|
| Identity & access | `users`, `super_admins`, `roles`, `permissions`, `role_has_permissions`, `model_has_permissions`, `model_has_roles`, `password_reset_tokens`, `sessions`, `notifications`, `login_activities`, `security_logs`, `ip_restrictions`, `ip_blocklist_entries` |
| Membership | `membership_types`, `members`, `member_applications` **(missing: `membership_number_sequences` — see §7 C2)** |
| Events | `event_categories`, `events`, `event_registrations` |
| Content / CMS | `pages`, `news`, `news_categories`, `announcements`, `carousels`, `homepage_sections`, `sponsors`, `partner_applications`, `committee_members`, `sub_committees`, `history_items`, `about_stats`, `about_core_values`, `about_activities`, `about_documents`, `faqs`, `menus`, `menu_items`, `contact_info`, `contact_submissions`, `newsletters` |
| Gallery | `gallery_albums`, `gallery_images`, `gallery_videos` |
| Ops / comms | `settings`, `email_templates`, `email_subscribers`, `email_logs`, `chatbot_conversations`, `issues`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

### 5.1 Membership application flow (core business process)
1. Applicant submits `POST /membership/apply` (`MembershipApplicationRequest`: strict validation, optional CV, anti-spam, optional reCAPTCHA). Duplicate email blocked against both `members` and `member_applications`.
2. Record created with status `PENDING_EMAIL_VERIFICATION`; CV stored privately on `local` disk via `FileReplacement` (transactional). `VerifyMemberApplicationEmail` notification sends signed verify + cancel links.
3. Applicant clicks verify (`signed` middleware + `hash_equals(sha1(email))`). Transaction locks row, sets `email_verified_at`, moves to `PENDING_SECRETARY_APPROVAL`; notifies admin/secretary (`NewMemberApplication` mail + database notification) and emails `membership_notification_email`.
4. Admin/Secretary approves (`MemberService::approveApplication`): row locked `FOR UPDATE`; idempotent if already approved; creates/finds `User` (random 16-char password, marked verified), enforces no existing membership for identity, creates `Member` (`status=approved`, `membership_number = IESLWA{n}` via `membership_number_sequences`, `member_application_id` link), sets application `APPROVED`, clears `members_count` cache; then best-effort `ApplicationApproved` + `NewMemberIdAssigned` notifications.
5. Reject requires reason → status `REJECTED`, `MembershipApplicationRejected` mailable queued (`ShouldQueue`). Cancel works from pending states or from APPROVED (also moves linked member to `cancelled`). Hard delete only for REJECTED/CANCELLED.

### 5.2 Login/audit flow
`web` and `super_admin` guards both fire `Login`/`Failed` events → `login_activities` (user type, IP, UA, email attempted on failure). Super Admin analytics reads `login_activities`.

### 5.3 Settings-driven behavior
`settings` table (`key/value/type/group_name/description`) holds site name/contact/logo/favicon, mail/SMTP credentials (password encrypted at rest, decrypted in `AppServiceProvider::configureMailFromSettings`), SEO overrides, reCAPTCHA keys/enabled forms, chatbot settings, maintenance mode. Caches: `site_settings_global` (1h, shared to views with secret-key filter), `site_settings` (1h, admin settings), `maintenance_settings` (1h), menu caches, home content caches (`carousel_slides`, `members_count`, `events_count`, `upcoming_events`, `latest_news`, `home_announcements_*`).

---

## 6. Content, Media & Deployment State

| Item | Observation |
|---|---|
| `public/IESL WA Newsletters/` | 54 MB, 13 PDF newsletter files (seeded, referenced by `NewsletterSeeder`) |
| `public/Photo Gallery/` | 63 MB, 52 files in date/event-named folders (legacy seeded albums) |
| `public/knowledge/` | 4.3 MB guide screenshots referenced by `admin-guide.md` |
| `public/images/` | 632 KB default assets (e.g., `og-default.jpg`) |
| `public/build/` | Vite build from 2026-09-14 (`manifest.json`, 2 CSS + 1 JS bundle ≈ 428 KB) |
| New uploads | `storage/app/public` (symlink `public/storage`), accessed via `asset('storage/...')` |
| `public/storage` | **Absolute symlink** → `/home/ieslavhy/public_html/storage/app/public` — broken on any other machine |
| `public/favicon.ico` | 0 bytes |
| Local SQLite `database/database.sqlite` | 602 KB snapshot from March 2026, only 45 migrations applied; missing newer tables (partner_applications, gallery_videos, about_*, history_items, notifications, etc.) |
| `storage/database.sqlite` | 0 bytes |
| `.deploy-backup-*` (5 folders in project root) | Leftover copies of individual files from past deploys (June & September 2026), e.g. recaptcha bulk update backups |
| `error_log` (root) + `public/error_log` | PHP error logs from production (contain absolute server paths, stack traces) |
| Local data (SQLite snapshot) | 5 users, 1 super admin, 6 roles (capitalized: Admin, Super Admin, Secretary, Member, Editor, Guest), 8 permissions, 6 membership types, 13 news, 7 pages, 3 menus, 4 sponsors, 86 login activities |
| Seeding | `DatabaseSeeder` seeds reference data + admin (`admin@iesl.org`) + super admin (`superadmin@iesl.lk`) with **random** passwords (`Str::password`) and instructs using password-reset to set access. Its console output still prints a stale hint `Admin Login: admin@iesl.org / password`. |
| Tests | 4 files under `tests/Feature` only. `tests/TestCase.php`, `phpunit.xml`, `tests/CreatesApplication` etc. are absent; PHPUnit is not in `vendor/`. Tests reference routes that no longer exist (`membership.index`, `/events/{slug}/register`). |

---

## 7. Findings & Risks

### Critical

**C1 — No version control; sensitive/production artifacts in the working tree**
- There is no `.git`. Changes appear to be deployed by copying files to the host, occasionally backing up replaced files into `.deploy-backup-*/` **inside the web root**.
- `.env` (production credentials), `error_log` (server paths/stack traces), backup folders and `vendor/` all live in the project root that is also the host's `public_html`.
- Risks: accidental loss of work, no rollback/diff history, credential exposure if backup/log files are ever served, audit gaps.

**C2 — Missing `membership_number_sequences` table**
- `app/Models/Member.php` (`generateMembershipNumber()`) increments and reads table `membership_number_sequences` (`WHERE name = 'member'`), throwing `RuntimeException('The membership number sequence is not initialized.')` if the row does not exist.
- No migration, seeder, or SQL anywhere in the project creates or seeds this table (searched the entire repo). It likely exists only because it was created manually on the production DB.
- Impact: on any fresh database (new environment, CI, tests, disaster recovery), approving a membership application or creating a member fails.

**C3 — Fresh migrations break (duplicate table creation)**
- Duplicate migrations creating the same table without `Schema::hasTable` guards:
  - `2026_01_07_133115_create_news_table.php` and `2026_01_07_133119_create_news_table.php` both `Schema::create('news', ...)`.
  - `2026_05_06_161858_create_newsletters_table.php` and `2026_05_19_130000_create_newsletters_table.php` both `Schema::create('newsletters', ...)` (also with incompatible column definitions: `month` string/year vs tiny integer, etc.).
- Only one migration in the repo (`create_notifications_table`) guards with `hasTable`. Production migrated historically (files were probably backfilled); a fresh `php artisan migrate` stops at the second duplicate.
- Local SQLite is 45/83 migrations behind, so it cannot be used as-is for feature verification.

**C4 — Test suite is not runnable**
- No `phpunit.xml`, no `tests/TestCase.php` (tests `use Tests\TestCase`), no `tests/CreatesApplication`.
- `vendor/` has no `phpunit/phpunit` (dev dependencies not installed), no `vendor/bin/phpunit`.
- Tests target stale behavior: `MembershipControllerTest` calls `route('membership.index')` (no such route) and `EventRegistrationTest` posts to `/events/{slug}/register` (no such route/controller exists).
- Result: zero automated safety net for the membership flow, which is the most security-sensitive part of the app.

### High

**H1 — Role/permission model is inconsistent**
- Production DB roles are capitalized: `Admin`, `Super Admin`, `Secretary`, `Member`, `Editor`, `Guest`.
- `RolePermissionSeeder` creates lowercase roles: `super-admin`, `admin`, `secretary`, `member`, `guest` — a mismatch that would create parallel roles on a fresh seed.
- Authorization relies on ~15 ad-hoc `hasAnyRole([...case variants...])` checks across admin controllers instead of the Spatie permissions that were seeded (controllers mostly bypass `permission:` middleware).
- `MemberService::createOrFindUser()` never assigns the `Member` role to the user created on approval, yet `HomeController` / `AnnouncementController` show member-only content only when `hasRole('Member')`. New members therefore miss member-audience announcements until an admin manually assigns the role.
- `CheckAdminAccess` has its own Secretary allow-list of route-name prefixes and `AdministrativeRole` normalization — a third, separate authorization mechanism.

**H2 — Maintenance-mode toggle cache is not invalidated**
- `CheckMaintenanceMode` caches `maintenance_settings` for 3600 s.
- `SuperAdmin\SettingsController::updateSiteStatus()` only forgets `site_settings_global` and `site_settings` — it never forgets `maintenance_settings`.
- Impact: turning maintenance ON/OFF (or editing title/message) may have no visible effect for up to 1 hour.

**H3 — Unused/heavy declared dependencies and stale seeder output**
- `filament/filament` (~large vendor footprint), `laravel/pennant`, and `laravel/sanctum` are installed/declared but unused in code. On shared hosting, vendor size and autoload cost matter; unused packages also widen the security patch surface.
- `DatabaseSeeder` prints `Admin Login: admin@iesl.org / password` although the seeder now generates random passwords. If the live DB was ever seeded with the old password, that account must be rotated.
- `public/index.php`/`storage` symlink is server-specific.

### Medium

**M1 — README/docs drift**
- README claims: Laravel 11, Bootstrap 5, member portal ("My IESL"), CPD points tracking, event registration/payment/attendance/certificate generation, job board, blog posts, API via Sanctum, and `/docs/*` documents. None of these exist as working features or files (only fields/models remanentes: `cpd_points` on events, `payment_status/certificate_issued/attendance_status` on `event_registrations`, and an unused `EventRegistration` model/migration). This misleads maintainers and clients.

**M2 — Split media storage strategy**
- Legacy content lives directly under `public/IESL WA Newsletters` and `public/Photo Gallery` (117 MB total, filenames with spaces) and is served via `asset()`/`public_path()` fallbacks in models. New uploads go to `storage/app/public` (`public/storage` symlink).
- `Newsletter` model supports three path formats (external URL, `newsletters/...` on public disk, legacy `public/` path) — special-case logic that must be preserved if storage is unified.
- `public/storage` symlink target is an absolute path to the production server directory — breaks in any other environment until `php artisan storage:link` is re-run.

**M3 — Queue/scheduler setup is implicit**
- `QUEUE_CONNECTION=database`. `MembershipApplicationRejected` mailable implements `ShouldQueue`; `EmailService::sendNewsletter` uses `Queue::push` with closures. No worker or cron/schedule is defined in the repo (`routes/console.php` only has the `inspire` command; no `withSchedule`).
- On shared hosting, unless a cron runs `queue:work --stop-when-empty` / `schedule:run`, queued emails (rejection notifications, newsletters) will sit in the `jobs` table.

**M4 — Leftover artifact directories**
- Empty directories with flattened paths, likely deploy-artifact mistakes: `app/HttpControllers*`, `app/HttpRequests*`, `app/HttpView*`, `app/HttpViewComposers`, `app/ViewComponents`, and `resources/views/{adminannouncements, admincarousel, ..., frontendabout, ..., super-adminauth, emailscontact, emailsmembership}` etc. (all empty). Noise that confuses navigation and IDEs.

**M5 — Half-built event registration**
- `EventRegistration` model, migration, `generateRegistrationNumber()` (has a max+1 race condition — no lock/sequence) and `EventController` admin CRUD of events exist, but there is no public registration route/controller/view and no admin registration management view. Payment/certificate/attendance fields are dormant.
- `EventStore/Update` + `Admin\EventController` manage events, featured images on `public` disk.

**M6 — Chatbot**
- `ChatbotService` defaults to `gpt-3.5-turbo` (`config('services.openai.model')`; note `.env` has no `OPENAI_MODEL` key listed in the redacted key list, so default is used) with a minimal system prompt and no content grounding.
- Public API endpoint is unauthenticated by design (mitigated by per-IP throttle, session token, `chatbot_enabled` flag, and a global request limiter); OpenAI cost exposure should be monitored/capped.
- `clearOldConversations()` exists but is never scheduled.

**M7 — Minor security hardening gaps**
- `Admin\SecurityController::updateRecaptchaSettings()` stores `recaptcha_secret_key` with `Setting::set` (plaintext in DB). `RecaptchaService::getSecretKey()` self-heals by encrypting on next read, but the write path should encrypt directly.
- CSP still permits `'unsafe-inline'` and `'unsafe-eval'` in the enforcing policy (Alpine requires eval). A strict report-only candidate policy is behind `CSP_REPORT_ONLY_ENABLED`; migration to nonces/hashes not started.
- IP whitelist mode is global: once any active whitelist row exists, `CheckIpRestriction` blocks every non-listed IP on **both** `/admin` and `/super-admin` (which use `ip.restrict`) — misconfiguration can lock all staff out.
- Open public registration (`/register`) creates a `User` without any role; there is no email-verification enforcement for it and no member-portal features yet.

### Low

- Hardcoded fallback phone `+61 412 345 678` and email `info@ieslwa.org` appear in layout templates (`frontend/layouts/app.blade.php`) when settings are missing — could show placeholder data publicly.
- `MemberStatus` enum includes `cancelled`/`inactive`, but `Admin\MemberController` validation on create/update only allows `pending,approved,rejected,suspended`.
- `EventRegistrationTest` aside, there are no feature tests for contact, partner applications, chatbot, admin CRUD, maintenance mode, or SEO endpoints.
- No CI/CD pipeline; no automated backup/monitoring configuration in the repo.
- `README.md` "Next Steps" checklist is stale.
- `public/favicon.ico` is empty (favicon is served via setting upload or missing).

---

## 8. What README Claims vs What Exists

| README claim | Reality |
|---|---|
| Laravel 11.x | Laravel 12.x |
| Bootstrap 5 | Tailwind CSS 3 + Alpine.js (+ Swiper); no Bootstrap |
| Member portal ("My IESL") | Not implemented; only an admin profile page and member records |
| CPD points tracking | Only a `cpd_points` column on events; no tracking/ledger |
| Event registration system | No public registration route/controller/view; only unused model/migration |
| Payment processing | None; dormant `payment_*` columns on `event_registrations` |
| Attendance tracking / certificate generation | None; dormant columns only |
| Job board | None |
| Blog posts | None (News module exists) |
| API via Sanctum | `/api/v1/chat` only; Sanctum unused |
| `/docs/*.md` documents | Did not exist until this investigation created this folder |

---

## 9. Recommendations (summary)

The detailed, prioritized plan is in [`PROJECT_ACTION_PLAN.md`](PROJECT_ACTION_PLAN.md). In short:

1. **Immediately:** put the codebase under git; remove deploy backups/logs from the web root; add the missing `membership_number_sequences` migration/seeder; guard duplicate migrations; restore a working test harness; fix the maintenance cache invalidation; rotate any legacy admin password.
2. **Next:** unify role naming + authorization (one mechanism), assign `Member` role on approval, clean artifact directories and unused dependencies, document queue/cron requirements on the host, fix legacy/new media storage plan.
3. **Then:** complete or remove the advertised-but-missing features (event registration first if desired), introduce CI (tests + Pint + Vite build), add off-site backups/monitoring, and tighten CSP progressively.
4. **Keep:** the strong existing security hardening and the SEO/AEO/GEO implementation — they are above average for a site of this size.
