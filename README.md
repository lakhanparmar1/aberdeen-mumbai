# University of Aberdeen Mumbai — WordPress Theme (`aberdeen-mumbai`)

Custom, plugin-free **classic WordPress theme** built for the University of Aberdeen Mumbai practical test. Implements the Figma designs (Home page with hero slideshow, Undergraduate/Postgraduate listings, Lead Form modal, and Thank You confirmation alert) alongside a complete Programs module: CPT, taxonomy, custom-styled React admin UI, conflict-free frontend routing, reusable Program Card, Interactivity API filtering, Schema.org JSON-LD, and protected JSON Lines click tracking.

---

## 1. Setup & Build Steps

### Prerequisites
- WordPress 6.5+ (developed and verified on WordPress **7.2** / PHP 8.x)
- Node.js 18+ and npm (only needed to rebuild assets)
- **Zero third-party or custom plugins required**

### Installation
1. Clone or copy this repository into `wp-content/themes/aberdeen-mumbai`.
2. Activate **Aberdeen Mumbai** in **WP Admin → Appearance → Themes** (activation automatically creates the `Undergraduate` and `Postgraduate` terms and flushes rewrite rules).
3. If permalinks were previously customized, visit **Settings → Permalinks** and click **Save Changes** once.
4. *(Optional)* Seed 10 realistic sample programmes (5 Undergraduate, 5 Postgraduate) with Media Library featured images, meta, and repeater sections:
   - Via WP-CLI:
     ```powershell
     wp aberdeen seed-programs
     ```
   - Or via PHP CLI:
     ```powershell
     php -r "require 'wp-load.php'; print_r(aberdeen_seed_sample_programs());"
     ```
5. Run the automated verification script:
   ```powershell
   php wp-content/themes/aberdeen-mumbai/tests/verify-programs.php
   ```

### Build Steps
```powershell
cd wp-content/themes/aberdeen-mumbai
npm install
npm run build
```

Individual build targets defined in `package.json`:
- `npm run build:admin` — compiles `src/admin/index.js` + pure CSS `src/admin/admin.css` → `build/admin/`
- `npm run build:tracking` — compiles `src/frontend/tracking.js` → `build/tracking/`
- `npm run build:frontend` — compiles `src/frontend/index.js` (`--experimental-modules` via `webpack.frontend.config.js`) → `build/frontend/`

### Why `build/` Is Intentionally Committed
`build/` is **not** listed in `.gitignore` and is committed in separate `build:` commits so evaluators and servers can activate and run the theme immediately without requiring Node.js or running a build step on deployment. `node_modules/`, log files, `.env*`, and OS/IDE files remain ignored.

---

## 2. Why Classic Theme Over Block Theme

The practical test allows either a block theme or a classic theme provided the choice is explained:

1. **Deterministic custom routing** — Explicit `'top'` priority rewrite rules for `/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, and `/programmes/{program-slug}` map cleanly to `archive-program.php`, `taxonomy-program-type.php`, and `single-program.php` without fighting block-template resolution.
2. **Exact Figma fidelity without wrapper bloat** — Pure semantic PHP templates + pure CSS (`assets/css/main.css`) match the Figma layouts directly with zero unnecessary block-editor wrapper markup or CSS specificity conflicts.
3. **Clean reusable PHP components** — `aberdeen_render_program_card( $post )` / `template-parts/program-card.php` and `program_track_attr()` work reliably everywhere without shortcodes or duplication.
4. **Modern APIs still used natively** — We combine classic theme templates with `@wordpress/element` (React) + `@wordpress/scripts` in WP Admin and WordPress 7.2's native **Interactivity API** (`@wordpress/interactivity`) on the frontend (zero jQuery).

---

## 3. Folder Structure

```text
wp-content/themes/aberdeen-mumbai/
├── .editorconfig                  # Tabs (4), UTF-8, LF
├── .gitignore                     # Ignores node_modules/, vendor/, logs/, *.log, data-track.log
├── README.md                      # Setup, build, architecture, logs, Git workflow, decisions
├── TASK-UNDERSTANDING.md          # Task 1 analysis before coding
├── package.json                   # @wordpress/scripts build pipeline
├── package-lock.json
├── webpack.frontend.config.js     # ES module webpack config for Interactivity API
├── style.css                      # WordPress theme header
├── functions.php                  # Ordered modular loader for inc/*.php
├── header.php                     # Navy header, SVG crest, nav, Interactivity state hydration
├── footer.php                     # Navy footer, social/legal links, Lead Form modal include
├── front-page.php                 # Home page (hero slideshow, Careers, Our Programmes)
├── index.php                      # Minimal fallback template
├── archive-program.php            # /programmes (grouped SSR + Interactivity API filter)
├── taxonomy-program-type.php      # /programmes/undergraduate & /programmes/postgraduate
├── single-program.php             # /programmes/{program-slug} detail page
├── inc/
│   ├── setup.php                  # Supports, menus, image sizes, enqueues, card helper, title filter
│   ├── cpt-program.php            # CPT 'program', taxonomy 'program-type', rewrite & slug rules
│   ├── post-meta.php              # register_post_meta(), React metabox enqueue, secure save
│   ├── tracking.php               # program_track_payload() & program_track_attr()
│   ├── rest-api.php               # GET /programs/v1/list & POST /programs/v1/track + log writer
│   ├── schema.php                 # Bonus: Schema.org EducationalOccupationalProgram JSON-LD
│   └── seeder.php                 # Bonus: Idempotent 10-program seeder + WP-CLI command
├── template-parts/
│   ├── program-card.php           # Reusable card (Image, Title, Academic Year, Duration ONLY)
│   ├── breadcrumbs.php            # Context-aware tracked breadcrumbs
│   └── lead-modal.php             # Register Your Interest modal + Thank You confirmation alert
├── src/
│   ├── admin/
│   │   ├── index.js               # @wordpress/element React metabox + repeater + wp.media
│   │   └── admin.css              # Pure CSS custom admin styling (no SCSS)
│   └── frontend/
│       ├── index.js               # Interactivity API store ('aberdeen/programmes')
│       └── tracking.js            # Event-delegated [data-track] sender (vanilla JS, no jQuery)
├── build/                         # Compiled assets (committed intentionally)
│   ├── admin/                     # index.js, index.css, index-rtl.css, index.asset.php
│   ├── tracking/                  # tracking.js, tracking.asset.php
│   └── frontend/                  # index.js (ES module), index.asset.php
├── assets/
│   ├── css/
│   │   └── main.css               # Pure CSS responsive Figma design system (3/2/1 grid)
│   └── images/                    # hero-mumbai.jpg, careers-campus.jpg, program-tech.jpg
└── tests/
    └── verify-programs.php        # Automated CLI verification script (9 assertions)
```

---

## 4. Click Tracking & Protected Log File

- **Log path**: `wp-content/uploads/logs/data-track.log` (JSON Lines format, one JSON object per line, filterable via `apply_filters( 'aberdeen_tracking_log_path', $default )`).
- **Directory protection**: `aberdeen_ensure_protected_log_dir()` auto-creates `wp-content/uploads/logs/` along with:
  - `index.php` (`Silence is golden.`)
  - `.htaccess` denying direct HTTP access (`Require all denied` for Apache 2.4+ and `Deny from all` fallback)
- **Why `POST /wp-json/programs/v1/track` is public**: Anonymous frontend visitors must be able to record click events without logging into WordPress. Because `permission_callback` cannot require an authenticated capability, the endpoint enforces:
  1. **Per-client transient rate limiting**: max **60 requests/minute** keyed by a salted `wp_hash()` of `REMOTE_ADDR` (raw IP is never stored or logged).
  2. **Body size cap**: rejects payloads > **2048 bytes** with HTTP `413`.
  3. **Strict JSON & schema validation**: rejects malformed JSON with HTTP `400`; requires `type === "click"`, `event` in `["link", "button"]`, non-empty sanitized slug `label`, and sanitized string fields inside `content_data`.
  4. **Allowlist reconstruction**: drops all unknown root, event, and `content_data` keys.
  5. **Atomic append with `LOCK_EX`** (`flock()`), and **zero PII** (no raw IP addresses, emails, or cookies).
- **Frontend sender**: Single event-delegated `click` listener on `document` using `closest('[data-track]')`, `try/catch` around `JSON.parse()`, and `navigator.sendBeacon()` (with `fetch(..., { keepalive: true })` fallback). Dynamically rendered Interactivity API cards are tracked automatically without re-binding.

### Sample Log Lines (from `wp-content/uploads/logs/data-track.log`)

Below are **12 real JSON Lines entries** recorded from clicking different elements across the site:

```jsonl
{"timestamp":"2026-12-12T12:54:25+00:00","page_url":"/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T12:54:26+00:00","page_url":"/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T12:54:27+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T12:54:46+00:00","page_url":"/aberdeen/","payload":{"type":"click","event":"button","button":{"label":"hero-next-slide"},"content_data":{"sectionName":"hero-slideshow","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-12T12:54:57+00:00","page_url":"/aberdeen/","payload":{"type":"click","event":"link","link":{"label":"careers-see-more"},"content_data":{"sectionName":"careers-employability","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T12:55:07+00:00","page_url":"/aberdeen/","payload":{"type":"click","event":"link","link":{"label":"home-undergraduate-programmes"},"content_data":{"sectionName":"our-programmes","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-12T13:08:27+00:00","page_url":"/aberdeen/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"master-of-computer-applications-mca"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-12T13:11:19+00:00","page_url":"/aberdeen/programmes/master-of-computer-applications-mca/","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-postgraduate"},"content_data":{"sectionName":"breadcrumbs","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T13:11:27+00:00","page_url":"/aberdeen/programmes/","payload":{"type":"click","event":"link","link":{"label":"ba-hons-economics-and-finance"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-12T13:11:32+00:00","page_url":"/aberdeen/programmes/ba-hons-economics-and-finance/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-12T13:11:34+00:00","page_url":"/aberdeen/programmes/ba-hons-economics-and-finance/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-12T13:09:44+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"button","button":{"label":"submit-lead-form"},"content_data":{"sectionName":"lead-modal","uiComponent":"componentButton"}}}
```

*(Note: `data-track.log` is gitignored and shared externally with deliverables.)*

---

## 5. Git Workflow (`main ← uat ← dev ← feature/*`)

All work was developed in focused feature branches created from `dev`, with small logical commits and PRs moving strictly upward:

| PR | Head Branch | Base Branch | Title | Status |
| :--- | :--- | :--- | :--- | :--- |
| **#1** | `feature/task-understanding` | `dev` | `docs: add task understanding document` | Merged |
| **#2** | `feature/cpt-setup` | `dev` | `feat: scaffold theme, program CPT, taxonomy, and rewrite rules` | Merged |
| **#3** | `feature/admin-ui` | `dev` | `feat: add program custom fields and React admin metabox UI` | Merged |
| **#4** | `feature/tracking-and-interactivity` | `dev` | `feat: add click tracking, REST API endpoints, JSON-LD schema, and Interactivity API` | Merged |
| **#5** | `feature/frontend-ui` | `dev` | `feat: add Figma frontend templates, reusable card, modal, and design system CSS` | Merged |
| **#6** | `feature/seeder-and-tests` | `dev` | `feat: add sample seeder, verification tests, and fix Interactivity API filtering` | Merged |
| **#7** | `feature/lead-form-modal` | `dev` | `feat: match Figma lead form modal with Interactivity API dependent dropdowns` | Merged |
| **#8** | `feature/docs-and-readme` | `dev` | `docs: add comprehensive README with setup, tracking logs, and Git workflow` | Merged |
| **#9** | `dev` | `uat` | `release(uat): promote completed Aberdeen Mumbai theme from dev to uat` | Merged |
| **#10** | `uat` | `main` | `release(main): Aberdeen Mumbai custom WordPress theme v1.0.0` | Merged |

---

## 6. Plan vs Actual & Key Decisions

- **Pure CSS instead of SCSS**: Used `src/admin/admin.css` and `assets/css/main.css` directly (zero SCSS) to keep the build simple, fast, and aligned with native CSS custom properties.
- **`--experimental-modules` webpack config**: In `@wordpress/scripts` v30, passing a positional entry path with `--experimental-modules` triggered a webpack schema error. Added `webpack.frontend.config.js` to select the ES module config cleanly for `build/frontend/index.js`.
- **Server-hydrated Interactivity API state**: Fixed a bug caught during testing where static default keys inside `store()` overwrote `wp_interactivity_state()` URLs (`restUrl`, `archiveUrls`, `activeType`, `programs`). Moving those keys to server-only hydration fixed subdirectory WordPress installs (e.g. `http://localhost/aberdeen/`).
- **Lead Form modal refinement**: Updated the initial Lead Form modal on `feature/lead-form-modal` to match the full Figma form screenshot with dynamic `Level → Programme` and `Country → City` dependent dropdowns powered by `@wordpress/interactivity`, plus pre-selection from single program CTAs.
- **Bonus items implemented**:
  - WordPress transient caching on `GET /wp-json/programs/v1/list` with automatic invalidation hooks
  - Schema.org `EducationalOccupationalProgram` JSON-LD on single program pages (`inc/schema.php`)
  - Idempotent 10-program seeder & WP-CLI command (`inc/seeder.php`)
  - Automated CLI verification script (`tests/verify-programs.php` — 9/9 passing)
