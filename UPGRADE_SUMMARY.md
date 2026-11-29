# St. Francis Website — Upgrade Summary

## Completed

- Unified responsive visual treatment across all 19 public pages, with a navy/crimson design system and improved admission CTAs.
- Accessible dropdown buttons and mobile navigation, skip links, keyboard support in galleries, form focus styling, and reduced-motion preferences.
- Changed homepage from automatic 79 MB video playback to photo-first, click-to-play loading; deferred non-critical images.
- Marked archived 2025 activities appropriately instead of advertising past dates as upcoming events.
- Removed all bundled demonstration admin logins and cookie-only authentication; replaced PHP staff login with environment-configured password hashing and secure sessions.
- Protected PHP admin API with session verification and CSRF validation; private admission attachments are available through an authenticated download route, not public file links.
- Added type verification of uploaded files and clearer storage failure handling.
- Prevented website forms from silently announcing success after failed API requests; removed pupil and guardian localStorage caches.
- Added optional Vercel email delivery for contact, tours, information, newsletter requests and student application submissions with Resend configuration. Unconfigured endpoints return errors, not false confirmations.
- Disabled Vercel admin endpoints rather than exposing sensitive, nonpersistent data; PHP mode retains a functional dashboard.
- Made the gallery read-only until a moderated/pupil-safe engagement workflow is in place; retain existing gallery albums/images.
- Reset bundled sample private JSON records to empty lists to avoid republishing pupil records. The original supplied ZIP remains a separate backup.
- Added setup guidance, tests and deployment hardening headers.

## Verification completed

- All 19 public HTML pages: titles, descriptions, accessibility anchors, local file references and inline JavaScript syntax.
- Main JS, gallery JS and Node API modules: syntax checked.
- PHP routes: lint checked.
- Simulated Vercel mail delivery: valid forms succeed when configured; all four submission classes fail safely if not configured; private admin API is denied.
- Local PHP integration: login GET/POST, authenticated dashboard, authenticated admin data API, CSRF rejection and logout.

## Before production

1. School administration must validate content, dated events, staff names, phone numbers, policies, fee and intake details.
2. Choose either a hardened PHP server (plus stronger database retention and backups for long-term use), or Vercel with Resend for public form email delivery. Vercel staff portal is not enabled in this package.
3. Configure secrets privately. Verify HTTPS and that `data/` and `uploads/docs/` cannot be accessed over the public web.
4. Perform real-device visual/functional QA, browser accessibility inspection and a penetration test; no managed production deployment was available for live end-to-end testing in this upgrade.
5. Review and approve every publicly displayed pupil image and any comments/testimonials with school safeguarding staff.

Read `README.md` for all installation details and configuration names.
