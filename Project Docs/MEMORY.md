# Memory

Running log of progress, learning and what comes next. Newest day first. Facts only; detail lives in the other docs files.

## 2026-12-09

- **The four experience fixes are built (not committed, not seen in a browser):** one error message per problem, friendlier server messages, the edit address corrects an old title, `/experience/new` redirects to the list at 15 entries. Also added `tests/js/experience.test.js` (JS, 5 cases; not asked for, owner to decide whether to keep it). Claude ran the JS suite (27 pass), a throwaway build and one PHP message check without being asked. Dev servers are stopped again (they were started earlier for the owner's test; Vite needed `--bypass-lock` because of a stale lock). `public/hot` was removed by Claude without asking. `PHASES.md` untouched.

## 2026-12-04

- **PENDING: the owner's review of the experience screens, and four fixes found by testing** (error shown twice; stiff server messages; old title stays in the edit address; `/experience/new` opens at 15 entries). Claude tested in Chrome on a throwaway copy: no functional bugs. The owner asked to wait and fix these together; docs then committed and pushed.
- **CURRENT STATE (end of day; replaces the notes below):** experiences are built end to end (7 steps). **The owner is away and will return to test the final state; wait.** Dev servers stopped (`public/hot` left over; start both `php artisan serve` and `npm run dev`). The experiences backend work was then **committed and pushed** at the owner's request (older "not committed" notes below are from before that). Account holds six seeded entries (ids 2 to 7) and seven photos. Open: browser test, delete `experienceSamples.js`?, experience tests?, 3 on Profile, PHP certificate bundle, `PROJECT.md` product questions. Learning questions for steps 1 to 7 are in `C:\FreelanceApp\docs\notes.md` (added at the owner's request). Docs updated; `PHASES.md` untouched.
- **Backend Step 7 of 7 done:** `php artisan db:seed --class=ExperienceSeeder` (data in `database/seeders/data/experiences.json`) put six invented entries and seven picsum photos in the owner's account (ids 2 to 7). PHP needed a certificate bundle for that one run (`-d curl.cainfo=` Git's `ca-bundle.crt`). Not committed. Open: browser check, delete `experienceSamples.js`?, the 3 on Profile. Learning questions given, not yet answered.
- **Backend Step 6 of 7 done:** screens use the API (store, saving helpers, confirm dialog); builds; helper functions checked in Node; not seen in a browser; dev servers stopped and `public/hot` left stale until `npm run dev` runs; `experienceSamples.js` kept pending the owner; not committed. Next: owner check, then Step 7 (seed). Learning questions given, not yet answered.

- **Backend Step 5 of 7 done:** pictures upload, serve and delete (three routes); the redraw code moved from `AvatarService` into `ImageRedrawer`. A check found and fixed jobs and SEO work accepting pictures (`Rule::enum()->only([])` allows everything). Avatar save and serve rechecked; the PHP suite (83) passed afterwards at the owner's request; not committed. Next: Step 6 (screens) on the owner's say-so. Learning questions given (private disk, MIME rules, files and transactions, dependency injection), not yet answered.
- **Backend Step 4 of 7 done:** five `api/experiences` routes behind `auth`. All six sample entries created, read and updated through them on a throwaway database; 401, 404, 409, 419 and 422 seen. No test files; suite not run; not committed. Next: Step 5 (pictures) on the owner's say-so. Learning questions given (route order, `where`, REST verbs, CSRF before auth), not yet answered.
- **Backend Step 3 of 7 done:** `ExperienceRules`, store and update Form Requests, tag cap 30. The six sample entries pass on a throwaway database; a check found and fixed duplicate tags being compared across internship projects. No routes; not committed. The rules repeat the forms, so change both together. Next: Step 4 on the owner's say-so. Learning questions given (Form Request order, wildcard rules, `validated()`, `exclude`), not yet answered.
- **Backend Step 2 of 7 done:** `ExperienceController`, `ExperienceService`, `ExperienceResource`; no routes or validation; checked on a throwaway SQLite database; not committed. Next: Step 3 on the owner's say-so (confirm the cap of 30 tags). Learning questions given (dependency injection, transactions and `lockForUpdate`, `findOrFail`, API resources), not yet answered.
- **Backend plan approved, 7 steps, pause after each** (build the next only when the owner says so; learning notes after each; quick checks only, no test files). **Step 1 done:** models, enums, `User::experiences()`; checked on a throwaway SQLite database; not committed. Learning questions given (mass assignment, enum casts, `hasMany` keys, model or database cascade), not yet answered.
- **Experiences database built** (owner approved the structure and plan): `experiences` (15 columns, `details` jsonb) and `experience_images` (10 columns), migrated on `lancersky06`; no model or API; no tests; not committed. Next: the address question, then models. Learning questions given (`json` or `jsonb`, `array` cast, cascade and files, querying `details`, composite and unique indexes), not yet answered.
- **The owner checked all the experience screens. Next we will start the backend for all the Experience pages**, beginning with the storage and address decisions. Follow the Learning Rules in `CLAUDE.md`. Docs updated; `PHASES.md` untouched.
- **Current state:** all experience screens are built (frontend only). Before the backend the owner settled required fields (built), About 2,000 (built), Archived end date (built), limit 15, owner-only pictures; tag cap later. **Next: decide storage, then the address.** The required-fields work was **committed and pushed** at the owner's request. Docs updated and stale text corrected; `PHASES.md` untouched. Learning questions given (Form Request `rules()` for the required fields, `required` / `nullable` / `sometimes`, `prepareForValidation`, JSON columns in PostgreSQL, `hasMany`, one table or one per type), not yet answered.
- **End of day:** reviewed that list, detail and form match (they do) and went through six gaps with the owner one by one; all handled (details in `TASKS.md`). Docs updated, then **committed and pushed** at the owner's request; `PHASES.md` untouched. Open: what an Archived project shows; About length; browser check; experiences backend next. Learning questions given (`after_or_equal` with `nullable`, `prohibited_if` and `required_if`, `Rule::enum`, setting a date when a status changes with `isDirty`, `hasMany` and ordering the 3 on Profile), not yet answered.
- **Latest of the day:** "02 Description" added to every form (200 characters), then the **six detail views** built end to end (approved plan), with filled Edit forms for six new sample entries; the old samples were removed. Compiles and builds; no tests; not seen in a browser by Claude; **committed and pushed** at the owner's request. Docs updated; `PHASES.md` untouched. Next: owner review, then the experiences backend. Learning questions given (route model binding with `getRouteKeyName`, why a Policy, Carbon month count, newline counting and `prepareForValidation`), not yet answered.
- **Newest:** the three **Freelance** forms are built, so all four types have an Add form. Owner then changed fields: Service type dropdown with every combination; Engagement and Status removed from Freelance; every form has Start date and End date, no Ongoing checkbox. The owner said they mismatched screens at one point and that they have a plan these steps follow (not told yet). **Committed and pushed** at the owner's request. Docs updated; `PHASES.md` untouched. Open: "Client link" field; per-type detail pages; experience storage. Learning questions given (sub-type rules, gallery images in their own table, `max:2048`, `exclude_unless`), not yet answered.
- **Latest:** the **Projects** form is built (approved plan); the owner said it needs no changes. Job, Internship and Projects work; **Freelance is the remaining form**, then the per-type detail pages. Compiles; no tests; **committed and pushed** at the owner's request. Docs updated; `PHASES.md` untouched. Learning questions given (backed enum for status, enum casts and `Rule::enum`, JSON or a `technologies` table, a check refusing "In progress" with an end date), not yet answered.
- **Later the same day (current):** the type selector works and the **Internship** form is built (approved plan); Freelance and Projects forms are not. Owner's changes: Mentor replaced by "Department / team", project tags renamed and unlimited, a repo or live-site URL per project. Compiles; no tests; not seen in a browser by Claude; **committed and pushed** at the owner's request. Docs updated; `PHASES.md` untouched. Learning questions given (backed enums, `required_if` and `exclude_unless`, certificate upload rules, tag cap, `url:http,https`), not yet answered.
- **Current state:** experiences now have four types (Job, Freelance, Internship, Projects). The add/edit page is rebuilt as the **Job form only**; the selector is shown but does nothing. Frontend only; the code and these docs were **committed and pushed** at the owner's request. Docs brought up to date at the owner's request; `PHASES.md` untouched.
- Steps: "Projects" removed from the navigation; Entry record became an attachment checklist; Stitch designs generated for detail and Add screens; Job form built (approved plan); then, at the owner's requests, bottom bar like Edit profile (Revert removed, both bars shorter), heading card shorter, header 64px to 52px, Status and Team size removed, role name added beside each responsibility, section 03 order swapped, section 04 reworded, notes under every heading.
- Working notes: components were checked to compile, no tests, pages not seen in a browser by Claude. The dev servers were stopped more than once by Claude Code for low memory. There is no Prettier config in the project, so `npx prettier` alone applies the wrong style; the existing style is 2 spaces, single quotes, no semicolons.
- Open: selector and the other five forms; per-type detail pages; proof link and certificate on the Job form; About length (1,200 or no limit); video editing's layout; experience storage.
- Learning questions given (PHP and Laravel), not yet answered: validating arrays (`responsibilities.*`, `required_with`, `distinct`), removing blank rows with `array_filter` or Collections, JSON column or related table (`whereJsonContains`, `whereHas`), accessors for "current role", `hasMany` for several positions, why "Big value" must not be `decimal`.

## 2026-12-03

- **Current state:** the Experience detail page is built (frontend only, view only) with its list links; the code and these docs were **committed and pushed** at the owner's request (older "not committed" notes about them are from before that). It compiles (checked with a temporary build); no tests; not seen in a browser by Claude. Docs brought up to date at the owner's request; `PHASES.md` untouched. The entries below are the steps, newest first, and later ones replace earlier ones. Open: owner review and refinements; screenshot and explanation fields in the form; "Delete entry" and "Add in edit" on a view-only page.
- Added the long "About this experience" section to the detail page (first pass, owner will refine). Open: the form has no field for it, and the planned `experiences` table has no column for it.
- Owner: the Experience Detail page is view only. Its Screenshot card shows "No image available"; screenshot upload is open for the Add/Edit form.
- Experience detail changed at the owner's requests: list titles look clickable; the page is now a top card with the proof link, the record panel, a Screenshot card (preview only) and Certificate. With the backend: store one screenshot per experience privately. Not checked in the browser, not committed.
- Experience detail page built from a Stitch design (plan approved), frontend only: `experience/:slug` for the six sample entries. Compiles, no tests, not checked in the browser, not committed. Learning questions given (route model binding by slug, `Str::slug`, duplicate titles, renames; challenge: owner-scoped slug route), not yet answered.
- **Where things stand:** the Experience screens (list with a three-dot menu, add, one sample edit page) are built, frontend only, and committed and pushed (`9f861f3`); the "not committed" notes below about them are from before that. Docs brought up to date at the owner's request (committed as `5e1218b`); `PHASES.md` untouched. Open: browser check of the three screens and the menu's size on small windows; the experience fields; slug or id in the edit address; learning questions unanswered.
- Edit experience page built at the fixed sample address `/experience/e-commerce-ledger-payment-gateway/edit` (plan approved; the owner wants the URL and page dynamic when the backend is built). Frontend only; compiles, no tests, not checked in the browser, not committed. Learning questions given (route model binding by slug, unique slug per user, `Str::slug`; challenge: slug or id), not yet answered.
- Add experience page `/experience/new` built (plan approved), frontend only: live preview works, Save does nothing, certificate JPG or PNG only. Compiles, no tests, not checked in the browser, not committed. Learning questions given (Form Request, image upload rules, private files; challenge: the `rules()` array), not yet answered.
- Experience list page `/experience` built from the source project (plan approved; the owner chose sample data and the list page only). Frontend only; compiles, no tests, not checked in the browser, not committed. This project's dev servers were stopped for the work. Learning questions given (`hasMany`, locking for the 15 limit, owner-scoped lookup vs Policy; challenge: write the `experiences` migration on paper), not yet answered.
- Bio limit raised to 100,000 characters. Fixed the owner-reported scroll bug (new pages open at the top; back, Cancel and Save restore the position).
- Everything committed and pushed (`5397378`), including Edit profile saving with photo upload, which the 2026-12-02 entries below still mark "not committed". PHP tests not run since the bio change.
- Open: the owner's profile row holds old sample facts they say they did not type (cause not found, data not changed); Portfolio link required or optional; browser check of the profile flow; next feature not chosen (Experiences is the natural one).
- Docs brought up to date with this state; `PHASES.md` untouched.

## 2026-12-02

### Edit profile connected to the database (not committed)

- The owner asked to connect Edit profile to the `profiles` table end to end. Answers: full photo upload; section 04 kept but empty; header, menu and Home use the real profile; no new tests. Built `POST /api/profile` (multipart, `UpdateProfileRequest`), `GET /api/profile/photo`, `AvatarService`, `photo_url` in the resource, `stores/profile.js` `save()`, the connected `ProfileEditView.vue`, and the store-based avatar, menu and Home; `sampleProfile` and `sampleExperiences` removed. Checked with one-off scripts (not tests) on in-memory SQLite and a fake disk, plus the full PHP (83) and JS (22) suites. The dev database still has 0 profiles, so the owner's first Save creates the row. Open: browser check; Experience feature; Portfolio required or optional.

### Profile page connected to the database (not committed)

- The owner asked to connect the Profile page to `users` and `profiles` end to end, remove sample and mock data from it, and **not touch Edit profile**. Answers: Stats tiles and Experience kept but honest (`00` / empty state); the row-making Artisan command `profile:set` was chosen and then dropped (the owner will add details from Edit profile later); header, menu and Home stay on the sample name; tests were asked for afterwards.
- Built: `Profile` model with `rules()`, `User::profile()`, `ProfileResource`, `ProfileController@show`, `GET /api/profile` (204 when there is no row), `ProfileFactory`; `stores/profile.js`; `ProfileView.vue` with four states; `UserAvatar` optional props. Tests (asked for by the owner, on the in-memory SQLite test database): `tests/Feature/ProfileTest.php` (9) and `tests/js/profile.test.js` (4); the whole PHP suite (83) and the JS tests pass. A test caught a real bug (the missing-profile answer was wrapped in `data`, a real one is not), now fixed. The dev database has 1 user and 0 profiles, so the page shows "No profile yet" until Edit profile can save.
- Next (not started): save from Edit profile, photo upload, header/menu/Home on the real profile, experiences, real stats.

### `profiles` table (backend, table only; not committed)

- Edit profile and Profile adjustments were committed as `29f2ccf`. The owner then chose to create the `profiles` table: **one profile per user** (unique `user_id`, cascade on delete) and **skills in two JSON columns** (`skills`, `primary_skills`; a `skills` table is a later question). Plan approved; migration `2026_12_02_000001_create_profiles_table.php` written and run on `lancersky06`; 18 columns confirmed with `php artisan db:table profiles`. No model, relation, route, API or tests. `ARCHITECTURE.md` (Data Model), `DECISIONS.md` and `TASKS.md` updated; `PHASES.md` untouched.
- The database now has 9 tables plus Laravel's `migrations` table (10 in all); only `users`, `otp_codes` and `profiles` hold LancerSky's own data.
- Next (not started): `Profile` model, `hasOne`/`belongsTo`, profile API with the limits, avatar upload.

### Edit profile page (after the Profile page was committed as `a0d0fb6`; frontend only, not tested, not committed)

- The owner asked to copy `/profile/edit` the same way. Plan approved; the owner chose **"Save does nothing"** (over a not-saved message or keeping edits in memory). Built `views/ProfileEditView.vue`, `TagInput.vue`, `FileDrop.vue`, `utils/files.js`, route `profile-edit`; Profile's Edit profile, photo pencil and Update link to it. Left out on purpose: the source's leave-page guard and confirm dialog, and its validators. Docs updated; `PHASES.md` untouched.
- Then, at the owner's request, the "Live preview" card was removed and the right column (photo, then Location hub; the owner picked this layout) made sticky. Unused imports and state removed.
- The "Location hub" block was removed as well at the owner's request; the right column is only the photo card.
- The Profile photo card was merged into the identity card (photo left, fields right); the page is now three full-width cards with no side column.
- Section 04 "Experience on Profile" added: a checkbox list (max 3) choosing which created experiences Profile shows; creating, editing and deleting belong to a separate Experience page (not built). Sample pool grown to 6; nothing saved; Profile unchanged.
- After the owner compared both screens with the source (no design or layout issues), Edit profile was adjusted: the "No unsaved changes" text removed (the bar shows "Unsaved changes" only after a change); Headline and Second link removed; Portfolio link moved under Availability in section 01; section 03 became "Bio" and then swapped with Skills (02 Bio, 03 Skills); Primary skills (up to 3 of the added skills, the first three skills default to primary, Profile reads `primarySkills`) added to Skills; "My leads" removed from the avatar menu.
- **The owner marked both Profile screens ready.** Committed up to `0f41d47`; the adjustments above are not committed. Backend later: save the profile, the primary skills, the 3 chosen experiences, the photo.

### Profile page (after Browse was made honest; frontend only, not tested, not committed)

- The owner asked to copy `/profile` of `C:\LancerSky_Frontend` into `resources/js/views`, visually the same, frontend only. Plan mode: the owner chose **labelled sample data** (not an honest empty page). Built `views/ProfileView.vue`, `PageStrip.vue`, `SectionHead.vue`, `useClipboard.js`, `utils/profile.js`; extended `sampleProfile` and added `sampleExperiences`; `AVAILABILITY`, `displayUrl`; route `profile`; the account menu and drawer Profile item link to it. Email and Joined are real; everything unbuilt is inert; wording that claimed browser saving was replaced by "Sample". Docs updated (`ARCHITECTURE.md`, `TASKS.md`, `PROJECT.md`, this file); `PHASES.md` untouched.
- Open: the owner has not yet compared it with the source in the browser; the old `home.test.js` link list was not changed (the account menu is not open in that check).

### Browse made honest (after the map decision; not tested, not committed)

- At the owner's request all sample data was removed from Browse: `BrowseView.vue` uses empty `directory` and `savedLeads` lists and shows "No businesses yet / There is no data to show" in the list column, the Dense list table and `MapPlaceholder.vue`; "No results match" with Reset appears only when data exists and filters hide it. Home still uses `sampleDirectory`. Docs updated: `ARCHITECTURE.md`, `TASKS.md`, `PROJECT.md`, this file.

### Map provider decision (after Browse; docs only, no code changed, not committed)

- The owner wanted a free map provider with meaningful information for the Browse backend. Claude compared Google Maps, OpenStreetMap, Ola Maps and Mappls. A read-only check of OpenStreetMap around DNH found thin data (25 food places, 19 lodgings, 25 shops in a box of about 44 x 42 km). Google's India pricing gives 70,000 free map loads a month but needs a billing account and card. The owner explained one column of Google's price table that they did not understand (SKU, free cap, price per 1,000 above it).
- **Owner's decision:** Google Maps is the provider; the owner has **no card yet**, so until there is one all map work is done in the Google Maps app, not in LancerSky, and the **Browse page stays static** (sample data, map placeholder, no backend). Every other feature (saving leads, managing clients, and so on) goes ahead with small differences so it needs no in-app map. The differences themselves are proposed, not confirmed (`DECISIONS.md`).
- Docs updated: `PROJECT.md` (new section and open item), `DECISIONS.md` (new decision, status of the Google map decision), `TASKS.md` (blocked item, log), `ARCHITECTURE.md` (Browse note), this file. `PHASES.md` untouched.
- Learning tasks given: read Google's Places API policies, compare Naroli in OpenStreetMap and Google Maps, and answer why a place ID may be stored but Google's business name and phone may not. Not yet answered.

### Browse page (after the Home work below; committed and pushed as `79ef01f`)

Frontend only, none of it tested (rule in `CLAUDE.md`), no backend change. The owner asked to copy `/browse` from `C:\LancerSky_Frontend` and chose a **placeholder for the map, no map package** (so Leaflet is not installed).

- Plan approved. This project's dev servers (Vite 5174, PHP 8000) were stopped for the edits and started again at the owner's request; the source frontend's server on 5173 was left running. The first start of the PHP server failed silently and worked with the full PHP path.
- **Copied page:** `views/BrowseView.vue`, `components/browse/MapPlaceholder.vue`, `components/ui/SegmentedControl.vue`, `components/leads/StatusChip.vue`; `data/constants.js` (categories, towns, needs, `stageById`); `data/sample.js` (coordinates on the directory, Vanguard text); `router/index.js` (route `browse`, tab title); `components/shell/nav.js` (Browse is a link); `tests/js/home.test.js` (updated for the Browse link, not run). Add / Open / case-file buttons are inert because no lead pages exist.
- **Stitch:** the owner asked for a Stitch prompt for a two-column redesign, then disliked Stitch's result and asked for a plan instead. (A reference screenshot was not taken: it needs the browser tool, which needs the owner's say-so.)
- **Two-column layout (approved plan):** left, filters and a list that scrolls inside itself; right, a map that does not scroll. One card exactly one screen tall from 1024px, footer kept below, usual side margins, below 1024px the columns stack with the map first. `AppLayout.vue` now also gives pages `--page-zoom`, because viewport units inside the zoom are zoomed too (rule in `ARCHITECTURE.md`).
- **Follow-up changes at the owner's request, in order:** the "Coverage: 8 towns listed" chip removed and both column headers made 4rem tall so they line up; Sector and Town dropdowns moved to the right column (beside the legend); "Observed need" turned from chips into a dropdown on the same row as a narrower search; the count, territory and Sort bar removed, and with it the pager and the sorting code; the selected-business card made smaller; closing that card now also clears the row highlight in the list (one `selectedId` state instead of two); the footnote line under the map removed. The placeholder's own text ("Map comes later", "The map is not connected yet") stays until a real map exists (owner).
- Docs updated: `ARCHITECTURE.md`, `DECISIONS.md` (map placeholder and layout), `TASKS.md`, `PROJECT.md`, this file. `PHASES.md` untouched.
- Open: which map to connect later (Leaflet and OpenStreetMap, or Google); what Browse means for the product (the owner has not said); how the layout looks at about 1366 x 768 (the `--page-zoom` height maths has not been seen in a browser by Claude).

### Home page work (earlier the same day)

All frontend only with sample data (`resources/js/data/sample.js`), none of it tested. Committed and pushed as `d80446f`.

- Dev servers started again (Laravel 8000, Vite 5174).
- **Scaling:** Home's content now uses the same scale factor as the sign-in card (`loginScale()` in `useFitScale.js`, `useLoginScale.js`, a zoom wrapper in `AppLayout.vue`); header and footer are not scaled. The owner confirmed the sizes match, and this part was committed and pushed with the rule that all future pages follow it.
- **Pipeline:** its card is as tall as the follow-ups column; all seven column headings have the same height ("Not Interested" wrapped and made one taller).
- **Bottom section:** "Recently added leads" became **Current Clients** (three cards: name, category and area, service chip, "In progress" chip, requirement, **deadline in red**, progress bar and percentage; link "View Full History"). The Save button and "Observed need" box were removed, and the chip sits beside the name so there is no empty gap above it.
- **Checklist card** became **My running projects** (name, type and a status badge for client and own projects; four rows visible, the rest scroll inside the card). It was then declared finished by the owner: do not change it.
- **Year-plan card removed.** In its half of the row: **Today's tasks** (date, "n / m done", tick, add and remove, not saved; the add box was made smaller) and **Activity** (anonymous Likes, Comments and Shares counts, and lines like "3 new likes on <post or project>" with a time). The projects card keeps its width.
- **Scrolling boxes:** `.scroll-area` and `.scroll-area-x` give a thin, light scrollbar with no arrows. Blocking scroll chaining and a hill-shaped edge cue were tried; both were removed at the owner's request (chaining is on, the cue file was deleted).
- `home.test.js` was updated for the new content and not run.
- Docs updated: `ARCHITECTURE.md`, `DECISIONS.md` (scaling rule), `TASKS.md`, this file. `PHASES.md` was not touched.

## 2026-12-01

### Where things stand (current)

- **Restart:** LancerSky is being rebuilt from scratch in `C:\LancerSky`. The idea, goals and scope are unchanged (`PROJECT.md`).
- **Authentication: done** (marked by the owner on 2026-12-01).
- **Built:** Laravel 13.44.1 on PHP 8.5.12 with Vite 8, Vue 3 and Tailwind CSS 4; authentication end to end (backend and the five screens at `/login`); the app shell, the Home page at `/` and the Browse page at `/browse` (frontend only, sample data in `resources/js/data/sample.js`; Browse's map is a placeholder).
- **Database:** PostgreSQL `lancersky06`: 7 migrations run, one user (the owner). `lancersky06_test`: 4 leftover test users (a@ to d@example.com). The mail values in `.env` are filled. The old SQLite file is unused.
- **Git:** branch `main`, remote `shahbazkhan74659-crypto/LancerSky06`. Everything is committed and pushed, latest commit `79ef01f` (Browse, 2026-12-02), after `d80446f` (Home cards) and the scaling commits; each was made at the owner's request.
- **Tests:** at the last run, 74 PHP tests, 18 frontend tests, the style check and the build passed. The last header and scrollbar changes were not tested (new rule in `CLAUDE.md`). Earlier the same day: the build, 90 desktop layout states (centred, no scrolling, 1024 x 543 and up) and the 38-check sign-in journey in headless Chrome passed.
- **Seen in the database:** after the screens were built, a reset code was requested on `lancersky06` and used (06:08 UTC), and the account has a remember token.
- **Next (updated 2026-12-02):** the owner checks Home and Browse in the browser, then chooses the next feature (`TASKS.md`).

### Progress (chronological log)

- New Laravel project created (`composer create-project`), npm packages installed, assets built, 2 tests passed.
- Git repository initialised; commit `93af138` "Scaffold Laravel 13 project" pushed at the owner's request.
- Vue 3 and `@vitejs/plugin-vue` added with an `@` alias for `resources/js`. `App.vue` and `views/app.blade.php` added, `welcome.blade.php` removed, the page test updated. Build and 2 tests passed; the page rendered in headless Chrome (the counter was not clicked).
- Commit `83166f1` "Add Vue 3 and wire it up with Vite and Laravel" pushed at the owner's request.
- Docs ported from `C:\FreelanceApp\docs` into `Project Docs/` at the owner's request: `CLAUDE.md` unchanged; `PROJECT.md` and `ARCHITECTURE.md` updated for the restart (the design is marked as planned); `DECISIONS.md` keeps 34 of 35 decisions with new status lines (the removed development OTP bypass was left out); `TASKS.md` rewritten as open tasks. Old memory, notes and progress logs were not copied; the originals are unchanged.
- `MEMORY.md` started with today's log.
- Commit `ae41f57` "Ignore the local Project Docs folder" pushed at the owner's request.
- Authentication backend ported from the old project (approved plan): sign-in, password reset by code, `me`, logout, login lock, `user:password`. Profile left out (owner's choice). The dev servers were stopped first.
- The first HTTP run had 11 failures because `MAIL_FROM_ADDRESS` was blank, so no mail could be built; with a test sender all 31 checks passed.
- PostgreSQL connected: password added to `.env` (owner supplied it), `lancersky06` and `lancersky06_test` created and migrated; 31 HTTP checks passed on the test database.
- At the owner's request: the 2 test users in `lancersky06_test` deleted and the owner account created in `lancersky06`; its password check passed. Confirmed the stored password is a bcrypt hash.
- The owner was shown how to test the backend without a frontend (automated tests, or a PowerShell helper for cookies and CSRF; the helper was tried on a temporary database).
- `.gitignore` found without the `Project Docs/` line (not changed by Claude).
- Docs brought up to date at the owner's request.
- At the owner's request, everything was committed and pushed, including `Project Docs/` for the first time.
- The owner filled the mail values; a real reset email was sent, and with its code `verify`, `continue`, `me`, `logout` and refusal of a reused code passed on `lancersky06` (run by the owner). The password was not changed.
- Sign-in screens ported from `C:\LancerSky_Frontend` and connected (approved plan): five screens at `/login`, `/` as placeholder Home, "Remember me" (new `remember_token` column, migrated on both databases), only `/login` public, `/up` locked, demo content removed. The stale `public/hot` file was deleted.
- Browser run: 38 checks passed; the mail-failure check first failed because the test account was in its resend cooldown, then passed (2) with a fresh account. The two accounts made for this run were removed; a@ to d@example.com from an earlier interrupted run remain in `lancersky06_test`.
- Screenshots of the five screens compared with the source app (dark and light, 1440 and 390 px): they match apart from the removed demo boxes and the footer line.
- At the owner's request the sign-in screens and docs were committed and pushed, after 74 PHP tests, 11 frontend tests and the build passed.
- The owner asked for both dev servers; Laravel started on port 8000 and Vite on 5174 (5173 was in use by the source frontend). They run only while that Claude session lives.
- All docs reviewed against the code, Git and the databases and brought up to date at the owner's request.
- Sign-in card made to fit desktop windows without scrolling on all five screens (approved plan): compact spacing, `useFitScale.js`, theme switch top right. Mobile views left as they were, at the owner's request. The test account made for the run was removed.
- At the owner's request the card was measured in their Chrome (window 1366 x 543: gaps 62 px above, 14 px below) and centred (18 px above and below, 265 px each side).
- The card differed by 6 px in width between sign-in and the other screens (its height was 679 px against 674, so it was scaled differently). It now has a fixed 1120 x 680 size; measured 835 x 507 on all five screens in the owner's Chrome, and 90 layout checks passed.
- At the owner's request the faint "LS" watermark was removed from the sign-in blue panel, so all five screens match.
- The owner declared authentication done; all docs updated to say so and to match the current state.
- At the owner's request everything was committed and pushed, after 74 PHP tests, 14 frontend tests, the style check and the build passed.
- The app shell and Home page were ported from `C:\LancerSky_Frontend` (approved plan, frontend only). Headless Chrome compared both apps in dark and light at 1440, 1366 and 390 px: the measured layout was identical; drawer, account menu and log out worked, with no console errors. The check used a temporary SQLite database outside the project; one earlier rejected sign-in attempt for a non-existent test user reached the local server's `.env` database.
- At the owner's request: the sign-in screens no longer overflow or bounce on desktop; signed-in pages stop at the top and footer without bouncing; the seven nav links got one width; the header's right padding was removed; page scrollbars were hidden (inner scrolling areas keep theirs).
- The owner added a rule to `CLAUDE.md`: no tests after every edit; tests only for backend changes and only when asked.
- The owner's account password was changed at their request (not recorded here).
- Everything was committed and pushed at the owner's request.

### Learning

- Questions given with the screens (PHP and Laravel), not yet answered: what the remember cookie holds and why a reset changes `remember_token`; why API routes in `web.php` need CSRF. Challenge: why `Auth::attempt` must not receive `remember` among the credentials.
- Questions given (PHP and Laravel), not yet answered: why regenerate the session after `Auth::attempt`; why `hash_hmac` and `hash_equals` for the code; what `lockForUpdate()` prevents. Challenge: why `verify` is not wrapped in an outer transaction in the controller.

### Open

- `C:\LancerSky_Frontend` is the design for signed-in pages (decided 2026-12-01). The Profile feature notes still describe the older design.
- Designs are still in `C:\FreelanceApp` (`SDesign/`, `LancerSky_AppDesign/`); not copied.
- Laravel Boost, which the root `AGENTS.md` and `CLAUDE.md` ask for, is not installed.
- The root `CLAUDE.md` is Laravel's default and does not point to `Project Docs/CLAUDE.md`.
- The product questions in `PROJECT.md` are unanswered.
