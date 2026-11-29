# St. Francis Day & Boarding Primary School — Ntinda

A refreshed, responsive school website for **St. Francis Day and Boarding Primary School**, Kiwatule Road, Ntinda, Kampala, Uganda. Motto: *Educate to build the nation*.

## What's improved

- **Centralized Design System & Typography**: Unified CSS custom properties in `assets/css/premium.css` for brand colors (navy `#152b40`, crimson `#be2438`, gold `#e6b467`), spacing, radii, shadows, and responsive `clamp()` typography (`Manrope` for headings, `DM Sans` for body, navigation, buttons, forms, and footer) across all 19 public pages and the PHP admin portal. Removed 3,804 duplicate lines from `assets/css/main.css` and extracted inline styles from `application-form.html` into `assets/css/application-form.css`.
- **Single-Source-of-Truth Footer**: Canonical dark institutional footer with compact pre-footer admissions CTA, 4-column navigation/contact layout, inline newsletter strip, dynamic copyright year, and discreet staff portal link stored in `components/footer.html` and synced across all 19 public pages via `npm run sync:footer` (`scripts/sync-footer.mjs`).
- **Centralized Social Media Configuration**: `assets/js/social-config.js` manages official Facebook, Instagram, YouTube, TikTok, and WhatsApp links in one place. Generic platform homepages are rejected and unconfigured icons are automatically hidden until verified official school URLs are added.
- **Redesigned Editorial Photo Gallery**: Compact hero, sticky category filter bar (`All Photos` + 6 curated albums), responsive editorial photography grid with 640px WebP thumbnails (`assets/img/gallery-thumbs/`, 70% smaller than full-resolution originals), and an accessible fullscreen cinema lightbox with keyboard navigation, focus trapping, scroll locking, mobile swipe gestures, and thumbnail filmstrip. Fabricated likes and sample comments have been removed.
- **Navigation, Forms & WCAG 2.2 AA Accessibility**: Accessible dropdown toggles, mobile drawer scroll-locking, Escape/focus management, `aria-label="Breadcrumb"` on all internal pages, explicit form label associations across contact/admissions/application forms, submit-button locking in `assets/vendor/php-email-form/validate.js` and `assets/js/main.js`, and restrained reduced-motion-aware animations.
- **Performance & Security Hardening**: Pruned unused vendor CSS/JS per page, replaced jQuery on `index.html` and Font Awesome on `gallery.html`, added explicit `width`/`height` attributes to local images to prevent CLS, deferred the ~79 MB hero video until click-to-play, removed all visitor `localStorage` caches and demo admin credentials, and enforced PHP session + CSRF + private document download protection and fail-closed Vercel Resend email delivery.
- **Content & Safeguarding Notes**: 2025 events remain marked as archival until school staff update the calendar; all five private `data/*.json` files are empty starter arrays.

## Configuring Official Social Media Accounts

Edit `assets/js/social-config.js` and paste the school's verified account URLs into `SOCIAL_ACCOUNTS`:

- `facebook` — e.g. `https://www.facebook.com/YourOfficialSchoolPage`
- `instagram` — e.g. `https://www.instagram.com/your_official_handle/`
- `youtube` — e.g. `https://www.youtube.com/@YourOfficialChannel`
- `tiktok` — e.g. `https://www.tiktok.com/@your_official_handle`
- `whatsapp` — e.g. `https://wa.me/2567XXXXXXXX` (or `+2567XXXXXXXX`)

Any empty or generic homepage URL is automatically hidden across all pages.

## Updating the Shared Footer

Edit `components/footer.html` and run:

```bash
npm run sync:footer
```

This updates all 19 public HTML pages deterministically so the footer renders reliably on both static hosting and PHP servers without requiring JavaScript for navigation links.

## Choose the right deployment

This project has two different backend modes. **Do not deploy as plain static HTML if you need online applications, enquiry forms, or staff access.**

### Option A — Apache + PHP (recommended for full staff portal)

Requirements: PHP 8.1+ with `fileinfo`, Apache 2.4 configured to obey `.htaccess`, HTTPS, writable `data/`, `uploads/docs/`, and `uploads/gallery/` directories, a backup procedure, and a protected server.

1. Upload the full project into the webroot, retaining `.htaccess` files. **Verify requests to `/data/admissions.json` and `/uploads/docs/a-file.pdf` return 403.**
2. Configure server environment values:
   - `STFRANCIS_ADMIN_USER` — assigned administrator email (e.g. an account owned by the school).
   - `STFRANCIS_ADMIN_PASSWORD_HASH` — hash of a unique, strong password generated with `php -r 'echo password_hash("YOUR-UNIQUE-SECRET", PASSWORD_DEFAULT), PHP_EOL;'` on your own server. Never commit real secrets.
3. Visit `/admin/login.php` and sign in. The previous demo passwords **will not work**.
4. Ensure server creates and can safely write JSON data; apply filesystem permissions limiting access to the web server account. Keep regular, encrypted backups and a data-retention policy.
5. Test a real contact enquiry, a tour request, a newsletter signup, and an admission application. Confirm each appears in the secured staff dashboard. Confirm the admission attachment is accessible **only** using a signed-in admin's `admin/download.php` route.

**Important:** JSON files are a starter storage mechanism. For high volume or production safeguarding of children's records, migrate to a managed database with role-based permissions, audit logging and monitored backups. Add an application firewall and rate limiting before launch. Do not assume server-sent messages are email notifications: PHP mode stores submissions on the server for staff review.

### Option B — Vercel (public site + email delivery)

1. Import the project into Vercel, with the root directory at the top of this project. Keep its `vercel.json` and `.vercelignore`.
2. Add environment variables (production and preview as appropriate):
   - `RESEND_API_KEY`: secret key from [Resend](https://resend.com)
   - `SCHOOL_NOTIFICATION_EMAIL`: the **school-controlled inbox** that receives submitted forms
   - `SCHOOL_FROM_EMAIL`: email address on a verified sender domain (example: `website@your-verified-domain.ug`).
3. Redeploy after setting variables. Send a test enquiry, admissions form, newsletter request and tour request and verify mail delivery. Attachments are restricted to PDF/JPG/PNG, 3 MB each and 3.5 MB combined on the Vercel route.
4. If the email service is not configured or fails, the form returns an error and tells families to contact the school instead of pretending their information was received.
5. **Staff dashboard is intentionally unavailable on Vercel in this release.** The earlier implementation exposed sensitive information with a forgeable browser cookie and no persistent database. Do not re-enable it without a secure authenticated database backend. Vercel gallery pages use their built-in example albums when a server-side album API is unavailable.

### Important data and safety notes

- Only publish images of pupils with appropriate school permission and consent. Remove any inaccurate staff details, testimonials or performance claims before launch.
- Keep `data/` and private attachments off public static hosts/CDNs; Vercel ignores the `data/` and `uploads/` directories.
- The zip includes licensed vendor assets from the existing project. Verify use and licensing before distribution.
- The homepage campus video remains in the full bundle at its original quality, but is deferred until user interaction. Consider hosting/transcoding it via a streaming platform for best mobile performance.
- The calendar's 2025 items are historic examples; update them with confirmed dates. Do not change these to future dates without approval.

## Source layout

- `index.html` and the other 18 root `.html` pages: public website
- `components/footer.html` & `scripts/sync-footer.mjs`: single-source-of-truth footer partial and sync script (`npm run sync:footer`)
- `assets/css/main.css`: deduplicated base styles; `assets/css/premium.css`: centralized design system, typography, components, and footer; `assets/css/gallery.css`: editorial gallery & cinema lightbox; `assets/css/application-form.css`: admission form styles
- `assets/js/social-config.js`: centralized social media config, strict URL validator, and renderer
- `assets/js/main.js`: shared navigation, dropdowns, event filter, newsletter handler, and dynamic footer utilities
- `assets/js/gallery.js`: editorial gallery controller, category filtering, and accessible fullscreen lightbox
- `assets/img/gallery-thumbs/`: 640px WebP grid/filmstrip thumbnails for fast mobile loading
- `forms/*.php`, `admin/*.php`: PHP deployment forms and protected administrative routes
- `api/*.js`: Vercel-compatible form/email functions
- `data/*.json`: private, server-owned JSON storage (empty starter records) and `data/gallery.json`
- `tests/`: reproducible checks (`tests/verify_site.py`, `tests/verify_api.mjs`)

## Verify locally

Run from project root:

```bash
python tests/verify_site.py
node tests/verify_api.mjs
find admin forms events -name '*.php' -exec php -l '{}' ';'
```

The static site can be previewed in a local web server, but forms and the staff portal require their configured backend. Test at widths near 390, 768, 1024 and 1440 pixels and on real mobile devices before launch.

## Before going live

Confirm official school content (staff names, contacts, fees, admissions periods, term dates and pupil-photo consent), enable HTTPS, connect your chosen working form/backend option, verify all four submission flows, set up backups and privacy controls, and test actual devices/accessibility. This is a substantially upgraded codebase, **not a claim that an unconfigured site has passed an independent production security audit**.
