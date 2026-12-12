# AI Tools & Prompts Disclosure

In accordance with the practical test ground rules, this document discloses the AI tools and prompts used during development.

## AI Tools Used

- **Antigravity (Google DeepMind — Gemini)**: Used inside the IDE for scaffolding, code generation, debugging, test verification, and Git/PR management.
- **Nano Banana (`image-generator`)**: Used to generate the three royalty-free local placeholder images in `assets/images/` (`hero-mumbai.jpg`, `careers-campus.jpg`, `program-tech.jpg`).

---

## Prompts by Phase

### 1. Repository & Starter Setup (`main` / `uat` / `dev`)
> "Create the `wp-content/themes/aberdeen-mumbai` folder with `.gitignore` (keeping `build/` tracked), `.editorconfig` (tabs, indent 4, UTF-8, LF), and a starter `README.md`, then give me the git commands to set up `main`, `uat`, and `dev`."

### 2. Task Understanding (`feature/task-understanding`)
> "Read the WordPress practical test PDF and Figma designs in `docs/`, create branch `feature/task-understanding` from `dev`, and write `TASK-UNDERSTANDING.md` covering the summary, 8-hour breakdown, classic theme architecture with `src/admin/admin.css` (pure CSS, no SCSS), technical approach, assumptions, questions, and risks."

### 3. Theme Scaffold, CPT & Routing (`feature/cpt-setup`)
> "Branch `feature/cpt-setup` from `dev`. Scaffold the classic theme (`style.css`, `functions.php`, `index.php`, `inc/setup.php`) and `inc/cpt-program.php` with CPT `program`, taxonomy `program-type` (`Undergraduate`, `Postgraduate`), top-priority rewrite rules so term archives never collide with single program URLs, slug collision filter, and breadcrumb/URL helpers."

### 4. Custom Fields & React Admin UI (`feature/admin-ui`)
> "Branch `feature/admin-ui` from `dev`. Set up `package.json` with `@wordpress/scripts` to compile `src/admin/index.js` and pure CSS `src/admin/admin.css` to `build/admin/`. Register `academic_year`, `duration`, and `content_sections` meta with REST exposure, and build a custom-styled React metabox with a repeater (add, remove, drag/arrow reorder, collapse/expand, `wp.media` picker) and secure save."

### 5. Click Tracking, REST API, Schema & Interactivity API (`feature/tracking-and-interactivity`)
> "Branch `feature/tracking-and-interactivity` from `dev`. Build `inc/tracking.php` (`program_track_attr()`), `inc/rest-api.php` (`GET /programs/v1/list` with transient caching and `POST /programs/v1/track` with rate limiting, strict validation, and `LOCK_EX` logging to protected `uploads/logs/data-track.log`), `inc/schema.php` for JSON-LD, `src/frontend/tracking.js` with event delegation, and `src/frontend/index.js` using the WordPress Interactivity API."

### 6. Frontend Templates & Figma Design System (`feature/frontend-ui`)
> "Branch `feature/frontend-ui` from `dev`. Generate clean local images in `assets/images/` and build `header.php`, `footer.php`, `front-page.php`, `archive-program.php`, `taxonomy-program-type.php`, `single-program.php`, `template-parts/program-card.php`, `breadcrumbs.php`, `lead-modal.php`, and pure CSS `assets/css/main.css` matching the Figma design with zero jQuery and all clicks tracked."

### 7. Seeder, Verification Tests & Filter Fix (`feature/seeder-and-tests`)
> "Branch `feature/seeder-and-tests` from `dev`. Add an idempotent 10-program seeder (`inc/seeder.php`) with a WP-CLI command and an automated verification script (`tests/verify-programs.php`), run the seeder, and fix the Interactivity API filter so switching categories loads only the selected category without errors."

### 8. Lead Form Modal Refinement (`feature/lead-form-modal`)
> "Branch `feature/lead-form-modal` from `dev`. Update the Register your interest modal to match the Figma screenshot with all required fields, red asterisks, dependent Level-to-Programme and Country-to-City dropdowns via Interactivity API, pre-fill from single program CTAs, client-side validation, and the green Thank You alert."

### 9. Documentation (`feature/docs-and-readme`)
> "Branch `feature/docs-and-readme` from `dev`. Write `README.md` with setup/build steps, classic theme rationale, folder structure, tracking log protection, 10+ real JSON log lines, Git workflow/PR table, and Plan vs Actual notes, plus `AI-PROMPTS.md` disclosing the AI tools and prompts used."
