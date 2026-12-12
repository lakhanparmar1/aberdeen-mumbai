# Task Understanding — University of Aberdeen Mumbai (`aberdeen-mumbai`)

## 1. Summary

We are building a custom, responsive **classic WordPress theme** (`aberdeen-mumbai`) for the University of Aberdeen Mumbai that converts the provided Figma screens — Home page with hero slideshow and programmes showcase, Undergraduate/Postgraduate listing screens, Lead Form popup, and Thank You confirmation alert — into native WordPress templates with **zero third-party or custom plugins**. Inside the theme, we will implement a complete Programs module: a `program` Custom Post Type with a hierarchical `program-type` taxonomy (`Undergraduate`, `Postgraduate`), custom post meta (`academic_year`, `duration`, and `content_sections` repeater) managed through a custom-styled `@wordpress/element` (React) metabox compiled with `@wordpress/scripts` using pure CSS (`src/admin/admin.css`, no SCSS), conflict-free frontend routing (`/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, `/programmes/{program-slug}`), a single reusable Program Card component, and a structured Program Detail page. On the frontend, we will build a no-jQuery WordPress Interactivity API filter bar with `history.pushState` and working no-JS link fallbacks, alongside an event-delegated `[data-track]` click-tracking pipeline that posts strictly validated payloads to a custom REST endpoint and appends JSON Lines entries to a protected server-side log file.

---

## 2. Task Breakdown & Order of Execution (8.0 Hours Total)

| Order | Task | Scope | Est. Time |
| :--- | :--- | :--- | :--- |
| 1 | **Task 1 & Repo Setup** | Finalize `main -> uat -> dev -> feature/*` branches, `.gitignore`, `.editorconfig`, and `TASK-UNDERSTANDING.md` | 0.5 hr |
| 2 | **Theme Skeleton & Figma Layouts** | `style.css`, `functions.php`, header/footer, Home page (`front-page.php`) with hero slideshow hover/active states, Careers section, Our Programmes cards, Lead Form modal + Thank You alert | 1.5 hrs |
| 3 | **Content Structure (Task 2)** | Register `program` CPT (`programmes` slug), hierarchical `program-type` taxonomy (`Undergraduate`, `Postgraduate`), rewrite flush on activation | 0.5 hr |
| 4 | **Custom Fields & React Admin UI (Task 3)** | `register_post_meta()` (`show_in_rest => true`), `@wordpress/scripts` setup, custom-styled React metabox (`src/admin/admin.css`) with Academic Year, Duration, and Content Sections repeater (add, remove, reorder, collapse/expand, `wp.media`), nonce/capability/sanitization on save | 1.5 hrs |
| 5 | **Routing, Reusable Card & Detail Page (Tasks 4, 5, 6)** | Conflict-free rewrite rules, context-aware titles & breadcrumbs, single reusable `program-card` template part + helper, grouped `/programmes` archive, `/programmes/{type}` taxonomy archive, `single-program.php` | 1.5 hrs |
| 6 | **Interactivity API Filter (Task 7)** | `data-wp-interactive` filter bar (`All` / `Undergraduate` / `Postgraduate`), REST API endpoint (`GET /wp-json/programs/v1/list`), `history.pushState`, loading & empty states, no-JS `<a>` link fallback | 1.0 hr |
| 7 | **Click Tracking & Protected Log (Task 8)** | `program_track_attr()` PHP helper, event-delegated vanilla JS sender (`navigator.sendBeacon()` / `fetch(..., { keepalive: true })`), `POST /wp-json/programs/v1/track` with strict validation, protected `uploads/logs/data-track.log` | 1.0 hr |
| 8 | **Seeding, Verification, Docs & PRs** | Seed 10+ programs (5 UG, 5 PG) with featured images & meta, QA all routes/breakpoints/tracking, capture 10+ sample log lines, complete `README.md` (with Plan vs Actual & Git workflow note) + `AI-PROMPTS.md`, open/merge PRs `feature/* -> dev -> uat -> main` | 0.5 hr |
| **Total** | | | **8.0 hrs** |

---

## 3. Architecture

### Classic Theme Choice Justification
Because the brief prohibits both third-party and custom plugins, all functionality is cleanly organized inside a single **classic theme** (`wp-content/themes/aberdeen-mumbai/`). Choosing a classic theme over a block theme gives us:
- **Deterministic routing and template control** over custom rewrite rules, grouped archives (`/programmes`), term archives (`/programmes/undergraduate`, `/programmes/postgraduate`), and single detail pages (`/programmes/{program-slug}`).
- **Clean PHP templating** via `get_template_part()` with `$args` for the reusable Program Card and centralized `program_track_attr()` helper without block-editor wrapper markup interfering with the Figma layout.
- **Full modern WordPress API support**: we still use `@wordpress/element` (React) + `@wordpress/scripts` for the admin UI and the native **Interactivity API** (bundled in WordPress 7.2) on the frontend.

### Planned Folder Structure

```text
wp-content/themes/aberdeen-mumbai/
├── .gitignore
├── .editorconfig
├── README.md
├── TASK-UNDERSTANDING.md
├── AI-PROMPTS.md
├── package.json
├── package-lock.json
├── style.css
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── index.php
├── archive-program.php
├── taxonomy-program-type.php
├── single-program.php
├── inc/
│   ├── setup.php              # Theme supports, menus, asset enqueues, rewrite flush on activation
│   ├── cpt-program.php        # CPT 'program', taxonomy 'program-type', custom rewrite rules
│   ├── post-meta.php          # register_post_meta() + React metabox registration & validated save
│   ├── rest-api.php           # GET /programs/v1/list & POST /programs/v1/track + JSONL log writer
│   ├── tracking.php           # Reusable program_track_attr() helper
│   ├── schema.php             # Bonus: JSON-LD structured data for single program pages
│   └── seeder.php             # Bonus: Idempotent seeder for 10 sample programs (5 UG, 5 PG)
├── template-parts/
│   ├── program-card.php       # Reusable Program Card (image, title, academic_year, duration ONLY)
│   ├── breadcrumbs.php        # Context-aware breadcrumbs with data-track attributes
│   └── lead-modal.php         # Register Your Interest modal + Thank You confirmation alert
├── src/
│   ├── admin/
│   │   ├── index.js           # @wordpress/element React UI (Academic Year, Duration, repeater + wp.media)
│   │   └── admin.css          # Pure CSS custom admin styling (no SCSS, no default WP look)
│   └── frontend/
│       ├── index.js           # Interactivity API store() for filter, hero slideshow & lead modal
│       └── tracking.js        # Event-delegated [data-track] click listener (no jQuery)
├── build/                     # Compiled @wordpress/scripts output (intentionally committed)
└── assets/
    ├── css/
    │   └── main.css           # Pure CSS responsive Figma styles (3/2/1 grid, focus states, modal)
    └── images/                # Theme images, logo SVGs, hero visuals
```

---

## 4. Technical Approach

### (a) Build & Routing
- **Build pipeline**: `@wordpress/scripts` (`wp-scripts build`) compiles `src/admin/index.js` + `src/admin/admin.css` (pure CSS, no SCSS) into `build/admin/` with generated `.asset.php` dependency manifests (`@wordpress/element`, `wp-media`, etc.) and compiles `src/frontend/index.js` + `src/frontend/tracking.js` into `build/frontend/`. Compiled assets in `build/` are committed to Git as documented in `README.md`.
- **Custom routing**: Explicit rewrite rules for `program-type` term slugs (`undergraduate`, `postgraduate`, plus a general term rule) are registered with `'top'` priority **before** the single `program` CPT rewrite rule so `/programmes/{term}` and `/programmes/{program-slug}` never collide. Rules are flushed on `after_switch_theme`, and templates dynamically output context-appropriate `<title>` tags and breadcrumbs.

### (b) Click Tracking & Protected Log File
- **Single PHP helper**: `program_track_attr( $event, $label, $section, $component )` constructs the required PHP array structure and outputs `data-track="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>"` with zero string concatenation. It is reused on program card links, filter bar items, breadcrumb links, program type links, "Back to programmes", "Apply now", and "Enquire now".
- **Frontend sender**: One document-level `click` event listener (event delegation, no jQuery) finds `event.target.closest('[data-track]')`, safely parses JSON inside `try/catch`, and dispatches via `navigator.sendBeacon()` (with `fetch(..., { keepalive: true })` fallback) so navigation is never blocked and dynamically rendered Interactivity API cards work automatically without re-binding.
- **Server-side REST endpoint & storage**: `POST /wp-json/programs/v1/track` strictly validates `type === 'click'`, `event` in `['link', 'button']`, sanitized slug `label`, and sanitized string fields in `content_data`; drops unknown keys; rejects malformed or oversized payloads (`> 2 KB`) with `400`/`413`. Accepted events are appended as JSON Lines (with server-added `timestamp` and `page_url`, no PII) using `LOCK_EX` to `wp-content/uploads/logs/data-track.log` (directory auto-created with `.htaccess` deny rule and `index.php`, path filterable via `apply_filters( 'aberdeen_tracking_log_path', ... )`).

### (c) Interactivity API Filter
- The `/programmes` archive wraps the filter bar (`All`, `Undergraduate`, `Postgraduate`) and program results inside a `data-wp-interactive="aberdeen/programmes"` region using WordPress 7.2's native Interactivity API (`data-wp-on--click`, `data-wp-bind--*`, `store()`).
- Clicking a filter updates the active state, sets `isLoading = true`, updates the URL via `history.pushState()`, and fetches filtered results from `GET /wp-json/programs/v1/list?type=...` (bonus REST approach with server-side transient caching). It renders either the matching cards or an empty state message, and clears `isLoading`.
- Each filter item is a real `<a href="/programmes/...">` link, so filtering degrades gracefully to full page navigation when JavaScript is disabled.

---

## 5. Assumptions

1. **Log filename (`data-track.log` vs daily log)**: Page 7 of the brief mentions both daily log files (e.g. `tracking-2026-10-01.log`) and explicitly instructs *"Log file should be inside the `uploads/logs/` with name `data-track.log`"*. **Decision**: Default to `wp-content/uploads/logs/data-track.log` (filterable via `apply_filters` so environments can switch to daily filenames if desired), and add optional WP-Cron rotation/cleanup for logs older than 30 days as a bonus.
2. **Public tracking endpoint protection**: Anonymous front-end visitors must be able to trigger click events, so `POST /wp-json/programs/v1/track` cannot require a logged-in user capability. **Decision**: Set explicit `permission_callback => '__return_true'`, paired with strict allowlist/type validation, unknown-key stripping, payload size limits, per-IP transient rate limiting, and non-PII logging (documenting this clearly in `README.md`).
3. **Reusable Program Card vs Home Programme Type cards**: Task 5 specifies the reusable Program Card must display **only** Image, Program name (title), Academic year (meta), and Duration (meta). On the Home page Figma (`Frame 1000001990.png`), the "Our Programmes" section shows two *Programme Type* cards (`Undergraduate Programmes`, `Postgraduate Programmes`) with descriptions and "See More" links. **Decision**: Render Programme Type cards on the Home page to match Figma, and use the strict 4-field reusable Program Card component on `/programmes`, `/programmes/undergraduate`, and `/programmes/postgraduate` (plus via a helper anywhere in the theme).
4. **Lead Form modal & client-side validation**: The Figma exports in `docs/` include `Thank you!.png` ("Register your interest" modal with a green success alert), while the standalone form-fields popup screen is not included as a separate PNG. **Decision**: Build a clean matching "Register your interest" modal form (Name, Email, Phone, Programme interest, Consent/message) styled consistently with `Thank you!.png`, validate inputs client-side without page reload, and transition smoothly into the Figma Thank You confirmation state via the Interactivity API (no backend CRM/plugin required).

---

## 6. Questions to Confirm

If unanswered before implementation needs them, I will proceed with the stated assumption for each:

1. **`/programmes` "All" view layout**: Should the initial "All" view display programs grouped under `Undergraduate` and `Postgraduate` headings while filtered views show a flat grid?
   - *Stated assumption*: Yes — grouped by `program-type` with headings on "All" (Task 4), and a flat responsive 3/2/1 grid when filtered to a single type via the Interactivity API (Task 7).
2. **"Apply now" button vs link destination**: On the Program Detail page, should "Apply now" open the Lead Form modal or navigate to a URL/anchor?
   - *Stated assumption*: Per Tasks 6 and 8.1, "Apply now" is a tracked `<a>` link (`event: "link"`, `label: "apply-now"`) pointing to `#register-interest` / admissions anchor, and "Enquire now" is a tracked `<button>` (`event: "button"`, `label: "open-enquiry-form"`) that opens the Lead Form modal.
3. **Log filename precedence**: Confirm whether the primary log file should be `wp-content/uploads/logs/data-track.log` (per the final bullet on page 7) rather than `tracking-YYYY-MM-DD.log`.
   - *Stated assumption*: Write to `wp-content/uploads/logs/data-track.log` by default, with a filter hook to enable daily filenames.
4. **Home page copy & assets**: Confirm whether placeholder copy ("Lorem Ipsum") in the Careers section may remain or should be replaced with realistic University of Aberdeen Mumbai copy.
   - *Stated assumption*: Use clean, realistic University of Aberdeen Mumbai copy for headings/cards and match the Figma visual hierarchy and imagery proportions.

---

## 7. Risks, Mitigation & What to Cut First

| Risk | Mitigation |
| :--- | :--- |
| **Rewrite rule collisions** (`/programmes/{term}` vs `/programmes/{program-slug}`) | Register explicit taxonomy rewrite rules with `'top'` priority before CPT single rules, flush on `after_switch_theme`, and test all 4 URL patterns directly. |
| **React metabox & repeater state complexity** | Keep repeater state flat in `@wordpress/element` with explicit Up/Down reorder buttons (reliable keyboard & mouse accessibility without heavy drag-and-drop dependencies) and serialize cleanly to JSON for `register_post_meta()`. |
| **Interactivity API dynamic card tracking** | Use document-level event delegation for `[data-track]` so dynamically fetched cards are tracked immediately without re-binding; avoid raw `innerHTML` injection. |
| **Missing Lead Form PNG in `docs/`** | Match the modal chrome, typography, spacing, and close button directly from `Thank you!.png` and brand colors from the Home/Listing Figma screens. |
| **XAMPP / Apache log protection** | Auto-create `wp-content/uploads/logs/.htaccess` (`Require all denied` / `Deny from all`) plus an empty `index.php`, and verify direct browser access returns 403. |

### What to Cut First If Time Runs Short
Core Tasks 1–8 and the `feature/* -> dev -> uat -> main` PR workflow are **non-negotiable** and will not be cut. If time runs short, optional bonus items will be dropped in this order:
1. Automated PHPUnit/e2e test suite
2. WP-Cron 30-day log rotation/cleanup
3. JSON-LD Schema markup on single program pages
4. Transient caching on the REST list endpoint

*(The automated 10-program seeder will be kept if possible because it speeds up consistent verification and WXR/DB export.)*
