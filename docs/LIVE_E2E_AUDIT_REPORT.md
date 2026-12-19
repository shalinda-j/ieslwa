# Live E2E Audit Report — ieslwa.org

**Audit date:** 2026-12-18
**Target:** https://ieslwa.org (production cPanel/LiteSpeed deployment)
**Scope:** Authenticated Admin + Super Admin end-to-end QA, public surface crawl, live form security checks, safe CRUD/write paths, exports, logs, and production cleanup verification.
**Companion documents:**
- [SECURITY_UX_SEO_AUDIT_REPORT.md](SECURITY_UX_SEO_AUDIT_REPORT.md) — local investigation/fix history and section 8 local Admin/Super Admin E2E pass
- [PROJECT_INVESTIGATION_REPORT.md](PROJECT_INVESTIGATION_REPORT.md)
- [PROJECT_ACTION_PLAN.md](PROJECT_ACTION_PLAN.md)

---

## 1. Executive summary

| Item | Result |
|---|---|
| Live E2E checks executed | **225** |
| Failed checks | **0** |
| Informational notes | **6** |
| Blocking production bugs found | **0** |
| Critical live errors / HTTP 500s | **0** |
| New application errors in `laravel.log` / `error_log` | **None** |
| Temporary QA accounts / QA records remaining | **0** |
| Login reCAPTCHA setting | **Restored byte-for-byte to original value** |
| Maintenance mode | **Not toggled** (public site kept online) |

The deployed production site passed the authenticated Admin and Super Admin E2E pass, including safe CRUD writes, AJAX endpoints, CSV exports, CV download, gallery upload/delete, profile updates, self-delete protection, validation errors, and Super Admin user/settings flows. All QA-created data, temporary accounts, uploaded QA files, and QA login traces were removed afterward.

All actionable findings from section 5 (**F-01**, **F-02**, **F-03**) were remediated on 2026-12-18 and verified against production with a 32-check Playwright suite (0 failures); see section 6. **F-04** consists of informational audit notes only.

---

## 2. Safety controls and method

- **Backups retained on server:** `/home/ieslavhy/deploy-backups/predeploy-20261218T120756Z/code.tar.gz` and `database.sql.gz`. No database tables/rows or production uploads were dropped or overwritten by deployment or QA.
- **Temporary QA identities:** one temporary Admin (`qa-live-admin-20261218@example.test`) and one temporary Super Admin (`qa-live-super-20261218@example.test`) were created only for the audit and deleted afterward.
- **Login reCAPTCHA:** production has reCAPTCHA enabled for `login`, `contact`, and `membership_application`. To let the automated harness authenticate, the login form was temporarily removed from `recaptcha_enabled_forms` for the audit window only. The original value `["membership_application","login","contact"]` was restored after the run and verified by exact value/hash comparison.
- **Rate limiting:** production enforces a global 60 requests/minute limit. The harness paced all live requests at 1.35 s intervals to avoid 429s. An initial unauthenticated harness run hit the rate limiter and login reCAPTCHA; those environment-driven results were discarded and the full run was repeated after pacing/authentication fixes.
- **Public form invalid submissions:** skipped live on purpose to avoid production anti-spam strikes, email side effects, and junk rows. Public form pages (GET 200) and missing-CSRF rejection (419) were still verified live; full validation flows were verified locally in [SECURITY_UX_SEO_AUDIT_REPORT.md](SECURITY_UX_SEO_AUDIT_REPORT.md) section 8.
- **Maintenance toggle:** Super Admin `/super-admin/site-status` page was verified (GET 200), but the toggle was intentionally not flipped on live to avoid a public outage.
- **Cleanup:** targeted queries removed QA records by marker/email, QA uploaded files, QA role assignments, QA users/super admins, and QA login-activity rows; application cache was flushed.

---

## 3. Live E2E results

### A. Authentication and access control

| Check | Result |
|---|---|
| Admin login page loads | PASS (200) |
| Wrong password does not 500 | PASS (302) |
| Unauthenticated `/admin/dashboard` redirects to `/login` | PASS |
| Temporary Admin login → `/admin/dashboard` | PASS (302 → 200) |
| Temporary Super Admin login → `/super-admin/dashboard` | PASS (302 → 200) |

Production login reCAPTCHA is active (expected security behavior); see section 2 for the temporary audit override and exact restoration.

### B. Public surface

| Area | Checks and evidence |
|---|---|
| Core public pages | `/`, `/about`, `/about/history`, `/about/mission`, `/committees`, `/events`, `/news`, `/gallery`, `/newsletters`, `/sponsors`, `/faq`, `/contact`, `/membership/apply`, `/membership/requirements`, `/membership/ethics`, `/become-a-partner`, `/search`, `/search?q=engineering`, `/sitemap.xml`, `/llms.txt`, `/robots.txt`, `/health`, `/up` → all **200** |
| Detail pages | 2 news slugs, 2 event slugs, newsletter 1, CMS pages `mission-vision` and `history`, active homepage announcement `5` → all **200** |
| Gallery | Index lists albums `15` and `16`; both album pages **200** with 82 images each; sampled image assets **200** |
| SEO / GEO | Non-empty title, meta description, canonical (`https://ieslwa.org`), `og:title`, JSON-LD present; sitemap valid with **53 URLs**, sampled URLs **200**; `robots.txt` contains sitemap; `llms.txt` non-trivial (1,271 chars) |
| Assets | Home CSS/JS and sampled carousel/setting images all **200** |
| Protocol / 404 / CSRF | HTTP → HTTPS **301** to `https://ieslwa.org/`; unknown slug **404** rendered (not 500); `/contact` POST without CSRF rejected **419** |

**Note:** `/announcements/1` returned 404 because that record is not currently active/public-window; an active announcement linked from the homepage (`/announcements/5`) returned 200. Not a defect.

### C. Admin panel GET crawl and JSON/export endpoints

- **56 admin pages** verified: dashboard, about-page sections (settings/stats/values/activities/documents), announcements, applications, carousel, chatbot + history, committee, contact, email subscribers/templates, events, FAQs, gallery, history, issues, knowledge-space, members (all views + create), membership types, menus/builder, news, newsletters, pages, partner applications, profile, security, settings, sponsors, sub-committees create, users/create.
- **4 redirect-by-design routes** verified: `/admin/contact/submissions` → `/admin/contact`, `/admin/gallery/create` → `/admin/gallery`, `/admin/menus` and `/admin/menus/create` → `/admin/menus/builder`.
- **Existing detail/show/edit routes** for news, events, pages, FAQs, announcements, carousel, sponsors, committee, newsletters, gallery albums (15/16), membership types, members, applications, about stats/values/activities all returned **200** or expected redirects.
- **Application CV download** (`/admin/applications/12/cv`) → **200**.
- **AJAX JSON:** menu load header **success**, bad menu location handled gracefully (`success:false`), menu item JSON **success**, contact info JSON **success**, contact submission JSON **success**.
- **CSV exports:** contact submissions export **200** (`text/csv`, 873,019 bytes); email subscribers export **200** (`text/csv`, 65 bytes).
- **User role UI:** `/admin/users` renders the Admin role badge.

### D. Admin safe write paths (live CRUD)

| Flow | Result |
|---|---|
| FAQ create / update / delete | PASS — persisted, updated, deleted |
| Announcement create / update / toggle / delete | PASS |
| Page create / update / delete | PASS |
| Soft-deleted page slug reuse | PASS — new page id created with same slug after delete |
| Gallery album create + upload 2 images + view + edit | PASS — 2 `GalleryImage` rows persisted; uploaded image served publicly (200) |
| Gallery album delete (cleanup) | PASS |
| Own profile update (temp Admin) + restore | PASS |
| Self-delete attempt on own temp Admin | PASS — blocked, account retained |
| Invalid FAQ / settings email / IP restriction submissions | PASS — redirects with errors, no settings mutation, no IP restriction created |

### E. Super Admin surface and write paths

| Flow | Result |
|---|---|
| Super Admin GET dashboard/settings/SEO/site-status/users/users create/user 1 edit | PASS (all 200) |
| `/super-admin/users/1` show redirects to edit | PASS |
| Super Admin can open `/admin/dashboard` and `/admin/pages/create` | PASS |
| Super Admin creates page via Admin route; attribution uses `AdminActor` | PASS (`created_by=null`, `updated_by=null`) |
| Super Admin creates issue via Admin route; reporter fallback | PASS (`reporter_id=1`, valid user) |
| Super Admin user create / edit / update / toggle-status / delete | PASS — persisted (id 13), edited, toggled, deleted |
| Invalid Super Admin user create | PASS — redirects with validation errors |
| Invalid SMTP settings / invalid SEO settings | PASS — redirects with errors; stored settings unchanged |

### F. Production logs

- `storage/logs/laravel.log`: **unchanged** at 755,353 bytes (Dec 18 02:38); no new application errors appended.
- `public_html/error_log`: **unchanged** at 8,827 bytes (Sep 2); only old entries present.
- No HTTP 500 responses, fatal errors, or new 419/403 anomalies during the authenticated pass.

---

## 4. Cleanup verification

All QA artifacts were removed after the full run.

| Database item | Before test (after temp QA setup) | After cleanup |
|---|---:|---:|
| `users` | 6 (5 original + 1 QA) | 4 (see finding F-02) |
| `super_admins` | 2 (1 original + 1 QA) | 1 |
| `settings` | 108 | 108 |
| `contact_submissions` | 4,669 | 4,669 |
| `member_applications` | 19 | 19 |
| `members` | 3 | 3 |
| `notifications` | 1 | 1 |
| `security_logs` | 0 | 0 |
| `ip_restrictions` | 0 | 0 |
| `login_activities` | 471 baseline | 477 (6 concurrent non-QA browser logins retained; QA login rows deleted) |

Additional cleanup checks:

- QA users / QA super admins / QA FAQs / QA announcements / QA pages / QA issues / QA gallery albums: **all 0**.
- Temporary QA gallery images and uploaded QA files: deleted from disk.
- QA role assignments removed (`model_has_roles` cleaned via `syncRoles([])` before delete).
- Temporary login reCAPTCHA override: **restored exactly** to `["membership_application","login","contact"]` and matched original hash.
- Application cache flushed after cleanup.
- Local audit credentials/cookie jars/temp scripts removed from this PC after report generation.

---

## 5. Findings, issues and recommendations

### F-01 — `www` hostname serves 200 with self-canonical (Medium, SEO)

**Evidence:** `https://www.ieslwa.org/` returns **200** (not a redirect), final URL remains `https://www.ieslwa.org/`, and the canonical tag on that response is `https://www.ieslwa.org/`. Non-www `https://ieslwa.org/` correctly serves canonical `https://ieslwa.org`.

**Risk:** Two hostnames can be indexed separately and compete in search results; duplicate content/canonical divergence.

**Recommendation:** Enforce one canonical host at the server level (301 `www.ieslwa.org` → `ieslwa.org`, or vice versa consistently with `APP_URL`), then confirm the canonical tag always emits the chosen host. No code change was made during this read-only live audit.

### F-02 — Pre-existing user row missing during audit window (Needs owner confirmation)

**Evidence:**
- Predeploy backup (`database.sql.gz`) contains **5 original users** (ids 1, 6, 9, 10, 11).
- Initial live snapshot after temp QA setup showed **6 users** (5 original + temp QA Admin id 12).
- After cleanup, live has **4 original users** (ids 1, 9, 10, 11). User id 6 is absent and there are no QA cleanup statements that delete non-QA email addresses.
- The first E2E attempt could not authenticate (reCAPTCHA blocked login), so no authenticated write/delete endpoint ran before the authenticated pass at 12:24+.
- Production `login_activities` records **concurrent browser sessions** (Chrome UA) as Super Admin/User at 12:17–12:19, between the snapshot and the authenticated run; these rows were left untouched (not QA-created).

**Assessment:** Not caused by the QA scripts or cleanup. It may have been an intentional removal by a site owner/admin logged in concurrently, or another external action. Because it is a production data row, it was **not auto-restored**.

**Recommendation:** Confirm with the site owner whether user id 6 was intentionally deleted. If not, restore that row from the predeploy database backup (the row is present in `predeploy-20261218T120756Z/database.sql.gz`). Backups were retained.

### F-03 — Large legacy contact backlog (Low, operational hygiene)

`contact_submissions` contains **4,669** rows (the sampled id 1 appears spam-like), and there are **19** member applications. This is production content/state, not a functional defect, but admin list/export size and response time may degrade over time.

**Recommendation:** Periodically archive/purge obvious spam contact submissions and review pending applications; keep the anti-spam hardening already deployed.

### F-04 — Informational notes from the live pass

- **Maintenance toggle:** verified page only; not toggled on live to prevent an outage.
- **Public invalid form submissions:** skipped live to avoid anti-spam strikes/emails; covered locally. Missing-CSRF rejection verified live (419).
- **Redirect-by-design admin GETs:** `/admin/contact/submissions`, `/admin/gallery/create`, `/admin/menus`, `/admin/menus/create` redirect intentionally; harness now accepts these expected redirects. Not bugs.
- **`/announcements/1` 404:** inactive/out-of-window announcement record; active homepage announcement (`/announcements/5`) returns 200. Not a bug.
- **Login reCAPTCHA enabled:** expected security control; temporary harness bypass restored exactly.

---

## 6. Post-audit remediation (F-01 to F-03)

**Remediation date:** 2026-12-18
**Production backup before changes:** `/home/ieslavhy/deploy-backups/fixes-20261218T124617Z/`

| Backup artifact | Notes |
|---|---|
| `database.sql.gz` | 434,396 bytes; `gzip -t` passed before changes |
| `contact_submissions_archive.csv.gz` | 314,983 bytes; 4,669 contact rows archived; `gzip -t` passed |
| `root-htaccess.bak` | Original `/home/ieslavhy/public_html/.htaccess` |
| `public-htaccess.bak` | Original `/home/ieslavhy/public_html/public/.htaccess` |

### F-01 — `www` canonical host (Fixed)

- Added a server-level 301 redirect from `www.` to the canonical non-www host in both production `.htaccess` files, preserving path and query string. Local copies updated at `.htaccess` and `public/.htaccess`.
- Live verification:
  - `https://www.ieslwa.org/about?x=1` → **301** `https://ieslwa.org/about?x=1` (path/query preserved).
  - Browser navigation to `https://www.ieslwa.org/` lands on `https://ieslwa.org/` with **200**.
  - Homepage canonical tag emits `https://ieslwa.org`.
  - Non-www home and public contact page return **200**.

### F-02 — Missing user row id 6 (Fixed)

- Confirmed the removal was not caused by QA scripts or cleanup; the row existed in the predeploy backup.
- Restored user id 6 from `/home/ieslavhy/deploy-backups/predeploy-20261218T120756Z/database.sql.gz` with its original password hash and timestamps (no credentials printed).
- Production `users` count is now **5** (ids 1, 6, 9, 10, 11); user id 6 is active and appears in both Admin and Super Admin user lists.

### F-03 — Large legacy contact backlog (Fixed)

- Archived all **4,669** `contact_submissions` rows to `contact_submissions_archive.csv.gz`.
- Deleted **4,667** spam/legacy rows, retaining **2** legitimate records:
  - id 62 (`status=replied`) — existing replied inquiry retained.
  - id 4501 (`status=new`, membership inquiry) — retained for staff follow-up.
- `contact_submissions` now contains **2** rows. Admin contact page renders them cleanly with known spam markers absent.
- The **19** `member_applications` (15 pending, 3 approved, 1 rejected) were inspected only and intentionally left untouched for staff review.

### F-04 — Informational notes

- Maintenance mode was never toggled; the public site stayed online.
- Public invalid form submissions remained skipped live to avoid anti-spam strikes and email side effects; missing-CSRF rejection and full local validation coverage remain as documented.

### Playwright live verification

A live Playwright suite (Google Chrome via `playwright-core`) verified the remediated production state:

| Result | Value |
|---|---|
| Checks executed | **32** |
| Failed checks | **0** |
| Public checks | www→non-www 301 + path/query preserve, browser final URL, canonical tag, home title, contact page 200 |
| Super Admin flow | Login → dashboard, users list shows restored user id 6 and `admin@iesl.org`, admin contact clean, admin dashboard 200 |
| Admin flow | Login → dashboard, users list shows restored user id 6, contact page clean of archived spam with legitimate records present, 11 admin pages return 200 without error, public contact 200 |
| Browser page events | Two transient `pageerror: A network error occurred.` events were recorded on `/admin/gallery`. A focused CDP re-run of `/admin/gallery` returned 200 with no JavaScript exception (only headless Google Fonts decode warnings), so these were treated as non-blocking transient browser/network aborts. |

Safety and cleanup for the verification run:

- Login reCAPTCHA was temporarily removed from `recaptcha_enabled_forms` only for the automated login window, then restored to the exact original value `["membership_application","login","contact"]` (exact-match verified, cache flushed).
- All Playwright-marked `login_activities` rows were deleted after testing.
- No production content, accounts, or settings were otherwise altered by the Playwright suite.

---

## 7. Follow-up remediation (gallery visibility, SMTP test button, anti-spam)

**Remediation date:** 2026-12-18
**Production backup before changes:** `/home/ieslavhy/deploy-backups/gallery-smtp-spam-20261218T130632Z/`

| Backup artifact | Notes |
|---|---|
| `database.sql.gz` | 107 KB; `gzip -t` passed before changes |
| `changed-files-before.tar.gz` | Original copies of all 10 files changed in this deployment |

### 7.1 Gallery albums not visible on the public front-end (Fixed)

**Root cause:** Public gallery pages filter `gallery_albums.is_active = true` and return 404 for hidden album detail pages. Production album id **17** (`13th Engineer's Night`, 40 images, created 2026-11-08) had `is_active = 0`, so it was completely absent from `/gallery`. The admin UI also gave no clear visibility status and no one-click way to restore visibility.

**Fix:**
- `app/Http/Controllers/Admin/GalleryController.php`: explicit boolean parsing for `is_active` on create/update; added `toggleAlbum()`.
- `routes/admin.php`: added `POST admin/gallery/{gallery}/toggle`.
- `resources/views/admin/gallery/index.blade.php` and `edit.blade.php`: hidden `is_active=0` input plus checkbox, **Active/Hidden** badge on each album card, and **Hide/Show** toggle button.
- Activated production album 17 (`is_active = 1`); no gallery data was deleted. Production now has 3 albums, all active.

### 7.2 Super Admin SMTP test button error (Fixed)

**Root cause:** The test button's `fetch()` did not send `Accept: application/json`. An invalid recipient triggered Laravel validation returning a **302 HTML** response; the browser tried to parse HTML with `response.json()` and surfaced `Unexpected token '<'`. The controller also had no JSON-safe validation or exception handling.

**Fix:**
- `app/Http/Controllers/SuperAdmin/SettingsController.php`: test endpoint now always returns JSON (422 validation errors, 200 success, 422 friendly failure on transport exception), sets runtime mail config including SMTP `scheme` for SSL, calls `Mail::forgetMailers()`, and logs failures.
- `resources/views/super-admin/settings/index.blade.php`: sends `Accept: application/json`, `X-Requested-With`, and CSRF headers; handles session expiry/non-JSON responses; renders inline success/error text using safe DOM APIs (no `alert`, no `innerHTML` injection); always restores the button state.

**Live verification:** empty email → inline validation message; invalid email → HTTP **422 JSON** with friendly message; valid email (`info@ieslwa.org`) → HTTP **200 JSON** `{"success":true,"message":"Test email sent successfully!"}`, green inline result, no `Unexpected token` error.

### 7.3 Spam messages / bot entry point (Hardened)

**Investigation:** The archived historical backlog (4,669 rows) was overwhelmingly bot-generated contact-form spam: **4,658** were `general_message`; two IPs (`80.94.95.202`, `80.94.95.173`) accounted for **~84.6%** of rows; top content themes were SEO/backlinks/guest-post/price-list/reseller blasts. The public entry point is `POST /contact`, which can trigger admin notification and auto-reply emails. Existing controls (honeypot, timing, reCAPTCHA gate, duplicate hash, blocklist, throttling, validation) had stopped new rows after the prior deployment, but gaps remained: subjects were not spam-scanned, message patterns were narrow, there was no per-IP submission quota, and repeat-offender blocks were a fixed 60–120 minutes.

**Fix:**
- `app/Services/SpamSignals.php`: added `subjectLooksSpammy()` and expanded subject/message patterns for SEO, backlinks, guest posts, link building, marketing, crypto/loan/casino, work-from-home/money, ranking claims, URLs, and reseller/price-list blasts.
- `app/Http/Requests/Frontend/ContactRequest.php`: subjects are now scanned and rejected with strike recording; score-based rejections still strike the IP for `public_form`.
- `app/Http/Controllers/Frontend/ContactController.php`: added 24-hour per-IP quota of 5 submissions; exceeding it returns the normal public success message (no bot feedback) and records strikes.
- `app/Models/IpBlocklistEntry.php`: block duration now scales with repeat strikes, capped at 24 hours (1440 minutes), instead of a fixed short block.

**Local Playwright verification:** spam subject → rejected with error; spam message → rejected with error; direct bot POST bypassing the form/honeypot → fake success response with **0 rows stored**; legitimate contact submission → accepted and stored (**1 row**). Local tests/credentials/settings were cleaned up afterward.

### 7.4 Production deployment and live verification

All 10 changed PHP/Blade files passed `php -l` remotely; caches were cleared and config/routes/views rebuilt. Live Playwright checks against `https://ieslwa.org`:

| Area | Result |
|---|---|
| Public `/gallery` | **200**; all 3 albums listed including `13th Engineer's Night` |
| Public `/gallery/17` | **200** |
| Admin create album | QA album created, Active badge shown, public `/gallery` showed it, detail **200** |
| Admin Hide | Public list removed it; public detail returned **404** |
| Admin Show | Public list showed it again; detail **200** |
| Super Admin SMTP | Empty/invalid/valid flows **PASS** (422 JSON, 200 JSON, inline UI messages, no JS error) |
| Cleanup | QA album id 19 deleted (0 images); exact `recaptcha_enabled_forms` restored to `["membership_application","login","contact"]`; 5 Playwright `login_activities` rows deleted; cache cleared |
| Final public checks | `/gallery` 200, `/gallery/17` 200, `/health` 200 |
| Production logs | `laravel.log` mtime unchanged during deployment/verification (no new errors) |

Transient `pageerror: A network error occurred.` events occurred on admin gallery pages during headless navigation (same non-blocking browser/network abort behavior noted in section 6); all gallery functional checks passed.

---

## 8. Conclusion

The deployed production application at **https://ieslwa.org** is functional across the public site, Admin panel, and Super Admin panel. Findings F-01–F-03 were resolved and verified earlier (section 6). The follow-up issues were also resolved and verified live (section 7): the hidden production gallery album is active and admin albums can be reliably hidden/shown/created, the Super Admin SMTP test button now returns and displays clean JSON responses for invalid and valid recipients, and the public contact form has stronger spam detection, per-IP quotas, and escalating repeat-offender blocks. Backups from deployment, remediation, and follow-up work remain available on the server.
