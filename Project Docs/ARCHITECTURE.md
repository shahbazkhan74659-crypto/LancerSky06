# Architecture

> **Status (2026-12-04): authentication, the profile and experiences (backend and screens) are built; the experience screens were tested by Claude in Chrome on a throwaway copy (2026-12-04; four small issues open, see `TASKS.md`); the owner's review is pending. The app shell and Home (sample data) and Browse (no data, map placeholder) are frontend only.** The app is being rebuilt from scratch. **Everything else below is the intended design (planned), not built**, unless it says it exists. Present-tense wording describes how it should work. Reasons are in `DECISIONS.md`. The sign-in design comes from `C:\LancerSky_Frontend`; references named `SDesign/` (older design) are in `C:\FreelanceApp\SDesign`.

## Stack

- **Backend (exists):** Laravel 13.44.1 on PHP 8.5.12, the main system, in `C:\LancerSky`.
- **Frontend (exists):** Vue 3 with `@vitejs/plugin-vue`, Vite 8, `laravel-vite-plugin`, Tailwind CSS 4, Vue Router, Pinia, Reka UI, axios, Material Symbols icons and the Space Grotesk and Plus Jakarta Sans fonts (bundled locally). Tests with Vitest (`npm test`, in `tests/js/`).
- **Database:** PostgreSQL, accessed only by Laravel. The database is `lancersky06`. Supabase, if used, only as the Postgres host (Storage and other extras only when a clear need appears).
- **Email:** Gmail SMTP in development; SendGrid in production **(planned, not set up)**, switched by environment config.
- **Web server (planned):** Nginx only if needed. Hosting is not decided.
- **Dev servers:** `php artisan serve` (port 8000, open the app here) and `npm run dev` (Vite; port 5173, or the next free one). A leftover `public/hot` file without a running Vite server makes the page load blank. `npm run build` writes the assets used when Vite is not running. To view the app on a phone through a tunnel, serve the built assets (not Vite); Laravel does not trust proxy headers, so HTTPS has to be signalled by the server (for ngrok, use a temporary router script outside the repository).
- **Tests:** `php artisan test` (in-memory SQLite) for the backend, `npm test` (Vitest, `vitest.config.js`) for the frontend; style with `vendor/bin/pint --test`.

## Project Structure

What exists:

```text
C:\LancerSky
├── Project Docs/  → this documentation system
├── app/
│   ├── Http/Controllers/  → Auth/SessionController, Auth/PasswordResetController, MeController, ProfileController, ExperienceController, ExperienceImageController
│   ├── Http/Requests/     → Login, ForgotPassword, VerifyResetCode, ResetPassword, UpdateProfileRequest, StoreExperienceRequest, UpdateExperienceRequest, StoreExperienceImageRequest, Concerns/NormalizesEmail
│   ├── Http/Resources/    → UserResource, ProfileResource, ExperienceResource, ExperienceImageResource
│   ├── Models/            → User, Profile, OtpCode, Experience, ExperienceImage
│   ├── Enums/             → ExperienceType, FreelanceKind, ImagePurpose
│   ├── Services/          → OtpService, PasswordResetVerification, AvatarService, ExperienceService, ExperienceImageService, ImageRedrawer
│   ├── Support/           → ExperienceRules
│   ├── Mail/OtpMail, Exceptions/OtpCooldownException, Console/Commands/SetUserPassword
│   └── Providers/         → AppServiceProvider (rate limiters)
├── bootstrap/app.php      → guest redirect, JSON errors for the API
├── database/              → migrations, UserFactory, ProfileFactory, DatabaseSeeder, ExperienceSeeder (data/experiences.json)
├── routes/                → web.php (page and JSON routes), console.php
├── resources/
│   ├── css/               → app.css, tokens.css
│   ├── views/             → app.blade.php (Vue shell), mail/otp.blade.php
│   └── js/                → app.js, App.vue, router/, stores/, lib/, composables/, utils/, data/,
│                            layouts/ (AppLayout, AuthLayout), components/ (auth, browse, experience with its detail/ folder, home, leads, shell, ui), views/ (Home, Browse, Profile, ProfileEdit, Experience, ExperienceForm, ExperienceDetail, Services, ServiceDetail, auth/)
├── public/                → favicon.svg and other public files (built assets are git-ignored)
└── tests/                 → Feature/ (PHPUnit), js/ (Vitest)
```

The experience classes were built on 2026-12-04 (see "Experiences backend" below).

- The root `CLAUDE.md` and `AGENTS.md` are Laravel-generated bootstrap files (they ask to install Laravel Boost). They are not project rules; the rules are in `Project Docs/CLAUDE.md`.
- **Editor settings:** set `css.lint.unknownAtRules` to `ignore` in `.vscode/settings.json` for Tailwind 4's `@source`.
- **Git:** repository at `C:\LancerSky` (branch `main`), remote `origin` is `shahbazkhan74659-crypto/LancerSky06` on GitHub (HTTPS). `.env`, `vendor/`, `node_modules/` and `public/build/` are ignored; `Project Docs/` is tracked.

## Components and Boundaries

- **Vue talks only to the Laravel API.** It never reads the database directly.
- **Laravel owns** authentication, reset codes, sessions, rate limits, profiles, experiences and their uploads (built); lead CRUD, search, moderation, reports, slot booking, contact locking, admin actions and scheduled jobs (planned).
- **Single URL for sign-in:** all five screens share `/login`; the URL changes only when Home (`/`) appears.
- **Server first:** a sign-in screen changes only after the server has accepted the step.
- The session cookie needs the frontend and API on the same parent domain. Vue is served by the same Laravel site.

## Frontend

All paths are under `resources/js/`.

### Start-up, routing and API calls (built)

- `app.js` asks `GET /api/me` before mounting, so a signed-in visitor never sees the sign-in screen flash. It asks again when the tab becomes visible; only a 401 signs the visitor out. `App.vue` holds the router view and toasts and returns to `/login` when the session ends.
- `router/index.js`: `/login` (`AuthLayout`) and `/` (`AppLayout`), whose children are `home`, `browse`, `profile`, `profile/edit`, `experience`, `experience/new`, `experience/:slug`, `experience/:slug/edit`, `services` and `services/:id` (an unknown experience or service id goes to the list; `experience/new` also goes to the list at 15 entries); other addresses go to `/`. A new signed-in page is a child of the `/` route, with `meta.nav` naming the navigation item to highlight. Guests are kept on `/login`, signed-in users away from it.
- `lib/http.js`: one axios instance (CSRF header from the cookie) and `errorInfo(error)`.
- `stores/auth.js` (Pinia): the only file that calls the auth API. Holds `user` and the reset progress (email, expiry, resend time, verified; never a code or password) in `sessionStorage`. Calls return `{ok, ...}` and never throw; on 419 it fetches a fresh CSRF cookie. `errorText` gives the screen message.
- `composables/useAuthScreen.js`: which of the five screens shows, the order rules (reset screens need a requested, then a verified, code), memory across a refresh, and the page title. The browser's Back button does not step between screens.
- `composables/useTheme.js`: dark unless this browser saved `light` (key `lancersky:theme`); the rule is repeated in `views/app.blade.php`.

### Sign-in screens (built; authentication is complete)

> A screen changes only after the server has said yes. There is no sign-up.

| Screen (`views/auth/`) | Purpose | Server call |
|---|---|---|
| `SignInView` | Email, password, "Remember me", "Forgot password?" | login |
| `ForgotPasswordView` (Step 1 of 3) | Email for a code | forgot |
| `VerifyCodeView` (Step 2) | Six-digit code, resend and expiry countdowns from the server | verify, forgot |
| `VerifiedView` (Step 3) | "Go to Home" or "Reset password" | continue |
| `NewPasswordView` (Step 3) | New password with a strength bar | reset |

- A 429 resend cooldown opens the code screen with its countdown; an expired verification (403) returns to the email screen with a message.
- `layouts/AuthLayout.vue`: theme switch and a framed card (form 5 of 12 columns, blue panel 7). The panel is `SignInPlinth` or `ResetPlinth`.
- **Desktop (1024px and wider):** the page never scrolls. `app.css` also sets `overflow: hidden` and `overscroll-behavior: none` on the page while a sign-in screen (`data-auth-screen`) is shown, so swiping cannot drag it. The card is a fixed 1120 x 680px, so it has the same size on all five screens, in the exact centre of the window, with equal side gutters so it never reaches the theme switch (top right). `composables/useFitScale.js` shrinks it, never enlarges it, when the window is smaller (about 90% in a 1366 x 650 window, 75% in 1366 x 543). Spacing is tighter here than on small screens (`lg:` classes).
- **Below 1024px:** the panel sits under the form and the page scrolls. A phone layout is not designed yet.
- Shared controls: `components/ui/` (button, field, password field, checkbox, icon, toasts) and `components/shell/` (brand mark, theme toggle).
- Terms of Service and Privacy Policy are plain text; those pages do not exist.
### App shell and Home (built 2026-12-01, frontend only)

Ported from the Home page of `C:\LancerSky_Frontend` only.

- `layouts/AppLayout.vue`: skip link, `AppHeader`, `<main>` with the page, `AppFooter`. While the shell is shown (`data-app-shell`), `app.css` turns off vertical overscroll, so the page stops at the footer without bouncing.
- `components/shell/AppHeader.vue`: fixed 52px header (`h-13`; 64px until 2026-12-04) with the brand, six nav items (Home, Browse, Services, Clients, Blog, Planner; "Projects" removed 2026-12-04, also from the drawer and the footer's Explore), a notification button with a badge, the theme switch and `UserMenu`. Below 1280px the nav moves into a left drawer; below 640px the theme switch is only in the drawer.
- `UserMenu.vue`: name and city (from the real profile, `-` without one), the signed-in email (real), Profile, Experience, Settings and Log out ("My leads" removed 2026-12-02 at the owner's request).
- `AppFooter.vue`: about text, Explore, Trust & Safety, This Year's Plan and a bottom bar.
- `views/HomeView.vue`: register strip, date, welcome and quick actions; three lead totals; pipeline board; follow-ups; running projects (client and own, four rows then scroll; sample data in `sampleProjects`) beside two smaller cards, today's tasks (`components/home/DailyTasksCard.vue`, ticks and edits live only on the page for now) and activity (`ActivityCard.vue`: anonymous counts and "someone liked" lines, because nobody can create an account); current clients (three at a time, with service, requirement, a red deadline and progress; sample data in `sampleClients`). The projects, tasks and activity cards share one 12-column row (6 + 3 + 3); the pipeline card matches the follow-ups column's height.
- **Browse (`views/BrowseView.vue`, route `browse`, built 2026-12-02, frontend only):** copied from `/browse` in `C:\LancerSky_Frontend`. **Layout (redesigned 2026-12-02, layout only):** from 1024px a single card exactly one screen tall under the header, in two columns. **Left (4/12):** the "map desk" heading (no coverage chip; the same 4rem height as the right toolbar so the two headers line up), search and the "Observed need" dropdown on one row (search is the wider 3/5), the numbered list of businesses (the only part that scrolls, inside itself; the selected row is scrolled into view). There is no pager, no count bar and no Sort (all removed at the owner's request); the list runs to the bottom of the column. **Right (8/12):** the Map view / Dense list switch, coordinates and zoom buttons, the colour legend with the Sector and Town dropdowns on its right, and the map area with the floating "selected business" card (compact; closed when the page opens and shown only after a row or pin is chosen; its close button also clears the selection, so the row highlight in the list goes too; no footnote line); the map never scrolls (the Dense list table scrolls inside the same area). The footer sits below the card, so scrolling the page moves the whole card, map included. Below 1024px the columns stack, map first, and the page scrolls. Filtering, selection and the table work in the page, but **Browse has no data (changed 2026-12-02)**: `directory` and `savedLeads` in the page are empty arrays, and the page shows honest empty states ("No businesses yet. There is no data to show." in the list column, the Dense list table and the map placeholder, kept apart from "No results match" when filters hide everything). The Observed need, Sector and Town dropdowns are empty and disabled ("No needs yet" and so on); their lists will come from real data. `sampleDirectory` and `sampleLeads()` in `data/sample.js` are now used only by Home. **The map is a placeholder** (`components/browse/MapPlaceholder.vue`, same props and methods as the map component it will be replaced by); zoom and Reset buttons show but do nothing. "Add to my leads", "Open case file" and the table's Add / Open are inert because no lead pages exist. New shared parts: `components/ui/SegmentedControl.vue` (uses Reka UI) and `components/leads/StatusChip.vue`; `CATEGORIES`, `CITIES`, `NEEDS` and `stageById` are in `data/constants.js`. The page needs no Laravel change: the catch-all page route already serves `/browse` to signed-in users. **Browse stays static (no backend) until the owner has a payment card for Google Maps** (see `DECISIONS.md`); until then map work is done in the Google Maps app, and no feature may depend on a map inside LancerSky. Planned for later, not built: the Google Maps JavaScript API in place of `MapPlaceholder.vue`, and a `businesses` table holding the owner's own details (never Google's business data; a Google place ID may be stored).
- **Real and sample data.** The profile (header, account menu, Home's name and town, Profile, Edit profile) and the signed-in email are real. Home's leads, pipeline, follow-ups, projects, tasks, activity and clients, and the notification badge, are still sample data from `data/sample.js` (`composables/useHomeData.js` is the place to connect a real API). Browse has no data. Some text is fixed in the components.
- **Profile (`views/ProfileView.vue`, route `profile`, built 2026-12-02; reads the database):** copied from `/profile` in `C:\LancerSky_Frontend`: page strip, identity card (avatar, availability and work-type chips, Share / Edit buttons, name, location, the primary skills (`primarySkills`, up to 3, chosen in section 03 of Edit profile), email, portfolio, joined date, all skills, a Stats box with completeness), Bio with four facts, an Experience card (empty until experiences exist), and a data and privacy box. It is reached from the account menu (a `to` on the Profile item in `nav.js`), not from the header navigation, so no nav item is highlighted. **Data (changed 2026-12-02): the page reads the database, no sample data.** `stores/profile.js` calls `GET /api/profile` on each visit and maps the answer to the names the page uses; `ProfileController@show` returns the signed-in user's `Profile` through `ProfileResource` (no `id`, `user_id` or `photo_path`), or 204 No Content when the row does not exist (the app sends resources without a `data` wrapper, see `AppServiceProvider`). There is no loading screen: the page shows at once and fills in when the answer arrives (the store keeps the last profile of the same account while it refreshes, and clears it for another account); only a failed load replaces the page (Try again). **With no profile row the full page still shows** (changed 2026-12-02): the strip says "No profile yet"; the first card shows `-` for the name, location, chip and skills (the avatar shows `?`, Share is disabled, the email and Joined date stay real, Stats 00); the Bio card shows a centered "Nothing to show yet."; Experience shows its empty state. The name, town, availability, work type, skills, primary skills, portfolio, bio and the four facts are real; the email and the Joined date come from `auth.user`. **The four Stats tiles show a fixed `00`** (no leads or projects exist to count) and the **Experience card shows only "No experience added yet"** (no experiences table); the sample experiences, the "Sample" labels and `completedProjects` were removed from this page. The photo is the stored one (`photo_url`, an owner-only address; initials when there is none). **The row is written by Edit profile's Save** (see below; an Artisan command for this was built and then dropped at the owner's request, 2026-12-02); until a row exists the page shows "No profile yet". `UserAvatar` takes optional `name` and `photo` props and otherwise reads the profile store, so **the header avatar, the account menu and Home also show the real name, town and photo** (`-` and initials `?` while there is no profile; Home says "Welcome back" without a name; `App.vue` loads the profile whenever someone is signed in). `sampleProfile` and `sampleExperiences` were deleted. Tests: `tests/Feature/ProfileTest.php` (9 tests on the in-memory SQLite test database) and `tests/js/profile.test.js` (4 tests). Share copies a text summary (`composables/useClipboard.js`); Edit profile, the photo pencil and Update open Edit profile; Edit experience opens `/experience` and the empty card's Add experience opens `/experience/new` (since 2026-12-03); Data & backup and Privacy policy are inert (no pages yet). The source's Pinia stores and IndexedDB certificate files were not copied; certificates need the backend. New shared parts: `components/ui/PageStrip.vue`, `components/ui/SectionHead.vue`, `utils/profile.js` (`profileCompleteness`). The page needs no Laravel change (the catch-all route serves `/profile` to signed-in users). The older Profile notes under "Signed-in pages (older design)" remain history.
- **Edit profile (`views/ProfileEditView.vue`, route `profile-edit` at `/profile/edit`, built 2026-12-02; connected to the `profiles` table 2026-12-02):** copied from `/profile/edit` in `C:\LancerSky_Frontend`: page strip, header with a completeness box, four full-width cards (01 "Identity, location & photo": the photo with `components/ui/FileDrop.vue`, JPG or PNG up to 2 MB, via `utils/files.js`, on the left, and the name, town, state, availability cards, the Portfolio link and work type on the right; 02 "Bio" with a counter plus territory focus, primary stack, billing and response time; 03 "Skills" with `components/ui/TagInput.vue` up to 15 and, below it, **Primary skills**: up to 3 (`LIMITS.primarySkills`) of the added skills, picked as star chips, to show below the name on Profile; the first three skills added become primary on their own, a removed skill stops being primary, and only added skills can be picked; the order of sections 02 and 03 was swapped on 2026-12-02; 04 "Experience on Profile", added 2026-12-02: a checkbox list of the experiences created so far, of which at most 3 (`LIMITS.experiencesOnProfile`) can be ticked to show on Profile; it only chooses, experiences are created, edited and deleted on their own pages (built 2026-12-04; choosing the ones for Profile is not built); **until then the list is empty and the section shows only "No experiences yet" (owner's choice); nothing from it is saved**) and a sticky bottom bar (shorter since 2026-12-04, with small buttons, to match the experience form's). **At the owner's request (2026-12-02) the "Live preview" card and the "Location hub" block were removed, and the photo card was merged into the identity card, so there is no side column. The Headline and the Second link fields were removed too (Profile's second-link line shows only when one exists, so it stays empty).** **Saving (built 2026-12-02): the form loads the signed-in user's profile row (blank, with availability `available`, when there is none) and "Save profile" creates or updates it** through `stores/profile.js` `save()`, one multipart `POST /api/profile` (`UpdateProfileRequest`, rules from `Profile::rules()`); on success a toast "Profile saved" and a move to `/profile`; on a refusal the server's field errors show under the matching fields. The page shows at once (no loading screen) and refills from the server's answer only while the owner has not edited. **Photo:** the picked file is previewed in the browser and uploaded with Save (`photo`), or deleted with `remove_photo`; `AvatarService` redraws it with GD (JPEG/PNG up to 2 MB and 4096 x 4096 px; orientation applied; transparency flattened on white; at most 1024 px; written as a JPEG, so metadata is dropped) and keeps it at `avatars/{user_id}/{random}.jpg` on the private `local` disk; it is read only through `GET /api/profile/photo` (owner only, `Cache-Control: private`), and `photo_url` carries `?v=` (the profile's `updated_at`) so a new photo is never served from a stale cache; the old file is deleted after the new row is saved. The Portfolio link still shows a required mark, but the server treats it as optional. The source's `useForm` leave-page guard and confirm dialog were not copied; the top strip shows "Draft pending" or "Up to date", and the bottom bar shows "Unsaved changes" only after something changes (nothing is shown otherwise). Reached from Profile (Edit profile, the photo pencil that scrolls to the photo card, and Update); Cancel and Save go back to Profile at the scroll position it was left (the router's `scrollBehavior` opens new pages at the top and restores the position on back).
- **Experience (`views/ExperienceView.vue`, route `experience`; connected 2026-12-04):** the own entries, newest start date first, with loading, failed and empty states, the capacity panel and, in each card's menu, View, Edit and Delete (asks first, `components/ui/ConfirmDialog.vue`). Data comes from `stores/experiences.js`, which keeps each entry in the form's shape plus `slug` (`utils/experienceAddress.js`: id and title). `data/experienceSamples.js` is no longer imported (deletion awaits the owner). Profile and Edit profile do not show experiences yet.
- **Add experience (`views/ExperienceFormView.vue`, route `experience-new` at `/experience/new`; rebuilt and connected 2026-12-04):** four types (Job, Freelance, Internship, Projects); a selector switches between them, and Freelance has a second selector for three layouts. One centred column of numbered cards, each with a one-line note, then a sticky full-width bar with Cancel and Save experience (no Revert, no live preview). Typed values are kept when switching: title, link, start date, end date, location, description and About are shared by all four, company by Job, Internship and Freelance (labelled "Client" there); the rest is kept per type (`form.job`, `form.internship`, `form.projects`, `form.freelance`).
  - **Every form:** **01 Basics**, **02 Description** (200 characters, shown on the list card), the type's own cards, and **About this experience** last (2,000 characters, `LIMITS.experienceAbout`). Start date and End date are full days; there is no "Ongoing / Present" checkbox, and an empty End date means ongoing (hint under the field). The End date picker does not offer days before the Start date (a typed date, or a later change of Start, can still get past this).
  - **Job:** Basics: job title / post, company, speciality, company link, location, employment type (Full-time, Part-time, Contract). Then 03 Role & responsibilities (up to 8 rows: role name 40, sentence 160), 04 Speciality & skills (up to 10 skill tags, primary focus 280), 05 Your best results (up to 3: what got better, by how much, how), 06 Career timeline (up to 6: title, date, note), 07 About. No status, team size, proof link or certificate.
  - **Internship:** Basics: post / intern role, company, company link, location, mode (On-site, Remote, Hybrid), department / team. Then 03 What I worked on (up to 8 rows of 160), 04 Certificate (one JPG or PNG up to 2 MB), 05 Projects built here (up to 6: name, category, description, "Tech stack & tool tags" with no limit on the form (the server caps them at 30), one repo or live site URL), 06 About.
  - **Projects:** Basics: project title, subtitle, repository / link, location, status (In progress, Live / Shipped, Archived), team, platform, version; no company. End date is disabled and shown empty while the status is "In progress" and open for the other two; the shared value is not cleared, so a date typed on another type survives. Then 03 Problem statement (600), 04 Screenshot, 05 Tech stack (Frontend, Backend and Database tags; the server caps each at 30), 06 Key features (up to 6: title, short description), 07 About.
  - **Freelance:** Basics for all three layouts: project title, client, service type (a dropdown with each layout's own combinations, plus "Other"), client link, location, revision rounds; no engagement or status. **Logo, Thumbnail & Video:** 03 Client brief, 04 Deliverables, 05 Work gallery (4 images with captions), 06 Services (tags), 07 Client outcome. **Frontend & Website:** 03 Screenshot and live page URL, 04 Build stack tags and up to 2 metrics, 05 Client brief, 06 Deliverables, 07 Client outcome. **Client Projects & SEO:** 03 up to 3 result metrics, 04 up to 8 small client projects, 05 up to 8 SEO deliverables and tags, 06 Client brief, 07 Client outcome. Each ends with 08 About. Brief 400, outcome 300, deliverables up to 8 (title and note); brief, deliverables and outcome are shared between the layouts.
  - **Required fields (2026-12-04, `utils/experienceValidation.js`):** title, description, start date, and company or client (not on Projects). Everything else is optional. A completely empty row is ignored; a partly filled one needs its main field (responsibility sentence; label and value for results and metrics; title for milestones, deliverables and features; name for internship and client projects; an image for a gallery caption). **Save checks the form on screen** (its type and layout): messages appear under the fields, the bar counts them and the first is focused; they clear as fields are fixed. When nothing is missing the form is sent; Laravel checks the same rules again (`ExperienceRules`), so the two must be changed together.
  - Parts: `components/experience/` (`JobFields`, `InternshipFields`, `ProjectFields`, `FreelanceFields`, `ImageAttach`, and `jobForm.js`, `internshipForm.js`, `projectsForm.js`, `freelanceForm.js` for limits and blank rows), `components/ui/RepeatList.vue`. `TagInput`'s `max` is optional (no limit when left out; each tag 40 characters); `SegmentedControl` has a `disabled` prop. A picked image is held in the page until Save uploads it; stored ones show a thumbnail.
- **Edit experience (route `experience-edit` at `experience/:slug/edit`):** the same form filled from the stored entry, with the type and layout locked. **Save** (add and edit) checks the form, saves the experience, then uploads, re-captions or deletes pictures one by one (`utils/experienceSaving.js`); server messages show under fields or above the bar. If a picture is refused the owner is left on the edit page. Delete entry asks first. Only the id at the start of the address finds the entry; an unknown id goes to the list.
- **Experience detail (`views/ExperienceDetailView.vue`, route `experience-detail` at `experience/:slug`; rebuilt 2026-12-04 from six Stitch designs; reads the stored entry):** read-only apart from Delete entry. An old title in the address is corrected. A shared frame (context strip; masthead with number, type, title, company or subtitle, speciality or service, link, period, location, Edit, Print and Delete; the **Entry record** panel; "About this experience" as a centred column; bottom bar "Entry 0N of 06") around one of six layouts in `components/experience/detail/`: `JobDetail` (responsibilities with role names, focus and skills, result stat blocks, career timeline with tenure), `InternshipDetail` (work items, certificate, project cards with tags and link), `ProjectsDetail` (problem statement, screenshot, grouped tech stack, features), `LogoDetail` (brief, deliverables, gallery, services, outcome), `WebsiteDetail` (browser-framed screenshot, stack and metrics, brief, deliverables, outcome), `SeoDetail` (result blocks, client ledger, SEO deliverables and tags, brief, outcome). Shared blocks: `DetailCard`, `StatBlocks`, `CheckList`, `TagList`, `QuoteCard`, `OutcomeBlock`, `ImageStandIn`. Empty sections and blank rows are hidden; a gallery caption without a picture is still shown ("No image added"), and the website screenshot card says "Live build" only when there is a live URL. The Entry record holds only facts the masthead does not show (for example duration or turnaround, mode, counts, "Added"). Periods read "Jan 2023 – Mar 2025"; an empty end date shows "Present"; durations and counts are worked out, never typed. The description is shown on the list only. Pictures are shown from their owner-only address and open at full size; the certificate can be downloaded. **Shared data and helpers:** a sample entry has exactly the form's shape; `data/experienceOptions.js` holds the types, layouts, services and other choices used by form, list and detail; `utils/experience.js` makes the period, duration, labels and record rows. `sampleExperiences`, `sampleEditSlug` and the old detail layout were removed.
- **Only Home, Browse, Profile, Edit profile, the Experience screens and Log out work.** Pages that do not exist have no `to` in `components/shell/nav.js`, the footer or the page; `components/ui/PageLink.vue` then renders an inert button (`BaseButton` does the same). Add `to` when a page is built.
- Tests: `tests/js/` has `auth`, `fitScale`, `home` and `profile` tests; `tests/Feature/` the PHP tests. **No permanent tests cover experiences** (backend or screens). The PHP suite (83) passed after Step 5 on 2026-12-04; the JavaScript tests have not been run since the screens were connected.
- **Page scaling (rule for all signed-in pages, past and future):** `AppLayout.vue` wraps the routed page in a CSS `zoom` equal to the sign-in card's scale (`loginScale()` in `composables/useFitScale.js`, kept current by `composables/useLoginScale.js`). A page needs nothing extra: it is built at normal size inside `<main>` and shrinks with the sign-in card, so every page's parts are the same size as the sign-in card's. The header and footer are outside the zoom and not scaled. Never size a new page against the unscaled window or add its own scaling. **Full-height pages:** viewport units inside the zoom are zoomed too, so `AppLayout.vue` also sets the CSS variable `--page-zoom` (the scale, only while the zoom is applied). A page that must fill the screen divides by it, for example Browse's `h-[calc((100dvh-3.25rem)/var(--page-zoom,1)-3rem)]` (3.25rem is the unzoomed header; `main` has `pt-13` and `html` a `scroll-padding-top` of 4.25rem to match; 3rem Browse's own zoomed padding).

### Signed-in pages (older design)

**Replaced 2026-12-01** for the shell and Home by the section above (see `DECISIONS.md`). Kept as history only: it describes an older build, not this project. The Profile and Edit profile pages have since been built (see above).

- `layouts/AppLayout.vue` wraps Home and Profile (each page wraps itself; there are no nested routes yet). No sidebar and no subheader.
  - **Header:** compact logo (links to Home); nav labels with icons: Home, Browse, Projects, Services, Clients (only Home is a link; the active one is underlined; shown from the `lg` breakpoint; below it the same five appear as an icon-only blue bottom bar, fixed under the scrolling area, with a white pill behind the active page); a notification bell with a mock badge of 2; the sun/moon theme switch (`ThemeSwitch`, signed-in pages only); a thin vertical divider; the avatar button. (No slot count during the private year.)
  - **Avatar menu:** Profile (opens `/profile`) and Log out work; Experience, My Leads and Settings only close the menu. It closes on an outside click, Escape or a choice.
  - Below the header, the page and then `components/AppFooter.vue` scroll together; on a short page the footer sits at the bottom.
- `AppFooter`: about text, Explore, Trust & safety, "This year's plan" and a bottom bar. Explore repeats the header navigation with its icons (`lib/navItems.js`, shared by the header, bottom bar and footer; only Home is a link). Everything else is static, and the legal and removal pages do not exist.
- The screens do not mention slots or lead submission; they describe the private-year plan instead. The slot design below stays as the commercial plan.
- **Page rules:** pages span the full width, add no centred or max-width wrapper and no top padding (see `DECISIONS.md`).
- `pages/HomePage.vue`: **mock dashboard.** Only the greeting is real. Stat cards, pipeline, checklist, "My plan for this year" and 3 sample leads are hard-coded, and no button does anything.
- `pages/MyProfilePage.vue` (`/profile`): **read-only, connected to the API.** From 1024px it shows `components/ProfileDesktop.vue`, copied from `SDesign/Profile/Redesign_Profile` (header panel with round photo, name, city, top 3 skills, email, portfolio, joined date from `created_at`, skill chips, static Share and Edit buttons, stats card; then Bio and the latest 3 experiences). The Share and Edit buttons sit at the top right under an "Available for new projects" badge; that badge and the stats are **made up** (the design's "Profile strength" badge was removed). Below 1024px it shows `components/ProfileMobile.vue`, the content area of `SDesign/Profile/Redesign_Profile/Redesign_Profile` (profile panel with photo, compact static buttons and one **made-up** single-line availability badge with a "Full-time & Contract" pill inside it; sample stats labelled Stars, Running, Done, Network; Bio; the latest 3 experiences as cards with an entry count). Both views show "Not provided" for missing values, have loading and retry states, and return to sign-in on a 401. "Contact support" and "Report an issue" are static text. When Stars become real, counts need short formatting (6K, 1.2M).
- `components/UserAvatar.vue`: the profile image from `user.profile.avatar_url`, else initials, else a person icon. Used on the Profile page and in the header. There is no upload control.
- Forms to edit the profile, experiences and image are not designed yet.

### Styles (built)

- `resources/css/app.css` and `tokens.css`, copied from `C:\LancerSky_Frontend`: square corners, 2px borders, hard shadows, type utilities (`t-h1`, `t-label` and so on), `.card` and `.control`.
- `.scroll-area` / `.scroll-area-x` give boxes that scroll inside a page a thin, light scrollbar with no arrows.
- No page shows a scrollbar (`app.css` hides it on `html`; pages still scroll). Areas that scroll inside a page, such as boards, tables and drawers, keep theirs. **Every box that scrolls on its own uses `.scroll-area`** (`.scroll-area-x` for sideways-only boxes): a thin, light scrollbar with no arrows. Scrolling carries on to the page at the box's ends (the owner tried blocking that and preferred the normal behaviour).
- **Services (`views/ServicesView.vue` at `services`, `views/ServiceDetailView.vue` at `services/:id`; built 2026-12-09, frontend only):** the list comes from `C:\LancerSky_Frontend` and was redesigned; the detail page is our own design. **Data is sample data in memory** (`stores/services.js` over `sampleServices()` in `data/sample.js`, with `byId`, `markUsed` and `remove`), so a refresh brings deleted services back; there is no table or API yet. A service has `id`, `title`, `summary`, `tags`, `description` (three lines), `points` (4 to 5 bullets), `problem`, `solution`, `hook`, `pitch` (with `[Client Name]`, `[Business Name]`, `[City/Area]`, `[Your Name]` placeholders) and `uses`. **List:** numbered cards with short top and bottom bands and one middle section (description and points); names link to the detail page; "Copy proposition" (title, problem, deliverable, hook) and Delete (`ConfirmDialog`); "Add service" and "Edit" are disabled until the editor exists; the sticky **Pitch composer** fills a service's pitch from a lead (`fillPitch` in `components/services/pitch.js`, leads from `sampleLeads()` that are not closed, `CLOSED_STAGES`), shows a live message and copies it (`useClipboard`) or opens WhatsApp (`whatsappHref` in `utils/format.js`, shown when the lead has a `whatsapp` number; two sample leads were given one). **Detail:** exactly one screen tall from `lg` (`100dvh` minus the header, divided by `--page-zoom`) with the footer below, as on Browse; left card (number, tags, title, description, points, "What you deliver", hook, Delete), right blue panel (pitch message, words, characters, times copied, Copy pitch); the pitch box scrolls inside itself; an unknown id goes to the list.
- Colours are named tokens (`bg-surface`, `text-muted`, `border-line`) with a dark and a light set; default Tailwind colours are removed. The blue panel keeps the same colours in both themes. **In the light theme body text is weight 500 with default font smoothing** (`app.css`, `:root:not(.dark) body`): dark text on a light page looks thinner, and every light text colour already passes 4.9:1 contrast, so the weight was the fix; headings, labels and chips set their own weight.

## Backend

**Built:** authentication, the profile (read, save, photo) and experiences (2026-12-04), behind the login lock in `routes/web.php`. `UserResource` (`/api/me`) returns `id`, `email`, `email_verified_at` and `created_at` only; the profile and experiences have their own endpoints.

### Experiences backend

| Part | Responsibility |
|---|---|
| `ExperienceController`, `ExperienceImageController` | Find rows only through `$request->user()->experiences()` (another user's id is 404) and hand the work on |
| `StoreExperienceRequest`, `UpdateExperienceRequest`, `Support/ExperienceRules` | Input in the form's shape; drop empty rows and unknown keys; check; `columns()` maps `start`/`end` to the table. Update takes type and layout from the stored row |
| `StoreExperienceImageRequest` | One picture slot; the purpose must suit the type |
| `ExperienceService` | Create (limit of 15 inside a transaction with the user row locked, 409), update, delete |
| `ExperienceImageService`, `ImageRedrawer` | Redraw as JPEG, store privately, replace, delete files |
| `ExperienceResource`, `ExperienceImageResource` | Answer in the form's shape; never `user_id` or file paths |

### Configuration

- **Database:** local PostgreSQL service on `127.0.0.1:5432`, database `lancersky06`, user `postgres`. `config/database.php` reads `PG_USERNAME` and `PG_PASSWORD` for `pgsql` (see `DECISIONS.md`).
- **`.env`:** `APP_NAME=LancerSky`; sessions, queue and cache use the database; `MAIL_MAILER=smtp` (Gmail, `smtp.gmail.com:587`, app password); a real reset email was sent and its code accepted on 2026-12-01. It holds the secrets and stays out of git.

### Access (locked by default)

- **Only `/login` is open to everyone.** Besides it, only the five sign-in API calls are public (continue and reset refuse without a verified code). Files in `public/` (built scripts, styles, icon) can be downloaded by anyone, so they must never hold private data.
- `/` and every other page, current or future (including `/up`; there is no health check), need `auth`: guests are redirected to `/login`, signed-in users get the Vue shell.
- Unknown `api/...` addresses answer 401 to guests and 404 to signed-in users. A new API route must go inside the `auth` group, above that last route.
- A new page only needs a route in `router/index.js`.
- `AppShellTest` fails if any route without `auth` is missing from its public list.
- The private disk is not served by Laravel's `/storage` routes (`serve` is false).

### Endpoints

All are in `routes/web.php` under the `api` prefix, so the session and CSRF middleware apply (a missing or wrong token gives 419). `bootstrap/app.php` makes logged-out `api/*` calls answer with a JSON 401. Resources are not wrapped in `{"data": ...}`.

| Endpoint | Auth | Behaviour |
|---|---|---|
| `POST /api/auth/login` | no | `email`, `password`, optional boolean `remember` (30-day cookie). 200 with the user and a regenerated session; the same 422 for an unknown email, a wrong password or no password. Clears a pending verification. Limits: 5 a minute per email and IP, 20 per 15 minutes per IP. Never creates an account |
| `POST /api/auth/password/forgot` | no | `email`. **An unknown email gets 422 "No account uses this email."** Otherwise mails a code before answering (503 if it cannot, with no cooldown left behind). 429 with `retry_after` during the 60-second cooldown; limits 5 an hour per email, 20 per IP |
| `POST /api/auth/password/verify` | no | `email`, `code`. Regenerates the session, stores a 10-minute verification in it and sets `email_verified_at`; does not sign in. Bad code: 422. Limits: 10 an hour per email, 20 per 15 minutes per IP |
| `POST /api/auth/password/continue` | verification | Signs in and uses up the verification; 403 without one |
| `POST /api/auth/password/reset` | verification | `password`, `password_confirmation`. Sets the password, deletes all of that user's sessions, does not sign in; 403 without a verification. A rejected password keeps it |
| `POST /api/auth/logout` | yes | Invalidates the session, new CSRF token, 204 |
| `GET /api/me` | yes | The user: `id`, `email`, `email_verified_at`, `created_at` |
| `GET /api/profile` | yes | The own profile with `photo_url`; 204 when there is none |
| `POST /api/profile` | yes | Create or update the own profile (multipart; every field sent; optional `photo` file or `remove_photo`). 200 with the profile; 422 with field errors. `user_id` is never read from the body |
| `GET /api/profile/photo` | yes | The own photo from the private disk; no user id in the URL; 404 without one |
| `GET /api/experiences` | yes | The own experiences, newest start date first, in the form's shape, with the details of their pictures |
| `POST /api/experiences` | yes | JSON in the form's shape. 201; 422 with field errors; 409 at the limit of 15 |
| `GET /api/experiences/{id}` | yes | One own experience |
| `PUT /api/experiences/{id}` | yes | Every field sent again; type and layout cannot change. 200; 422 |
| `DELETE /api/experiences/{id}` | yes | 204 |
| `POST /api/experiences/{id}/images` | yes | Multipart `purpose`, `position` (gallery 0 to 3), `image`, `caption` (gallery, 80). Adds or replaces the slot (201 or 200); without `image` changes only the caption of a filled slot. Certificate: internship; screenshot: projects and website; gallery: logo |
| `GET /api/experiences/{id}/images/{image}` | yes | The own picture from the private disk; `?download=1` saves it |
| `DELETE /api/experiences/{id}/images/{image}` | yes | 204, removes the row and the file |

Another user's experience id, a non-numeric id or an id over 18 digits gives 404. A write without a CSRF token gives 419, for guests too.

### Sign-in and password logic

- **No sign-up.** Accounts are made, and a first password set, with `php artisan user:password {email}` on the server (hidden prompt; asks before creating an account).
- Passwords: 10 to 72 characters (`User::PASSWORD_RULES`), bcrypt (12 rounds) through the `hashed` cast, hidden from responses. "Remember me" lasts 30 days (`config/auth.php`); a password reset replaces the remember token, and signing out ends it; "Go to Home" is not remembered. The cast applies only when saving through the `User` model.
- `PasswordResetVerification` keeps `{user_id, expires_at}` in the server session: made by verify, used once by continue or reset, cleared by a new code request or a sign-in. Ending sessions relies on the database session driver.
- `OtpService`: 6-digit code from `random_int`, stored as an HMAC-SHA256 hash keyed with the app key, 10-minute expiry, 5 attempts, 60-second resend cooldown (`OtpCooldownException` carries `retryAfter`), older unused codes invalidated on a new issue, row locked while verifying (SQLite ignores the lock; the flow has run on PostgreSQL, but simultaneous verification has not been tested).
- `OtpMail`: plain text, subject "Your {app name} password reset code", sent while the request waits; a failure is logged.

### Validation and files

The profile, photo and experience rules are **built**.

- **Profile** (built; `UpdateProfileRequest` with `Profile::rules()`): `name`, `city`, `state` required, max 60; `availability` one of `available`, `busy`, `unavailable`; `work_type`, `territory_focus`, `primary_stack`, `billing`, `response_time` max 40; `portfolio_url` optional http/https, max 2048; `bio` max 100,000; at most 15 skills of 40 characters, no duplicates ignoring case; at most 3 primary skills, each one of the skills.
- **Experience** (built; `ExperienceRules`): required `title` (100), `description` (200), `start`, and `company` (80) except for projects; `kind` for freelance. `link`, project and live-page URLs http/https, max 2048; `location` 40; `about` 2,000; `end` not before `start`. Row lists keep the form's limits and a started row needs its main field. Job skills 10; other tag lists 30 of 40 characters. A project "In progress" has no end date; "Live / Shipped" without one gets today's date in India (the app runs on UTC). Pictures: jpg or png, 2 MB, 4096 x 4096 at most; certificate for internship, screenshot for projects and website, 4 gallery slots (caption 80) for logo, none for job and SEO; stored as JPEG at most 2048 px.
- **Profile photo** (built; `UpdateProfileRequest`, `AvatarService`): jpg, jpeg or png, max 2 MB and 4096 x 4096 pixels; redrawn with GD (orientation applied, EXIF and appended content dropped, transparency flattened on white, at most 1024 px, saved as JPEG); the old file is deleted after the row is saved. `memory_limit` is raised to 256M for the decode.
- **Storage:** private `local` disk, `storage/app/private/avatars/{user_id}/` (built) and `experiences/{user_id}/{experience_id}/` (built; certificate, screenshot and gallery, owner only), random names. Responses give owner-only URLs, never paths. Hosting must keep these folders persistent and backed up, and provide PHP `gd` and `exif`.

## Data Model

Built and migrated on `lancersky06`: `users`, `otp_codes`, `profiles` (added 2026-12-02), `sessions`, `experiences` and `experience_images` (added 2026-12-04; in use by the screens), and Laravel's cache and jobs tables (10 migrations). `users`, `otp_codes`, `profiles`, `experiences` and `experience_images` hold the app's own data. Every table below marked planned does not exist yet.

- **users:** `id`, `email` (unique), `password` (nullable), `email_verified_at`, `remember_token`, timestamps. No `role` or name.
- **otp_codes:** `id`, `email` (indexed), `code_hash`, `expires_at`, `attempts`, `consumed_at`, `ip`, timestamps
- **sessions:** Laravel's database session table
- **profiles (table built 2026-12-02; read and written the same day through the `Profile` model, `User::profile()` (hasOne), `GET /api/profile`, `POST /api/profile` and `GET /api/profile/photo`):** 18 columns. `id`, `user_id` (unique, foreign key to `users.id`, cascade on delete: one profile per user), `name` (60), `city` (60), `state` (60), `availability` (20, default `available`; `available` | `busy` | `unavailable`), `work_type` (40, nullable), `portfolio_url` (2048, nullable), `bio` (text, nullable; up to 100,000 characters, `Profile::MAX_BIO`, checked in Laravel and on the form), `photo_path` (nullable; a file path, not the image), `territory_focus`, `primary_stack`, `billing`, `response_time` (each 40, nullable), `skills` (jsonb, default `[]`), `primary_skills` (jsonb, default `[]`), timestamps. Skills stay in two JSON columns for now; the limits (at most 15 skills, at most 3 primary, primary a subset of skills) must be enforced in Laravel when the API is built. Migration `2026_12_02_000001_create_profiles_table.php`. A user without a row still has to complete the profile.
- **experiences (table built 2026-12-04; model `Experience` and `User::experiences()` added the same day; `ExperienceController`, `ExperienceService` (limit of 15 with a row lock, 409; type and layout fixed on update) and `ExperienceResource` (the form's shape, with picture details) added; validation in `app/Support/ExperienceRules.php`, `StoreExperienceRequest` and `UpdateExperienceRequest` (input in the form's shape; empty rows and unknown keys dropped; unlimited tag lists capped at 30 of 40 characters; a project in progress has no end date, a shipped one without gets today's in India), and the API routes below):** `id`, `user_id` (cascade on delete), `type` (20), `kind` (20, nullable; freelance layout), `title` (100), `company` (80, nullable), `link` (2048, nullable), `location` (40, nullable), `start_date`, `end_date` (nullable), `description` (200), `about` (2000, nullable), `details` (jsonb, default `{}`; the type-specific fields), timestamps. Index on (`user_id`, `start_date`). Enforced in Laravel: at most 15 per user, allowed values, required `company` and `kind` by type, end not before start. **Address (built 2026-12-04):** id and name, `/experience/12-billing-console`; only the id finds the row, so there is no slug column.
- **experience_images (table built 2026-12-04; model `ExperienceImage`; used since the same day by `ExperienceImageService`, which keeps JPEGs redrawn by `ImageRedrawer`, at most 2048 px, under `experiences/{user}/{experience}/`; `AvatarService` uses the same redrawer):** `id`, `experience_id` (cascade on delete), `purpose` (20; certificate, screenshot, gallery), `path`, `original_name`, `size` (bytes), `caption` (80, nullable), `position` (default 0), timestamps. Unique (`experience_id`, `purpose`, `position`). Files go on the private disk; deleting a row does not delete its file. Enums for `type`, `kind` and `purpose` are in `app/Enums/`.
- **leads (planned):** `id`, `business_name`, `category`, `city`, `state`, `needs[]`, `description`, `contact_phone`, `contact_whatsapp`, `contact_email`, `website_url`, `social_url`, `source` (`curated` | `submitted`), `submitted_by` (nullable), `status` (`pending` | `approved` | `rejected` | `removed`), timestamps
- **saved_leads (planned):** `id`, `freelancer_id`, `lead_id`, `pipeline_status` (`new` | `contacted` | `replied` | `in_talks` | `won` | `lost` | `not_interested`), `notes`, `last_contacted_at`, `created_at`; unique on (`freelancer_id`, `lead_id`)
- **lead_slots (planned):** `id`, `lead_id`, `freelancer_id`, `booked_at`, `released_at` (nullable), `release_reason` (`won` | `lost` | `not_interested` | `manual` | `expired`); active while `released_at` is null; max 3 active per lead, max 5 active per freelancer, unique active per (`lead_id`, `freelancer_id`)
- **lead_reports (planned):** `id`, `lead_id`, `reported_by`, `reason` (`wrong_info` | `outdated` | `spam` | `remove_request` | `other`), `details`, `resolved`, `created_at`
- **contact_log (planned, analytics only):** `id`, `freelancer_id`, `lead_id`, `channel` (`whatsapp` | `call` | `email`), `created_at`

Admins are created manually. How an admin is told apart from a freelancer is decided when the admin panel is built (roles come in v2.0).

## Lead Rules (planned)

- **Contact-detail lock is enforced in the API:** `contact_phone`, `contact_whatsapp` and `contact_email` are left out of any response unless the requesting freelancer holds an active slot on that lead.
- **Slot booking is atomic:** a transaction with row locking, so a 4th slot on a lead or a 6th for a freelancer cannot be booked.
- **Expiry:** a daily job releases every active slot booked more than 14 days ago (reason `expired`). Status or note updates do not extend it.
- **No money handling in v1.0.** Projects, Services, Groups and Notifications have no design.

## Data Flow

**Sign-in:**

1. On load the app asks `GET /api/me`; a guest sees `/login`.
2. The user sends email, password and "Remember me"; Laravel checks the hash, starts a server-side session (httpOnly cookie) and, if asked, sets the 30-day remember cookie.
3. The app moves to `/`.

**Forgotten password:**

1. The user asks for a code; for a known email Laravel stores its hash and mails it.
2. The user sends the code; Laravel verifies it and remembers that in the session.
3. The user either goes to Home (signed in) or sets a new password, which ends every session and remembered sign-in, and signs in with it.

**Profile (built):**

1. After sign-in or a refresh the app requests `GET /api/profile`; the header, menu and Home use the answer.
2. Profile and Edit profile request it again on opening, showing what is already stored meanwhile.
3. Save profile sends one multipart `POST /api/profile`; the answer replaces the stored profile.
4. The photo is loaded from `GET /api/profile/photo` with the session cookie.
5. The Experience screens load `GET /api/experiences`; Save sends the experience and then each changed picture; pictures are read from owner-only routes.

**Seeding (built):** `php artisan db:seed --class=ExperienceSeeder` adds six invented entries with photos from picsum.photos to the only user, once, and records their ids in `storage/app/private/seeded-experiences.json`. Never run plain `db:seed` on the real database (it creates a test user).

**Lead and slot flow (planned):**

1. Vue requests the lead list; Laravel returns public fields and "slots left", without contact fields.
2. The freelancer taps Book Slot; Laravel checks the limits in a transaction, creates a `lead_slots` row and adds the lead to My Leads as `New`.
3. Later responses for that freelancer include the contact fields.
4. The freelancer contacts the lead outside the app (contact taps are logged for analytics) and updates the status; the slot is released on `Won`, `Lost`, `Not Interested`, manually or by expiry.

**Other planned flows:** discover (filter by category, city and need), save and track (status and notes), submit a lead (duplicate check, admin approval), report a lead (admin review).
