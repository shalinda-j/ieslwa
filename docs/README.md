# IESL WA — Project Documentation

| Document | Purpose |
|---|---|
| [PROJECT_INVESTIGATION_REPORT.md](PROJECT_INVESTIGATION_REPORT.md) | Deep investigation of the codebase, architecture, data model, security posture, deployment state, and findings/risks |
| [PROJECT_ACTION_PLAN.md](PROJECT_ACTION_PLAN.md) | Prioritized roadmap (P0 → P3) with concrete tasks, acceptance criteria, and effort estimates |
| [SECURITY_UX_SEO_AUDIT_REPORT.md](SECURITY_UX_SEO_AUDIT_REPORT.md) | Security/anti-spam, gallery defect, UI/UX and SEO/GEO fixes plus the Admin/Super-Admin E2E QA pass (section 8) with QA evidence and deployment notes |
| [LIVE_E2E_AUDIT_REPORT.md](LIVE_E2E_AUDIT_REPORT.md) | Post-deployment live E2E audit of https://ieslwa.org (225 checks, Admin + Super Admin, cleanup verification, findings), section 6 remediation of F-01–F-03 (32-check Playwright pass), and section 7 follow-up remediation for gallery visibility, Super Admin SMTP test button, and anti-spam hardening (live + local Playwright verified) |

**Investigation date:** 2026-12-18
**Code snapshot:** `/Users/user/Development/IESL-2` (not a git repository; local working copy of the production deployment)
**Live domain (from `.env` / README):** https://ieslwa.org

> This folder did not exist before this investigation even though `README.md` already referenced a `/docs` directory for `implementation_plan.md`, `analysis_report.md`, `database_schema_visual.md`, `ui_component_library.md` and `api_documentation.md`. Those referenced documents are not in the repository.
