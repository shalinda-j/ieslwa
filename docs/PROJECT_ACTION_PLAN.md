# IESL WA — Project Action Plan

- **Prepared:** 2026-12-18
- **Companion report:** [PROJECT_INVESTIGATION_REPORT.md](PROJECT_INVESTIGATION_REPORT.md)
- **Target:** Stabilize the existing Laravel 12 application, restore engineering safety, then complete prioritized product work.

## How to use this plan

- Work top to bottom. **P0 items are blocking** — do not start feature work until they are done.
- Every task lists *where* (files), *acceptance criteria*, and a rough *effort* (person-days, `d`).
- Keep production online throughout: shared hosting (`/home/ieslavhy/public_html`), work via file deploy, verify with `/health` after each deploy.
- After each phase, run the regression checklist in §6.

---

## Phase 0 — P0: Critical fixes & safety net (Week 1)

### P0-1. Put the project under version control
- **Why:** No `.git` exists; deploys are manual file copies backed up into `.deploy-backup-*` folders inside the app root.
- **Actions:**
  1. `git init` in the project root; add `.gitignore` excluding `.env`, `node_modules/`, `vendor/` (or include vendor if deployment requires it — decide explicitly), `storage/logs/*`, `storage/framework/cache/*`, `storage/framework/sessions/*`, `storage/framework/views/*`, `.deploy-backup-*`, `error_log`, `public/error_log`, `public/hot`, `database/database.sqlite`, `storage/database.sqlite`, `public/storage`.
  2. Commit the current snapshot as the baseline ("as-deployed baseline, 2026-12-18").
  3. Create branches for each workstream below.
- **Acceptance:** `git status` clean after commit; `.env` and logs are untracked; baseline tag exists.
- **Effort:** 0.5d

### P0-2. Clean the web root
- **Why:** `.deploy-backup-*` (5 folders), `error_log`, `public/error_log`, and empty path-flattened directories are inside the app root; if the web server or a misconfiguration ever serves them directly, source code and production details leak.
- **Actions:**
  1. Move `.deploy-backup-*` and `error_log` files out of the project (archive them locally, then delete from server and local working copy).
  2. Delete the empty artifact directories:
     `app/HttpControllers*`, `app/HttpRequests*`, `app/HttpView*`, `app/HttpViewComposers`, `app/ViewComponents`, and empty `resources/views/{adminannouncements, admincarousel, ..., adminusers, frontendabout, ..., frontendpartials, super-adminauth, super-adminlayouts, super-adminusers, emailscontact, emailsmembership}` (verify each is truly empty first with `find <dir> -type f`).
  3. Add root-level `.gitignore` entries and a server rule/check that dot-folders and `error_log` are not web-served.
  4. Replace 0-byte `public/favicon.ico` with a real icon or rely on the settings upload.
- **Acceptance:** no backup folders/logs in repo or web root; empty dirs removed; `/` and `/health` still respond.
- **Effort:** 0.5d

### P0-3. Fix database integrity for fresh installs
- **Why:** (a) `membership_number_sequences` is used by `Member::generateMembershipNumber()` (`app/Models/Member.php:146-190`) but no migration creates it; (b) duplicate migrations `create_news` and `create_newsletters` break `php artisan migrate` from scratch; (c) local SQLite is 45/83 migrations behind.
- **Actions:**
  1. Add a new migration `create_membership_number_sequences_table` that creates the table (`id`, `name` unique, `last_number` unsigned big int default 999, timestamps) and seeds the `member` row with `last_number = max(existing IESLWA number, 999)`. Guard with `Schema::hasTable` so it is a safe no-op on production where the table may already exist. Verify the production schema via SSH/DB client first (`SHOW CREATE TABLE membership_number_sequences`).
  2. Guard the duplicate migrations without deleting history:
     - `2026_01_07_133119_create_news_table.php` → wrap `Schema::create('news', ...)` in `if (! Schema::hasTable('news'))`.
     - `2026_05_19_130000_create_newsletters_table.php` → wrap in `if (! Schema::hasTable('newsletters'))`; keep the richer column set to match production, and confirm via `SHOW COLUMNS FROM newsletters` on prod before changing anything.
  3. Validate by running a full `migrate:fresh --seed` against a scratch MySQL/SQLite database locally.
  4. Refresh local dev DB to current migration state so the app can be exercised past March 2026 features.
- **Acceptance:** `php artisan migrate:fresh --seed` completes on a clean database; approving an application creates membership number `IESLWA1000+` without error; local DB has all 83+ migrations applied.
- **Effort:** 1d

### P0-4. Restore the test harness
- **Why:** The 4 tests in `tests/Feature` cannot run: no `phpunit.xml`, no `tests/TestCase.php`, no PHPUnit in vendor, and stale route expectations.
- **Actions:**
  1. `composer install` (with dev deps) so PHPUnit 11 is available; add `phpunit.xml` (SQLite `:memory:`, `APP_ENV=testing`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`).
  2. Add standard `tests/TestCase.php` (`CreatesApplication` trait) matching Laravel 12 skeleton.
  3. Fix or delete stale tests:
     - `tests/Feature/Frontend/MembershipControllerTest.php` → replace `route('membership.index')` expectations (route does not exist) with the real routes (`membership.apply`, verification flow, cancel flow).
     - `tests/Feature/Frontend/EventRegistrationTest.php` → remove or rewrite once event registration exists (P2-1); today it tests a non-existent route.
  4. Add minimum critical-path tests (can initially be written against current behavior):
     - Membership: public apply → verification email signed URL → verify → approval creates User+Member+membership number; duplicate email rejected; reject/cancel transitions.
     - Auth/authorization: guest redirects from admin; Admin allowed; Secretary allowed only on allow-listed routes; Secretary blocked from privileged routes; Super Admin allowed everywhere.
     - Maintenance mode: toggle on → public gets 503, admin/login exempt; toggle off → public 200 (must include cache invalidation assertion after P0-5).
     - Contact form: spam signal rejection, dedupe.
- **Acceptance:** `php artisan test` green locally (and in scratch env); tests run in < 60 s.
- **Effort:** 1.5d

### P0-5. Fix maintenance-mode cache invalidation
- **Why:** `CheckMaintenanceMode` caches `maintenance_settings` for 3600 s, but `SuperAdmin\SettingsController::updateSiteStatus()` only forgets `site_settings_global` and `site_settings` (`app/Http/Controllers/SuperAdmin/SettingsController.php:84-85`). Toggling maintenance may take up to an hour to apply.
- **Actions:**
  1. Add `cache()->forget('maintenance_settings');` in `updateSiteStatus()` after writing settings.
  2. (Optional hardening) shorten the `maintenance_settings` cache TTL to 60 s as a safety margin.
  3. Add the test from P0-4 asserting immediate effect.
- **Acceptance:** flipping maintenance ON/OFF reflects on the very next request.
- **Effort:** 0.25d

### P0-6. Credential & secret hygiene
- **Why:** `DatabaseSeeder` still prints `Admin Login: admin@iesl.org / password`; `.env` holds live credentials in the working copy; reCAPTCHA secret is written plaintext by `Admin\SecurityController::updateRecaptchaSettings`.
- **Actions:**
  1. On production, verify the `admin@iesl.org` and `superadmin@iesl.lk` accounts cannot use the old default password; force password reset if there is any doubt; confirm `super_admins.is_active` state.
  2. Remove the stale credential hint line from `DatabaseSeeder` output (keep the "use password-reset flow" message).
  3. In `Admin\SecurityController::updateRecaptchaSettings()`, store `recaptcha_secret_key` encrypted (`encrypt()` when non-empty; preserve empty/cleared handling). Keep `RecaptchaService` legacy-read path.
  4. Ensure `.env` is excluded from git and from any shared archive; rotate `APP_KEY` only with a planned migration of encrypted settings (mail password, recaptcha secret) — do not rotate casually.
- **Acceptance:** seeder prints no credentials; reCAPTCHA secret stored encrypted after next save; no secrets in git history.
- **Effort:** 0.5d

**Phase 0 total: ~4 person-days.**

---

## Phase 1 — P1: Consistency, maintainability & security polish (Weeks 2–4)

### P1-1. Unify roles & authorization
- **Why:** Production roles are capitalized (`Admin`, `Super Admin`, `Secretary`, `Member`, `Editor`, `Guest`), the seeder creates lowercase roles, ~15 controllers duplicate case-variant role checks, Spatie permissions are mostly unused, and approved members never receive the `Member` role (so member-only announcements do not show for them).
- **Actions:**
  1. Decide the canonical role set and casing (recommended: keep production casing `Admin`, `Super Admin`, `Secretary`, `Member`, `Editor`, `Guest`; update `RolePermissionSeeder` to match existing DB; document permissions actually used).
  2. Add a data migration only if needed to reconcile duplicates (check `SELECT name FROM roles` and `model_has_roles` counts on production first). Never merge silently — log/abort on collisions, consistent with existing migration style.
  3. Centralize role checks:
     - Use `AdministrativeRole` (or a `User::isAdmin()/isSecretary()` helper) everywhere; delete the repeated `hasAnyRole(['Admin','admin',...])` blocks in `DashboardController`, `MembershipTypeController`, `CommitteeMemberController`, `SubCommitteeController`, `AboutPageController`, `CarouselController`, `NewsletterController`, `HistoryController`, `AnnouncementController`, `EmailSubscriberController`, etc.
     - Prefer policies (`$this->authorize(...)`) and Spatie permissions where a per-model rule exists; reserve `CheckAdminAccess` for route-group gating.
  4. In `MemberService::approveApplication()`/`createOrFindUser()`, assign the `Member` role to the created/found user (and backfill existing member users via an idempotent command/migration).
  5. Align `Admin\MemberController` validation statuses with `MemberStatus` enum (`cancelled`, `inactive`).
  6. Update tests (P0-4) to cover each role × key route.
- **Acceptance:** one role-source of truth; Secretary/Admin/Super Admin/member access matrix verified by tests; newly approved member sees member-audience announcements.
- **Effort:** 2–3d

### P1-2. Dependency & codebase cleanup
- **Actions:**
  1. Remove `filament/filament`, `laravel/pennant`, `laravel/sanctum` from `composer.json` if confirmed unused (grep shows no usage; check `composer why`); run `composer update --lock` / `composer install` and redeploy vendor (or prune unused vendor dirs if vendor is deployed manually). Keep `intervention/image` only if `ImageOptimizer` will use it — currently it uses Imagick directly; either switch `ImageOptimizer` to Intervention or drop the package.
  2. Remove the unused `@tailwindcss/vite ^4` from `package.json` (project is on Tailwind 3 + PostCSS) or migrate fully to v4 in a dedicated task; do not leave both.
  3. Update `README.md`: correct stack (Laravel 12, Tailwind 3, Alpine, Vite, MySQL), remove non-existent features or mark them as roadmap, fix `/docs` links to point to this folder, add setup with local SQLite/MySQL and test commands.
  4. Update `resources/markdown/admin-guide.md` "Last updated" and verify screenshots in `public/knowledge` are current.
- **Acceptance:** composer/npm manifests reflect real usage; README is accurate; app boots and tests pass after pruning.
- **Effort:** 1d

### P1-3. Storage strategy & portability
- **Why:** Two parallel media strategies (117 MB legacy files in `public/IESL WA Newsletters` + `public/Photo Gallery` vs `storage/app/public`); `public/storage` symlink is an absolute path to the production server; filenames contain spaces.
- **Actions:**
  1. Document the two paths in README/architecture note (legacy = read-only seed content; new uploads = `storage/app/public`).
  2. Provide a deploy/install step to recreate symlink portably (`php artisan storage:link`; never commit `public/storage`). For local dev the existing symlink must be replaced.
  3. Decide whether to migrate legacy content into `storage/app/public` + DB path update (lower priority; keep the model fallback logic if deferred).
  4. Consider moving large static media behind proper cache headers / resizing (see P2-5).
- **Acceptance:** fresh checkout works after `php artisan storage:link`; gallery/newsletter views render from both legacy and new paths (tests/spot-checks).
- **Effort:** 0.5–2d (migration optional)

### P1-4. Document & enable host queue/scheduler
- **Why:** `QUEUE_CONNECTION=database`; `MembershipApplicationRejected` is `ShouldQueue`; `EmailService::sendNewsletter` queues closures. Without a worker, queued emails silently sit in `jobs`.
- **Actions:**
  1. Verify on production whether a worker cron exists (`SELECT COUNT(*) FROM jobs;` growth, `SHOW VARIABLES LIKE 'event_scheduler'` not relevant; check host cron via SSH). 
  2. If absent, add shared-hosting cron entries: `* * * * * php artisan queue:work --stop-when-empty --tries=3 >> storage/logs/queue.log 2>&1` (or `queue:listen` alternative per host limits) and `* * * * * php artisan schedule:run >> /dev/null 2>&1`.
  3. Add a scheduled command for `ChatbotService::clearOldConversations()` (30-day retention) in `routes/console.php`.
  4. Document these in README/deployment notes.
- **Acceptance:** queue drains; rejection emails arrive; old chat rows pruned by schedule.
- **Effort:** 0.5d

### P1-5. Security polish
- **Actions:**
  1. CSP: enable `CSP_REPORT_ONLY_ENABLED=true` on production, collect violations, and plan removal of `'unsafe-inline'`/`'unsafe-eval'` (Alpine requires eval — consider the CSP build of Alpine). Track as a separate task; do not break the UI.
  2. IP whitelist guard: add a confirmation/warning in `Admin\SecurityController` before creating a whitelist entry (global whitelist mode locks out staff on `/admin` and `/super-admin` if their IP is missing), and consider a "lockout safety" check against the current request IP.
  3. Public `/register`: decide whether open registration is needed. If not, restrict/disable it, since there is no member portal yet; if yes, assign a default role and enforce email verification.
  4. Confirm `TrustHosts`, `ForceHttps`, `SESSION_SECURE_COOKIE=true` remain correct behind the host/proxy.
  5. Review `ChatbotService` model default (`gpt-3.5-turbo` → current model via `OPENAI_MODEL`) and document per-IP global caps.
- **Acceptance:** report-only CSP enabled and monitored; whitelist lockout prevented/documented; registration decision implemented; chatbot model pinned explicitly.
- **Effort:** 1d

**Phase 1 total: ~5–7 person-days.**

---

## Phase 2 — P2: Product completion (Weeks 5–10, prioritize with the client)

The README advertises several features that do not exist. Pick the order that matches the client's goals; recommended sequence:

### P2-1. Event registration end-to-end (recommended first if events are used)
- **Current state:** `EventRegistration` model + migration + `Event` relation exist, plus dormant payment/certificate/attendance columns. No public route, no controller, no views, no admin management. `generateRegistrationNumber()` has a max+1 race.
- **Actions:**
  1. Add public routes: `events/{slug}/register` (guest or `auth`), confirmation flow; reuse existing spam pipeline (honeypot, throttle, reCAPTCHA optional) and `EventRegistrationRequest`.
  2. Fix number generation with a sequence table/lock (same pattern as `membership_number_sequences`) or `lockForUpdate`.
  3. Admin: registrations list per event, export, payment status update, attendance/certificate toggles (only if those columns are actually needed; otherwise drop them).
  4. Emails: registration confirmation + admin notification.
  5. Tests for capacity/deadline checks (`Event::is_registration_open`, `available_slots`).
- **Acceptance:** visitor can register, capacity/deadline enforced, admin sees/manages registrations, tests cover full flow.
- **Effort:** 4–6d

### P2-2. Member portal ("My IESL") — only if the client wants it
- **Scope to agree:** member login area with profile, membership card/number, CPD history, event registrations, announcements.
- **Minimum viable:** protect a `/member` area for `Member` role users (created on approval + P1-1 backfill), show their member record and announcements; add forgot-password support for users created by approval (random password → set-password flow).
- **Acceptance:** approved member can set password and log in; sees only their own data.
- **Effort:** 4–6d

### P2-3. Content & communications maintenance
- **Newsletter/email:** confirm `EmailTemplate` + `EmailSubscriber` flows are wired to UI; add explicit double opt-in for subscribers if public signup is exposed; verify `EmailService::sendNewsletter` with queue worker from P1-4; remove dead `homepage_sections` table or wire it.
- **Sponsors/partners:** already implemented end-to-end — verify tier labels (`principal > platinum > gold > silver > bronze > general`) in UI and admin.
- **Gallery/Newsletters:** bulk-size optimization of the 117 MB legacy media (resize thumbnails, set cache headers) if page weight is a concern.
- **Effort:** 2–3d

### P2-4. SEO/AEO/GEO & performance polish
- Run Lighthouse on key pages; fix font/CDN dependencies (self-host or keep preconnect); ensure image dimensions/lazy loading; validate sitemap/llms.txt/schema.org output after content changes.
- **Effort:** 1–2d

**Phase 2 total: ~8–15 person-days depending on scope chosen.**

---

## Phase 3 — P3: Long-term operations (Week 11+)

1. **CI pipeline** (GitHub Actions or similar): `composer install`, `php artisan test`, `vendor/bin/pint --test`, `npm ci && npm run build` on push/PR.
2. **Scripted deployment:** stop editing production directly; deploy from git tag via SFTP/SSH/rsync of changed files (the dev dependencies `basic-ftp`, `ssh2`, `ssh2-sftp-client` are already in `package.json`, suggesting a deploy script existed). Include post-deploy `php artisan migrate --force`, `config:cache`, `route:cache`, `view:cache`, `storage:link`; store backups outside web root.
3. **Backups:** automated off-site DB dump + `storage/app` backup (daily), retention policy, restore test quarterly.
4. **Monitoring:** external uptime check on `/health` (returns JSON `healthy`/`unhealthy`), alert on failures; review `storage/logs/laravel.log` and `login_activities`/`security_logs` periodically.
5. **Dependency & security cadence:** monthly `composer outdated` / `npm audit`; subscribe to Laravel security advisories; patch policy.
6. **CSP tightening** and removal of inline scripts incrementally (see P1-5).
7. **Documentation upkeep:** update `docs/` and `resources/markdown/admin-guide.md` with every feature change; keep the in-app Knowledge Space accurate.

---

## 6. Regression checklist (run after every deploy)

- [ ] `GET /` renders; `GET /health` returns `{"status":"healthy"}`.
- [ ] `GET /sitemap.xml`, `/llms.txt` (if enabled), `/robots.txt` return expected content.
- [ ] Membership: `GET /membership/apply` renders; submit test application in staging; verify email link moves status to `PENDING_SECRETARY_APPROVAL`; admin approve creates member with `IESLWA…` number; reject sends email (queue worker running).
- [ ] Contact form: submit succeeds; admin inbox shows submission; auto-reply sent; spam attempt blocked/logged.
- [ ] Partner application: `GET /become-a-partner` renders; submit lands in admin queue.
- [ ] Admin login (`Admin` role) and Secretary login: allowed menus per access matrix; `/admin/applications` queue visible; privileged pages (users/settings/security) blocked for Secretary.
- [ ] Super Admin login: dashboard loads; maintenance toggle ON → public sees 503 immediately → toggle OFF → public sees site.
- [ ] Events/News/Gallery/Newsletters pages render with legacy and newly uploaded media.
- [ ] Chatbot: disabled state returns 503; enabled state answers and history works with session token.
- [ ] `php artisan test` green; `php artisan migrate --pretend` shows no pending unexpected migrations.

---

## 7. Risk register & guardrails

| Risk | Mitigation |
|---|---|
| Editing production without backup/rollback | P0-1 git baseline; take DB dump before any migration; deploy per P3-2 |
| `membership_number_sequences` schema differs on production | Inspect prod table before writing migration; use `hasTable` + idempotent seeding |
| Duplicate migration guards change production behavior | Guard only `Schema::create` with `hasTable`; never drop/rename existing tables |
| Role consolidation locks someone out | Test with each role in staging; keep Super Admin bypass (`Gate::before`, `CheckAdminAccess`); migrate roles only after backups |
| Maintenance toggle breaks site | Verify via test; Super Admin can preview with `?maintenance_preview=1`; `/health` and admin/auth exempt |
| Removing packages breaks hidden usage | Grep + run full test suite + smoke test before deploy; deploy vendor only after staging check |
| Queue worker cron unsupported by host | Fallback: convert queued mailables to sync or use host-supported worker; monitor `jobs` table |
| Secrets in repo history | Add `.gitignore` before first commit; rotate any credential that was ever committed or printed |

---

## 8. Prioritized task summary

| # | Task | Priority | Effort | Depends on |
|---|---|---|---|---|
| P0-1 | Git baseline + `.gitignore` | P0 | 0.5d | — |
| P0-2 | Clean web root (backups/logs/empty dirs/favicon) | P0 | 0.5d | P0-1 |
| P0-3 | `membership_number_sequences` migration + duplicate migration guards + local DB refresh | P0 | 1d | P0-1 |
| P0-4 | Test harness + critical-path tests | P0 | 1.5d | P0-3 |
| P0-5 | Maintenance cache invalidation fix | P0 | 0.25d | P0-4 (test) |
| P0-6 | Credential hygiene + recaptcha secret encryption + seeder output | P0 | 0.5d | — |
| P1-1 | Unify roles/authorization + assign Member role | P1 | 2–3d | P0-4 |
| P1-2 | Dependency cleanup (Filament/Pennant/Sanctum/Tailwind v4 plugin) + README rewrite | P1 | 1d | P0-4 |
| P1-3 | Storage strategy + portable `storage:link` | P1 | 0.5–2d | — |
| P1-4 | Queue worker cron + scheduler (`clearOldConversations`) | P1 | 0.5d | server access |
| P1-5 | Security polish (CSP report-only, whitelist guard, registration decision, chatbot model) | P1 | 1d | — |
| P2-1 | Event registration end-to-end | P2 | 4–6d | P1-1 |
| P2-2 | Member portal (if agreed) | P2 | 4–6d | P1-1 |
| P2-3 | Content/email/media maintenance | P2 | 2–3d | P1-3, P1-4 |
| P2-4 | SEO/performance polish | P2 | 1–2d | — |
| P3 | CI, scripted deploy, off-site backups, monitoring, CSP tightening | P3 | ongoing | all above |
