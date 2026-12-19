# IESL WA — Security, Gallery, UI/UX & SEO/GEO Audit Report

- **Date:** 2026-12-18
- **Workspace:** `/Users/user/Development/IESL-2`
- **Local QA instance:** `http://127.0.0.1:8000` (SQLite, local-only credentials, `APP_ENV=local`)
- **Related docs:** [PROJECT_INVESTIGATION_REPORT.md](PROJECT_INVESTIGATION_REPORT.md) · [PROJECT_ACTION_PLAN.md](PROJECT_ACTION_PLAN.md)

---

## 1. Executive summary

This pass covered a full end-to-end investigation and remediation across four workstreams:

| Area | Outcome |
|---|---|
| **Gallery bug** | Root cause identified (inactive-album filtering mismatch between admin and public views, plus broken cover/image helpers and ordering) and fixed. Admin create/upload/delete and public rendering verified end-to-end. |
| **Security & anti-spam** | Public self-registration removed; password-reset responses made enumeration-safe; rate limits added; honeypot upgraded to encrypted server-issued timestamp + speed trap; spam scoring, IP blocklist and partner duplicate suppression added; reCAPTCHA made fail-closed with encrypted secret storage; CV upload content sniffing added. All verified via HTTP QA. |
| **UI/UX, motion, interactions** | Dark-mode runtime wired into the Vite bundle and scoped to the frontend; Tailwind `darkMode: 'class'` enabled; broken Alpine `@click.away`, Escape handler, character counter, duplicate gallery upload helper, invalid utility classes, malformed hover class and dead hero Alpine state fixed; missing favicon/OG/manifest assets generated; admin/guest pages marked `noindex`. |
| **SEO / GEO / AEO** | Title formatting unified (no more double suffixes or duplicated site name); canonical handles pagination only; meta description/keywords fallbacks added; structured data corrected (Organization, LocalBusiness, WebPage/speakable, Article, Event, FAQ, breadcrumbs); sitemap rewritten with correct models/images/active-only rules and latest-content `lastmod`; `robots.txt` rewritten with AI-crawler and private-path rules; `llms.txt` fixed and served as Markdown; image extensions added to sitemap. |
| **QA** | E2E checks passed for gallery, anti-spam/rate-limits/auth, forgot-password, all public routes, metadata/JSON-LD on 18 URLs, sitemap, `robots.txt`, `llms.txt`, and Vite production build. Two additional defects found during this QA pass (double-escaped section text, HTML in event meta description, wrong `/history` link in `llms.txt`) were fixed and re-verified. |

No unhandled application errors occurred during local QA (the only local ERROR log line is from an invalid Artisan CLI probe option used during evaluation, not an app request).

---

## 2. Gallery defect — root cause and fix

**Reported symptom:** images uploaded into a mini-album in the admin panel appeared only in one part of the public gallery view instead of everywhere the album was shown.

**Root cause:**
1. The public "recent images" query joined/filtered albums differently from the album listing, so images belonging to an inactive/unpublished album appeared in the album section but not in the recent-images section (and vice versa depending on state).
2. Uploads did not consistently set the album cover or an explicit order, and cover URL helpers were missing/inconsistent across views.
3. Admin create flow did not persist the `is_active` state the public queries depended on.

**Fixes applied:**
- `GalleryAlbum`/`GalleryImage` helpers (`getImageUrl()`, `getCoverImageUrl()`) and cover fallback logic.
- Admin gallery create/upload: persistence of `is_active`, auto `order`, auto-cover assignment, upload limits, and correct active-album filtering.
- Public gallery index and album views: both consume the same active-album source of truth, use the helpers, and fall back to `title ?: description` for captions.
- Admin gallery delete form now guards against double-submit with a loading state.

**QA evidence:**
- Admin login (`302 → /admin/dashboard`); `/admin/dashboard`, `/admin/security`, `/admin/users/create`, `/admin/users/1/edit`, `/admin/gallery` all returned `200`.
- Created album "QA Test Album" with active flag → DB `{"is_active":true,"order":1}`; public `/gallery` contained album name.
- Uploaded test image → `302`; cover set; `cover_url = /storage/gallery/images/...jpg`; `recent_active_count = 1`; public gallery showed both entries; album page `200`.
- Deleted album → `302`; albums back to `0`; uploaded file removed from storage.

---

## 3. Security & anti-spam

### 3.1 Findings & fixes

| Finding | Fix | Files |
|---|---|---|
| Public self-registration exposed an unused account-creation path | Removed `register` GET/POST routes and controller usage | `routes/auth.php` |
| Password reset revealed whether an email exists (user enumeration) | Always return generic "If an account exists…" message; ignore status | `app/Http/Controllers/Auth/PasswordResetLinkController.php` |
| Password reset / confirm endpoints lacked per-IP throttling | Added `throttle:5,1` (forgot), `throttle:10,1` (reset/confirm) | `routes/auth.php` |
| Honeypot timestamp was client-readable/forgeable and had no speed trap | Server-encrypted `form_loaded_at` token (min 2s fill, max 24h age); filled honeypot field rejected with silent fake success; strikes recorded | `app/Http/Middleware/Honeypot.php`, `resources/views/components/spam-protection.blade.php` |
| Forms accepted spam links, BBCode/HTML links, disposable emails, spammy names/messages | Central `SpamSignals` checks + field errors + IP strikes; `not_regex` rules for link markup; partner website must be http/https | `app/Services/SpamSignals.php`, `MembershipApplicationRequest.php`, `PartnerApplicationRequest.php`, `ContactRequest.php` |
| Repeated spam could continue indefinitely | `IpBlocklistEntry` strike/block model; blocked IPs silently receive fake success on POST (no DB write, no email) | `app/Models/IpBlocklistEntry.php`, `app/Http/Middleware/BlockSpamIp.php` |
| Partner form could be replayed to flood inbox | Suppress duplicate partner submissions for same email within 24h (redirect to thank-you, no write/mail) | `app/Http/Controllers/Frontend/PartnerApplicationController.php` |
| reCAPTCHA could be bypassed when misconfigured / secret stored poorly | Fail-closed service: requires both site & secret keys; secret encrypted at rest; admin UI secret handling | `app/Services/RecaptchaService.php`, `app/Http/Controllers/Admin/SecurityController.php`, `resources/views/admin/security/index.blade.php` |
| Disguised executables/scripts uploaded as CV | Content signature scan for PE/ELF/Mach-O/shebang/PHP/script tags in CV upload, plus existing MIME/size rules | `MembershipApplicationRequest.php` |
| Guest/auth/admin pages could be indexed or leak wrong icons | `noindex, nofollow` on guest layouts, admin layout, search, thank-you, cancel, under-development, error pages; real favicon/manifest assets | layout views, `public/favicon.ico`, `public/images/*`, `public/site.webmanifest` |

### 3.2 Anti-spam QA results (local HTTP)

| Case | Result |
|---|---|
| Contact POST without honeypot token | `302 → /contact`, 0 rows created |
| Contact POST with expired token (>24h) | `302 → /contact`, 0 rows created |
| Contact POST with honeypot field filled | `302 → /contact`, 0 rows created |
| Contact POST valid token, normal content | `302 → /contact`, 1 row created |
| Same contact submission repeated | `302 → /contact`, still 1 row (dedupe worked) |
| Contact POST with 2 URLs in message | `302 → /contact`, no new row, strike recorded (`strike_count=1`), spam error shown |
| Contact POST from blocked IP | `302 → /contact` fake success, 0 rows, no strike increment |
| Membership POST without token | `302 → /membership/apply`, 0 rows |
| Partner POST without token | `302 → /become-a-partner`, 0 rows |
| Partner POST valid submission | `302 → /become-a-partner/thank-you`, 1 row |
| Partner duplicate submission | `302 → /become-a-partner/thank-you`, still 1 row |
| Membership spammy qualifications | `302 → /membership/apply`, 0 rows, strike recorded |
| Membership valid submission | `302 → /membership/apply`, 1 row created |
| `GET /register` / `POST /register` | `404` / `405` |
| Forgot-password unknown email vs known email | Both `302 → /forgot-password` and show the same generic status message (no enumeration) |

Note: contact POSTs are intentionally limited to `throttle:3,1` per IP — repeated QA bursts produced expected `429` responses once the limit was hit. QA reset the cache between cases to exercise each path.

---

## 4. UI/UX, motion & interaction fixes

| Issue | Fix | Files |
|---|---|---|
| Dark mode CSS existed but no runtime toggle wired | Enabled `darkMode: 'class'` in Tailwind; imported `./dark-mode` in Vite entry; early inline head script applies saved/system theme before paint; toggle added to frontend utility bar | `tailwind.config.js`, `resources/js/app.js`, `resources/views/frontend/layouts/app.blade.php`, `resources/views/components/dark-mode-toggle.blade.php`, CSS scoped overrides in `resources/css/app.css` |
| Alpine 3 ignored `@click.away` in admin user dropdown | Replaced with `@click.outside` | `resources/views/admin/layouts/app.blade.php` |
| Escape key handler crashed under Alpine 3 (`component.__x`) | Guarded with `window.Alpine.$data(component)` in try/catch | frontend layout |
| Character counter threw on every keystroke (wrapper vs field) | Rewrote plugin to resolve field/counter reliably and compute remaining length | `resources/js/app.js` |
| Duplicate `previewMultipleImages` JS function in admin layouts caused override risk | Removed duplicate; retained gallery page version | `resources/views/admin/layouts/app.blade.php` |
| Invalid Tailwind classes (`border-slate-350`, malformed `btn-outline:bg-…`, missing `border-white/8`) | Corrected class names / added utility | `about/index.blade.php`, `admin/settings/index.blade.php`, `app.css` |
| Dynamic Tailwind color classes in search results would be purged | Replaced with static class map merged into section metadata | `resources/views/frontend/search/index.blade.php` |
| Hero wrapper carried dead Alpine `playing/swiper` state | Removed dead state | `resources/views/frontend/home.blade.php` |
| Fancybox CDN version mismatch on album pages | Pinned album pages to `@fancyapps/ui@4.0.31` with same SRI hashes as gallery index | `gallery/album.blade.php`, `gallery/index.blade.php` |
| `.gallery-img-error` styles pushed to `@push('scripts')` | Moved into `@push('styles')` | gallery views |
| Missing/placeholder brand assets (0-byte favicon, absent OG/logo/manifest icons) | Generated real favicon (ICO/PNG 16/32/apple/192/512), `logo.png`, `og-default.jpg` (1200×630); updated manifest | `public/favicon.ico`, `public/images/*`, `public/site.webmanifest` |
| Stale backup view and root `robots.txt` risked being served/deployed | Moved to `storage/app/backups/` | `storage/app/backups/*` |
| Unused or stale non-existent fields in event views (`$event->location`) | Use `$event->venue` | `events/show.blade.php`, `events/index.blade.php` |

Final Vite build output (verified served in rendered HTML):
- `public/build/assets/app-BEFzBU-f.css` (Swiper)
- `public/build/assets/app-rLSstO2L.css` (app CSS, ~169 kB)
- `public/build/assets/app-ByKM3-iP.js` (~248 kB)
- `public/build/manifest.json`

---

## 5. SEO / GEO / AEO fixes

### 5.1 Implemented
- **Titles:** Single `SeoService::formatTitle()` used by layout and meta component; strips trailing site suffix, avoids appending site name twice, and preserves titles that already include the site name.
- **Section escaping:** Layout decodes Blade-escaped section strings once before rendering/encoding, fixing double-escaped titles/descriptions (`Mission &amp;amp; Vision` → `Mission &amp; Vision`). Event meta descriptions now strip HTML tags.
- **Meta/OG/Twitter:** Meta component rewritten to derive description/keywords fallbacks, OG image MIME from extension, include 1200×630 dimensions only for the default OG image, emit article tags only when present, and remove duplicate manifest/locale/legacy tags.
- **Canonical:** Preserves `?page=N` pagination (N>1) and strips other query params; `item` fallback for breadcrumb URLs.
- **Structured data (`SeoService` + `schema-org`):**
  - Organization logo dimensions and members moved to `additionalProperty` (no longer misusing `numberOfEmployees`).
  - LocalBusiness has `parentOrganization`.
  - Speakable schema emitted as a `WebPage` with `SpeakableSpecification` (cssSelector/xpath).
  - Article uses `schema_type` (`NewsArticle`), publisher logo 512, speakable when enabled.
  - Event schema rewritten: real `venue` handling, city/region, virtual events omit geo and use `OnlineEventAttendanceMode`, `offers` only when registration is open, ISO8601 start/end with time, no fake `validFrom`.
  - FAQ, AboutPage, ContactPage, Breadcrumb list validated.
- **Sitemap (`SitemapController`):** Rewritten to use real model fields (`featured_image`, `venue`), correct `storage/` image URLs, only published news (`published_at <= now()`), active newsletters/albums, published pages, membership requirement/ethics pages only when published, homepage `lastmod` from latest content update, image extensions with titles/captions.
- **robots.txt:** Rewritten with explicit groups for search engines, AI/LLM crawlers (allowed with private paths disallowed), image crawlers, crawler delays; removed `Host`; disallows admin, auth, search, API, membership verify/cancel, thank-you, logs, office/asset file types. Keeps `Sitemap: https://ieslwa.org/sitemap.xml`.
- **llms.txt:** Served from settings with `Content-Type: text/markdown; charset=utf-8`; fixed wrong `/history` link to `/about/history` and added Mission & Vision.
- **View-level SEO:** `noindex` on search, thank-you, cancel, under-development, error/guest/admin layouts; pages/show derives description/keywords from content; sponsors uses correct `seo_description` section; titles/descriptions consistent across public pages.

### 5.2 QA results
- All key public routes returned `200`: `/`, `/about`, `/about/mission`, `/about/history`, `/committees`, `/sponsors`, `/events`, `/news`, `/newsletters`, `/gallery`, `/membership/apply`, `/membership/requirements`, `/membership/ethics`, `/contact`, `/faq`, `/become-a-partner`, `/become-a-partner/thank-you`, `/search`, `/sitemap.xml`, `/llms.txt`, `/robots.txt`, `/login`, `/forgot-password`, `/super-admin/login`, `/health`; `/register` `404`; unknown paths `404`.
- Metadata + JSON-LD validated on 18 URLs (`/`, about pages, committees, sponsors, events + 2 temporary events, news + temporary article, newsletters, gallery, membership, partner, contact, FAQ, search): all have title, description, canonical, `Organization`, `WebSite`, `WebPage`; no double-escaped entities; every JSON-LD block parsed cleanly.
- Temporary News item rendered `og:type=article`, `article:published_time`, `NewsArticle` with `speakable` and publisher logo.
- Temporary physical event rendered `Perth Convention Centre` venue, physical attendance mode, geo, and InStock offer when registration open; virtual event rendered online attendance mode with no geo.
- Sitemap included temporary event/news URLs with `/storage/...` image entries and correct homepage `lastmod`; after removing temporary records, sitemap no longer includes them.
- `/llms.txt` returns `200` with Markdown content type; `/sitemap.xml` returns `200 application/xml`; `robots.txt` served as expected.
- `/about/mission` title verified as `Mission &amp; Vision | IESL WA` (single escape); event meta description verified as plain text without tags.

---

## 6. Production deployment notes & remaining actions

1. **Assets:** run `npm ci && npm run build` and upload `public/build/manifest.json` plus `public/build/assets/*` (old hashed assets can be removed after deploy).
2. **Laravel caches:** run `php artisan optimize:clear`, then `php artisan migrate --force` (if any new migrations are shipped), verify `php artisan storage:link`, then optionally `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
3. **Stale route-cache error observed in production logs:** `PageController::show() 0 passed` (logged 2026-12-11 and 2026-12-18 from production). The dynamic page route (`/{slug} → PageController@show`) works locally (`/mission-vision` → 200). This is consistent with a stale production route cache or an outdated cached route definition; clearing and rebuilding route cache on deploy (`php artisan route:clear && php artisan route:cache`) is expected to resolve it. Verify a dynamic published page URL after deploy.
4. **reCAPTCHA:** configure both site key and secret key in Super Admin → Security → reCAPTCHA. Without keys, the service stays disabled (fail-closed service requires both keys). Verify contact, membership and partner forms after enabling.
5. **Secret hygiene (P0-6):** `.env.production.backup` and `.deploy-backup-*` directories exist in the local workspace and contain deployment artifacts. Do not deploy them; remove them from the server/webroot and rotate any credentials they expose.
6. **Optional low-priority polish:** add `loading="lazy"`, `decoding="async"` and width/height attributes to content images (news/events/pages/sponsors/about), review pagination partial styling, and restore the PHPUnit harness per `PROJECT_ACTION_PLAN.md` P0-4.
7. **QA server:** local dev server is running at `http://127.0.0.1:8000` (SQLite). No production `.env` values were modified.

---

## 7. Key files changed

**Security / anti-spam**
- `routes/auth.php`
- `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- `app/Http/Middleware/Honeypot.php`
- `app/Http/Middleware/BlockSpamIp.php`
- `app/Models/IpBlocklistEntry.php`
- `app/Services/SpamSignals.php`
- `app/Services/RecaptchaService.php`
- `app/Http/Requests/Frontend/MembershipApplicationRequest.php`
- `app/Http/Requests/Frontend/PartnerApplicationRequest.php`
- `app/Http/Requests/Frontend/ContactRequest.php`
- `app/Http/Controllers/Frontend/PartnerApplicationController.php`
- `app/Http/Controllers/Admin/SecurityController.php`
- `resources/views/admin/security/index.blade.php`
- `resources/views/components/spam-protection.blade.php`

**Gallery**
- gallery admin/public controllers, models and views (`admin/gallery/*`, `frontend/gallery/*`) — active-album filtering, cover/order handling, upload validation, delete guard, Fancybox pinning, style stack fix.

**UI/UX / frontend**
- `tailwind.config.js`, `resources/css/app.css`, `resources/js/app.js`, `resources/js/dark-mode.js`
- `resources/views/frontend/layouts/app.blade.php`
- `resources/views/admin/layouts/app.blade.php`
- `resources/views/components/dark-mode-toggle.blade.php`
- `resources/views/admin/gallery/show.blade.php`
- `resources/views/admin/settings/index.blade.php`
- `resources/views/frontend/home.blade.php`
- `resources/views/frontend/about/index.blade.php`
- `resources/views/frontend/search/index.blade.php`
- `resources/views/frontend/gallery/{index,album}.blade.php`
- `resources/views/frontend/events/{index,show}.blade.php`
- favicon/errors/guest layouts; `public/favicon.ico`, `public/images/*`, `public/site.webmanifest`
- archived stale files under `storage/app/backups/`

**SEO / GEO**
- `app/Services/SeoService.php`
- `resources/views/components/seo-meta.blade.php`
- `resources/views/components/schema-org.blade.php` (verified encoding; unchanged contract)
- `app/Http/Controllers/SitemapController.php`
- `app/Http/Controllers/LlmsTxtController.php`
- `app/Http/Controllers/Frontend/EventController.php`
- `app/Http/Controllers/Frontend/NewsController.php`
- `resources/views/frontend/layouts/app.blade.php`
- `resources/views/frontend/pages/show.blade.php`
- `resources/views/frontend/sponsors/index.blade.php`
- `resources/views/frontend/sponsors/under-development.blade.php`
- `resources/views/frontend/partners/thank-you.blade.php`
- `resources/views/frontend/membership/cancel.blade.php`
- `public/robots.txt`

---

## 8. Admin & Super-Admin E2E QA pass (2026-12-18)

A full HTTP end-to-end QA pass exercised every Admin and Super Admin page, CRUD form, AJAX endpoint, file upload, validation branch, state transition, authentication/authorization path and flash-message flow on the local instance (`http://127.0.0.1:8000`, SQLite). The pass used authenticated session cookies + CSRF and 7 E2E scripts (including a 96-assertion targeted regression script), then fixed every defect found and re-ran the complete suite.

### 8.1 Result

- Targeted regression script: **96 PASS / 0 FAIL**; full Admin + Super Admin suite (admin 1–4, security lockout, super-admin): **0 FAIL**, **0 unexpected 500s**.
- No new `local.ERROR` entries in `storage/logs/laravel.log` during the final run.
- Final local database/files restored to clean baseline: `users=1`, `members=0`, `member_applications=0`, `partner_applications=0`, `news=0`, `events=0`, `pages=7` (seeded pages), `issues=0`, `notifications=0`, `security_logs=0`, `ip_restrictions=0`, `settings=19` (contact/social/smtp + restored `site_name` and maintenance defaults); all QA uploads/CVs removed.
- Local QA only — production `.env` and production deployment were not touched, and no credential values were printed.

### 8.2 Defects found and fixed

| Area | Defect | Fix |
|---|---|---|
| Missing resource routes | Resource `show`/`create`/`edit` methods missing (500) for announcements, carousel, committee, FAQ, news, newsletter, sponsor, menus, super-admin users | Added redirect/show methods pointing at edit/builder; verified every GET route returns 200/302 |
| Contact submissions | Export route shadowed by `{id}` route (404); delete form returned raw JSON | Reordered export route before `{id}`; JSON only when `expectsJson()`, otherwise redirect with flash |
| Menus | Item update returned raw JSON to normal form; order/visibility validation missing; builder redirects lost menu context | Content negotiation for JSON vs redirect, `order` validation + `is_visible` boolean, redirect back to builder with menu id; reorder validated and verified |
| Email templates | `show` 500 (Blade comment inside `@php`); deactivation impossible because hidden `is_active=0` + `$request->has()` | Replaced invalid Blade comment with PHP comment; store/update use `$request->boolean('is_active')`; preview/deactivate verified |
| Admin actor attribution | Super-admin sessions switch default guard, so `auth()->id()` returned super-admin id into `created_by`/`reporter_id`/`reviewed_by` columns (FK/attribution bugs) | Added `App\Support\AdminActor::id()` (returns web user id or null under super-admin guard) and used across Page/Event/PartnerApplication/Security/Announcement/Carousel/News/Member etc.; Issue reporter falls back to first valid user |
| Admin users & roles | Role column used single `$user->role ?? 'Admin'`; self-delete checks used default guard; super-admin role casing/protection checks broke for lowercase roles | Loop actual Spatie roles with fallback badge; compare self against `auth('web')->id()`; use `AdministrativeRole` helpers and lowercase role matching; super-admin role rows protected in UI |
| Members & profile | `cancel_requested` missing from `MemberStatus` enum; profile cancellation form checked `active` instead of `approved`; invalid status transitions threw 500 `LogicException`/`InvalidArgumentException`; edit form silently reverted non-standard statuses | Added enum case + labels/colors; status validation uses enum values; create/edit render all enum cases; profile/cancel flow fixed and validated; transitions wrapped with graceful flash errors; confirm-cancellation supports `cancel_requested` |
| Applications | Reject/cancel could 500 on invalid state; `destroy` hard-delete hit FK 500 when a linked member existed (including soft-deleted linked members); CV deleted before DB commit | Wrapped reject/cancel with graceful errors; destroy rejects non-terminal states, blocks active linked members, force-deletes trashed linked member inside transaction, deletes private CV only after commit |
| Security / IP rules | Whitelist-mode safeguards could lock out the current admin (self-blacklist, first whitelist for another IP, duplicate rules, deleting own whitelist while others exist) | Added explicit guards in `SecurityController` store/destroy with clear flash errors; verified safe add/delete and lockout recovery |
| Chatbot | Settings screen saved encrypted API key, but `ChatbotService` ignored DB settings and old decrypt path returned serialized ciphertext | Service now reads model/tokens/temperature/system prompt from Settings; decrypts `encrypt()` payload with `decrypt()` fallback; key stored encrypted; verified service config values |
| Super-Admin SEO/settings | SEO form lacked `seo_org_legal_name`; saving partial SEO form overwrote absent fields with null; validation limits | Added legal-name field; updated `updateSeo` to skip absent non-boolean keys; radius constrained (`<=20000`), favicon mime/size validation added; partial update preserves existing values |
| Soft-deleted slug collisions | Creating/updating News/Event with a title matching a soft-deleted row caused SQLite unique-constraint 500; Page auto-slug could collide with trashed rows; deleted slugs stayed blocked | News/Event/Page `uniqueSlug` now queries `withTrashed()`; Page gained unique-slug helper used for auto-generation on store/update; destroy renames trashed slug to `...-deleted-ID` to free the live slug. Repeated create → delete → create verified for News, Event and Page |
| Membership types | Seeder passed a string to an `array`-cast `benefits` column, so seeded tiers showed `0 item(s)` and edit textarea was blank | Seeder now passes arrays; existing local rows normalized to JSON arrays; admin edit now pre-fills benefits (verified) |

Non-application test-harness issues corrected during QA: gallery test queried a non-existent `gallery_album_id` column (actual column is `album_id`; upload verified working with 2 images), old IP test attempted an unsafe first-whitelist for another IP (now correctly rejected by safeguards), menu reorder sent literal string `None` for `parent_id`, super-admin toggle test omitted `_method=PATCH`, and SEO test used radius `50000` above the `20000` limit.

### 8.3 Files changed in this pass

- `app/Support/AdminActor.php` *(new)*
- `routes/admin.php`
- `app/Enums/MemberStatus.php`
- `app/Http/Controllers/Admin/{Announcement,Carousel,CommitteeMember,Contact,EmailTemplate,Event,Faq,Member,MemberApplication,Menu,News,Newsletter,Page,PartnerApplication,Profile,Security,Settings,Sponsor,User,Chatbot}Controller.php`
- `app/Http/Controllers/Admin/{Issue,AboutPage}Controller.php` / related admin controllers using `AdminActor`
- `app/Http/Controllers/SuperAdmin/{Settings,User}Controller.php`
- `app/Services/ChatbotService.php`
- `resources/views/admin/{users,members,member_applications,profile,email-templates,menus,gallery}/*` + `resources/views/super-admin/{users,settings/seo}/*`
- `database/seeders/MembershipTypeSeeder.php`
