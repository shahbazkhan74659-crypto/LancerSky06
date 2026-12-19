# Memory

Running log of progress, learning and what comes next. Newest day first. Facts only; detail lives in the other docs files.

## 2026-12-19

### Latest: notification panel rebuilt from the Stitch design; backend checked (read this first)

1. Read all the docs; started the dev servers (`composer run dev`). They were stopped by Claude Code for low memory later and started again on request; they are running.
2. Owner asked for a New state: highlighted new notifications and New / Marked Read buttons at the panel's bottom. Owner's choices: read by a tile click, a per-tile "Mark as Read" or "Mark all Read"; Marked Read = last 6 months, 10 at a time on scroll. First build (backend `tab`, `offset`, mark by `ids`, new `MarkNotificationsReadRequest`, store and panel rewritten, opening marks nothing) compiled and passed `pint`, but the owner **rejected the design**.
3. Claude wrote a **master prompt for Stitch** (every state, both themes, the app's tokens). The owner brought back `designs/stitch_lancersky_notification_panel_ui.zip`, a one-file state board; Claude extracted it to the scratchpad and read it in full.
4. **Rebuilt the panel from it (frontend plus one small backend field, owner's choice):** the shell `NotificationPanel.vue` plus `components/shell/notifications/` (`NotificationBell`, `NotificationTile`, `NotificationList`, `NotificationState`, `NotificationTabs`), `composables/useOnline.js`, `utils/notificationTime.js`, store `markFailed` and `leaving`, tokens `--new-fill` and `--danger-wash`, the `wifi_off` icon. Every state on the board was built except the Share and Client Message tiles. Backend: each entry has `at` and follow-ups have `overdue`.
5. **Backend checked at the owner's request:** permanent `tests/Feature/NotificationTest.php` (11 tests); full PHP suite 207 passed; `pint` passes. One real gap fixed: deleting a work, post or project left its comment notifications (`HasLikesAndComments` now removes them too). A suspected gap, `ids: []` marking everything, was a false alarm (Laravel's `filled()` counts an empty array as filled); a test locks it in. Old read rows are kept (owner's choice).
6. Docs updated: `TASKS.md`, `ARCHITECTURE.md` (the panel's parts, the API, the test file), `DECISIONS.md` (a new decision), `PROJECT.md` (the Notifications row and Current Status), this file. `PHASES.md` untouched.
7. **Nothing committed.** The panel is not yet seen in a browser by the owner; no JavaScript tests exist or were run for it; Prettier was not run (no config).
8. Learning given: `created_at` as a Carbon object and `toIso8601String()`; why the server decides `overdue`; `filled()` vs `has()`; model `deleted` events in a trait; `RefreshDatabase`. Questions not yet answered by the owner (see `TASKS.md`).
9. **Next:** the owner's browser check against the board; make the follow-up and expiry tiles open something; commit when the owner says.

## 2026-12-18

### Latest: every possible notification type connected (read this first)

1. Started the dev servers (`composer run dev` from PowerShell; `composer` is not on the Bash PATH). They are running, without the scheduler (it was registered afterwards).
2. Owner's choices: scheduled commands for time-based types; shares and client messages left out for now; the owner's own actions notify (temporary).
3. **Built (backend):** `CommentAdded`, `FollowUpDue`, `DailyTasksExpired`; commands `followups:remind` (every 15 min, once per lead and date) and `tasks:expire` (00:05 India); `Support/DailyTaskExpiry` shared with `DailyTaskController`; `NotificationController` maps all four types; `schedule:work` registered as a dev process. Checked in a rolled-back transaction; no test files.
4. **Bug fixed (frontend):** the badge only showed after clicking the bell. The panel now reloads after every successful write, on tab focus and every 30 seconds.
5. **Tiles:** like and comment tiles name the thing ("Post: Title"), carry `path`, and open its detail page; other tiles are not links.
6. **Nothing committed.** Not seen in a browser by the owner. The first scheduler run will notify every already-overdue follow-up once.
7. Learning questions given: why `followups:remind` runs every 15 minutes yet sends once; why `thing_type` is stored as `work` not `App\Models\Work`. Research: Laravel "Task Scheduling".
8. **Next:** the owner's browser check; restart the dev servers for the scheduler; make follow-up and expiry tiles clickable; commit when the owner says.

## 2026-12-16

### Latest: notification bell built, Like connected (read this first)

1. Owner chose a dropdown over a full page. Built the panel (samples first), then fixed the owner's two points: the page scrolled behind it, and it was too big.
2. **Like connected end to end** (plan approved; owner's choices: own likes notify for now, other sample tiles hidden). Laravel database notifications; `notifications` table migrated on `lancersky06`. Throwaway check passed, PostgreSQL searches checked, compiles. No test files; **not committed**; the owner has not checked it in a browser.
3. New rules from the owner: a message starting with the ox emoji is for Doily, the pet (see `CLAUDE.md`); keep the dev servers running during edits. They are running.
4. Learning questions given, not yet answered: how `notify()` knows `notifiable_type` and `notifiable_id`; what `ShouldQueue` would change; why `jsonb`; why the like ids are collected before deleting.
5. **Next:** the owner's check, then follow-up reminders and expired daily tasks.

### Earlier: the plan for notifications (done above)

1. The owner wants to design the Notification page next. Before designing, decide whether a full page is needed at all: Claude's view was a bell dropdown (latest items, unread badge, mark all as read) first, with a "See all" page only if the dropdown feels cramped, and notification preferences in Settings.
2. Two questions for the owner to research first: (a) do platforms like Upwork, Fiverr or LinkedIn use a dedicated notifications page, and how much would it be used; (b) how many notification types LancerSky has at launch (under about five makes a full page hard to justify).
3. Nothing built or decided yet. Dev servers (`composer run dev`) were started this session on request and stopped again at the owner's request; they are not running.

### Before that: loading skeletons across the app

0. **Owner's check (2026-12-16): the skeletons are fine in the browser. Servers stopped by the owner. Committed (`1921b04`); the owner added their own learning notes.**

0. **Round two (owner, same day): the skeleton covers the whole main area, header and footer excluded.** `PageSkeleton`, `HomePageSkeleton`, `ProfilePageSkeleton`, `useFirstLoad`; record pages and Edit profile too. Compiles; not seen in a browser; no tests run; not committed. Servers stopped for the work.

1. The owner asked for a loading skeleton on every page; plan approved (detail and edit pages open at once; shape-matched blocks with a soft pulse).
2. Built, frontend only: `SkeletonBlock`, `LoadingRegion`, `components/skeletons/*`, the `skeleton` style, `router/recordGate.js` (the old router waits removed), and skeletons on the six lists, Home, Profile and the record pages. No skeleton on sign-in, Browse, Edit profile or the "new" forms.
3. Compiles (throwaway build); not seen in a browser by Claude; no tests run; **not committed**. The dev servers I started were stopped for the work and are not running. Next: the owner's check with a throttled network.
4. **The owner's checks, same day:** (a) Clients and Library showed no skeleton: by design (first load only; Home already loads the leads); a tab reload on the page shows it; "every visit" was offered, not chosen. (b) The Library work page had a skeleton only in Comments: record pages with comments (work, post, project) now also wait for their likes and comments (`recordGate.js` `thread` option). (c) The Profile skeleton almost never showed (the profile loads at sign-in): the page now waits for the profile, experiences and projects. (d) An editor warning on `css/app.css` (Tailwind rules unknown to the editor's CSS checker) was silenced with a local, git-ignored `.vscode/settings.json`.
5. A temporary 4-second delay on every data request (not `/api/me`) was put in `lib/http.js` twice for the owner's checks and removed both times (the file matches git). The dev servers were stopped for each implementation and started on request; The servers are stopped now (owner). Everything is compiled with a throwaway build, not committed, no tests run (`home.test.js` and `profile.test.js` may meet the skeleton and were not run). No PHP changed, so no learning notes. Docs updated at the owner's request; `PHASES.md` untouched.

### Before that: lists come back as they were left


1. The owner asked that a list (starting with Clients) look exactly as it was left when they return from a record by Cancel, Save/Update or a backlink, on all pages.
2. Built (frontend only, plan approved): Vue's keep-alive on the list of the current section (Clients, Services, Experience, Library, Blog, Projects), a router memory of the list's address and scroll (`router/listMemory.js`), `composables/useKeptList.js` (reload and inner scroll), one line in each list view. Leaving the section starts the list fresh. No PHP, no learning notes (frontend only).
3. Compiles; not seen in a browser by Claude; no tests; committed and pushed. Next: the owner's check (see `TASKS.md`).
4. Home's Current Clients section hidden at the owner's request (no backend): moved unchanged into `components/home/CurrentClientsSection.vue` and no longer rendered; nothing deleted; `home.test.js` updated, not run. Compiles; not seen in a browser by Claude; committed and pushed.
5. Docs updated at the owner's request for both of today's changes (the lists kept alive and the hidden Current Clients section). New files: `router/listMemory.js`, `composables/useKeptList.js`, `components/home/CurrentClientsSection.vue`. Changed: `layouts/AppLayout.vue`, `router/index.js`, the six list views, `views/HomeView.vue`, `tests/js/home.test.js` (not run). Neither change touched the server, so there are no learning notes. Both are compiled with a throwaway build and not yet checked by the owner in a browser; committed and pushed.

## 2026-12-15

### Latest: Projects list page built, frontend only (read this first)

1. Stitch prompts written for the list, detail and add/edit screens; all three designs are in `designs/`.
2. Owner's choices: statuses In progress, Live / Shipped, Archived; types Website, App, SEO, Design; one featured project, the rest as rows; detail page on its own.
3. `/projects` built (list only) with 10 sample projects in memory (owner chose samples). Compiles; no tests; not seen in a browser by Claude; committed and pushed.
4. The owner asked for the website picture to be clickable like the project name; done on the featured card and rows. Both wait for the detail page.
5. List page committed and pushed (`f4f4c9b`). Then the detail page was built, frontend only, on the same samples; "On this page" became a shared component. Compiles; not seen in a browser by Claude; committed and pushed. The owner checked the detail page in the browser. Next: the add and edit page.
6. Detail page committed and pushed (`6829e31`). Then the add and edit page was built: the Projects frontend is complete. The Markdown editor became a component shared with the Blog. Compiles; not seen in a browser by Claude; committed and pushed. Next: the owner's check, then the database and backend.
7. From the owner's screenshot: the Markdown box on the add and edit page now fills the empty space below it. Committed and pushed.
8. The list's top counts made to look like the Library's (colours removed). Committed and pushed.
9. `projects` migration written (owner approved 16 columns), run on `lancersky06` and checked; committed and pushed. Next: the `Project` model. Learning questions on the unique index, `text` and cascade delete given, not yet answered.
10. Docs updated at the owner's request. Learning questions given for the model, not yet answered: which fields should be fillable and why not `user_id`, `cover_path` and `is_featured`; what casts `tags`, `started_on`, `ended_on` and `is_featured` need; which one line lets a project use likes and comments, and what `AppServiceProvider` needs.

**Next:** the owner's check, then the detail and add/edit pages, then the backend. Learning questions on relationships, the featured index, pagination, enums, validation and files given, not yet answered.
11. `Project` model written (model only). Still needed: `User::projects()` and the `project` morph map entry. Committed and pushed.
12. `User::projects()`, project validation and `ProjectController` written; throwaway in-memory check 31 passed. No routes yet. Committed and pushed (the `Project` model is committed and pushed either). Next: resource and routes.

Files this step: `app/Http/Requests/StoreProjectRequest.php`, `UpdateProjectRequest.php`, `UpdateProjectStatusRequest.php`, `app/Http/Controllers/ProjectController.php`, and `projects()` in `app/Models/User.php`; `PostCoverService` reused (comment only). The check ran on in-memory SQLite and a temporary folder, never `lancersky06`. The user's row is locked while saving or featuring. Learning questions given, not yet answered: `hasMany` and its order for `projects()`; a like saved as `App\Models\Project` and a renamed class; why `feature()` validates only after finding the project.
13. `ProjectResource`, the `api/projects` routes (8, plus 6 for likes and comments), the morph map entry and project support in the shared likes and comments code written. Checked with `route:list` and a throwaway check through the real routes (33 passed, in memory, never `lancersky06`); PHP suite not run. Committed and pushed (the model and the controller step are not either). Next: connect the screens.
Learning questions given, not yet answered: `withCount` and `withExists` against asking per project; why `ProjectResource` answers 201 on create by itself; what `where('project', '[0-9]{1,18}')` protects.
14. **Projects connected end to end** (plan approved; owner chose to seed the samples): `stores/projects.js` over the API, comments through the shared store, list, detail and form on the server, `ProjectSeeder` tried on a throwaway database then run on `lancersky06` (10 projects, ids 1 to 10, no likes or comments), `data/projectSamples.js` deleted. Read-only check of the real API fine. Compiles; not seen in a browser by Claude; no tests; committed and pushed. The owner then added a project "Test" (id 11) through the form, saw that "Newest first" sorted by start date, and chose date added instead (three options offered); fixed in `ProjectsView.vue` only (the server's order still goes by start date). Learning questions given, not yet answered: why a seeder is run by name; why it goes through `StoreProjectRequest`; what the record file protects.
15. The owner checked all three Projects pages in the browser: fine. Committed and pushed earlier (`fe6b4cc`). Still open: the Blog checks (writing a post, "On this page"), the seeder learning questions, Home's running projects card, the experience limit of 10 and the notifications page.
16. **Home's running projects card redesigned** (owner: more organized, enough information, only running projects; frontend pass only, **not connected**): new `RunningProjectsCard.vue`, sample projects in the real shape (5 running, 3 not), `runningFor` in `utils/dates.js`, `home.test.js` count 5 (not run). Compiles; not seen in a browser by Claude; committed and pushed. Next: the owner's check, then connecting it to the projects store.
Files: new `components/home/RunningProjectsCard.vue`; changed `views/HomeView.vue`, `composables/useHomeData.js`, `data/sample.js`, `utils/dates.js` and `tests/js/home.test.js` (count 5, not run). The unused `PROJECT_STATUSES` stays in `data/constants.js` until the owner agrees to remove it. The servers were stopped for the work and started again. No PHP changed, so no learning questions this time.
17. **Home's running projects card connected** (plan approved; owner chose to connect the card and the Profile's project tiles): `useHomeData` reads the projects store and keeps the running ones; the card has loading and error states and opens projects; the Profile's Running and Completed tiles count the real projects (the owner's data should give 4 and 5); `sampleProjects`, its helper and the old `PROJECT_STATUSES` removed; `home.test.js` and `profile.test.js` updated, not run. Compiles; not seen in a browser by Claude; committed and pushed. No PHP changed. Next: the owner's check; the experience limit of 10 and the notifications page remain.
Files: `composables/useHomeData.js`, `views/HomeView.vue`, `components/home/RunningProjectsCard.vue`, `views/ProfileView.vue`, `data/sample.js`, `data/constants.js`, `tests/js/home.test.js`, `tests/js/profile.test.js`. A read-only look at the real data gave 4 in progress, 5 live and 2 archived projects. The servers were stopped for the work and started again. Learning questions: none this time (no PHP).
18. **Experience limit lowered from 15 to 10** on the server (`Experience::MAX_PER_USER`) and the screens (`experiencesMax`), plan approved. A throwaway in-memory check showed 10 created, the 11th refused with 409 and a delete making room. The owner's account has 6 experiences. `experience.test.js` updated (9 and 10), not run. Committed and pushed. Learning questions given, not yet answered: why `create()` locks the user's row before counting; why the limit is a constant on the model.

## 2026-12-13

### Latest: Activity card removed, notifications planned (read this first, then the sections below)

1. The owner asked about Home's Activity card (all sample data) and whether a notification icon and page would be better.
2. Owner removed the card from Home for now. Projects and daily tasks are 2/3 and 1/3. Nothing deleted.
3. Planned, not built: the header bell, a Notifications page and Laravel's built-in `notifications` table; suggested together with public pages.

Committed and pushed; no tests; not seen in a browser by Claude. Learning questions on database notifications given, not yet answered.

### Before that: likes and comments connected

1. The owner asked to connect the finished backend to both detail pages (plan approved).
2. Owner's choices: **always post as myself** (name shown locked), and **remove the 54 sample comments**. Delete beside Reply was added by the plan.
3. `stores/comments.js` now uses the API; like, unlike, comment, reply and delete are saved.
4. Docs brought up to date. `PHASES.md` untouched.

Compiles; no PHP changes; no tests; not seen in a browser by Claude; **committed and pushed**.

Learning question still open: `Rule::requiredIf` to require a name from visitors only.

### Before that: comment screens

1. **Blog reading page**, shaped over several of the owner's corrections: Markdown buttons to the top right; Like, Comment, Share in a row in the sidebar; a plain "Comments (n)" list below (not a card, no box); initials avatars; blue text "Reply".
2. **Library detail page:** More work (2/3) and comments (1/3) swapped; the same list component, scrolling on its own.
3. **Samples:** 54 comments on the newest post and the first featured work only.
4. **Comment dialog** (the owner asked which; Claude recommended a dialog): name required and prefilled, text up to 500; replies too. In memory only.
5. **Avatars:** the owner's always blue initials (no photo), others grey.
6. Docs brought up to date. `PHASES.md` untouched.

Frontend only; compiles; not seen in a browser by Claude; no tests run; **committed and pushed**. Like does nothing.

**Next:** connect both pages to the likes and comments API. Learning question given, not yet answered: `Rule::requiredIf` to require a name from visitors only.

### Before that: likes and comments backend

1. The owner asked whether likes and comments had columns (they had none), wanted them on **works and blog posts**, and **no accounts ever** for visitors; everything stays locked until the app is fully built, then partly public.
2. **Tables** `likes` (6) and `comments` (11), polymorphic, migrated on `lancersky06`.
3. **Models** `Like`, `Comment`, trait `HasLikesAndComments` on `Work` and `Post`, morph map (`work`, `post`).
4. **Controllers and validation** (owner only, one pair for both kinds), then **`CommentResource` and twelve routes**.
5. Docs brought up to date. `PHASES.md` untouched.

Checked with `php -l`, `pint`, `model:show`, `route:list` and throwaway in-memory scripts (13 model cases; 56 through the real routes). No test files; suites not run. **Committed and pushed.** The screens do not call any of it yet.

Also that day: Home's lead totals became Opportunities, Won, Lost (committed and pushed, `9f80b59`).

Learning questions given, not yet answered: what `morphs()` creates; why two unique indexes work side by side; what the type column holds without a morph map; why a query delete would not remove likes; why `user_id` is set in code; what `Rule::exists` protects; what the routes' `foreach` saves; why `mine` instead of `user_id`.

### Before that: daily tasks built end to end

1. **Model** `DailyTask` (model only, as asked), then **validation and controller** (`User::dailyTasks()`, midnight India expiry), then **resource and four routes**, each from an approved plan.
2. **Home's card connected** with the closable expiry message; it follows the server clock's date; the five sample tasks deleted (approved).
3. The owner checked the card: **"it's fine"**. The message has not been seen on a new day yet.
4. Docs brought up to date. `PHASES.md` untouched.

Checked with `php -l`, `pint`, `route:list`, a throwaway in-memory script through the real routes (25 cases) and throwaway builds. No test files; suites not run (`home.test.js` fakes every read with leads; the task store tolerates that). **Committed and pushed.**

Learning questions given, not yet answered: how `DailyTask` finds `daily_tasks`; what `create()` does with a non-fillable `task_date`; why `lockForUpdate()` in the list; what a stranger would learn if validation came first; why `GET` deletes rows and the alternative; what the resource changes about `is_done`.

### Before that: Home cards and daily tasks

1. **Welcome card connected** (town, state and work type from the profile; follow-up sentence from the leads). Committed and pushed (`6701c28`).
2. **Quick actions:** a 2 x 2 grid of blue buttons: Add lead, Add experience, Add work (in place of "Add service": the owner expects 5 to 7 fixed services), New post. "Browse leads" removed.
3. **Daily note card read** at the owner's request: sample tasks, nothing saved.
4. **Daily tasks:** the owner wants each day's tasks to expire at midnight and be deleted with a message. `daily_tasks` table (7 columns) migrated; nothing else built.
5. Docs brought up to date. `PHASES.md` untouched.

Compiles; no test files; suites not run. All **committed and pushed**.

**Next:** `DailyTask` model and `User::dailyTasks()`, then validation, controller, routes, the message and the card.

Learning questions given, not yet answered: what date `now()` and `now('Asia/Kolkata')` give at 1 a.m. in India; deleting older tasks with `where('task_date', '<', ...)`.

### Before that: header order and server clock

1. **Experience and Browse swapped** between the header and the account menu.
2. **Header order:** Home, Clients, Services, Experience, Projects (static, back after 2026-12-04), Library, Blog.
3. **"Saved"** added to the account menu (static).
4. **Server clock** on Home's calendar card: `GET api/clock` (`ClockController`), `useServerClock.js`, live time in India time. The owner first asked how the card got its date.
5. Docs brought up to date. `PHASES.md` untouched.

Compiles; no test files; suites not run (`home.test.js` link list edited); **committed and pushed**. Dev servers are running.

Learning questions given, not yet answered: what `now()` gives at 2 a.m. in India and how `now('Asia/Kolkata')` changes it; why the clock sends a timestamp and the time zone separately.

### Before that: Library connected, servers and seeding

1. **Screens connected to the backend** (plan approved): starts empty, sample files deleted, Like and Comment shown only.
2. **PHP limits** raised to 100M / 110M (`php.ini.bak` kept). Claude's attempt to stop the owner's server was blocked by the permission check; the owner stopped it.
3. **Servers:** later all were stopped at the owner's request and started fresh (8000 and 5173). `public/hot` stays behind when Vite is killed, so the app is blank until Vite runs.
4. **Featured row:** the owner reported a single featured work spanning the full width; a change (2/3 with the newest beside it) was made, **reverted**, and the owner then said the original was correct (mark more works as featured).
5. **20 sample works seeded** (`WorkSeeder`): 10 drawn logos, 10 picsum photos, 3 featured, no videos (no `ffmpeg`). Not from Pinterest (others' work, and against its terms). Remove only when asked.
6. Docs brought up to date. `PHASES.md` untouched.

Compiles; no test files; suites not run; **committed and pushed**.

### Before that: Library backend

1. **`works` table** (13 columns, owner approved), migrated on `lancersky06` at the owner's "run it".
2. **`Work` model** and `User::works()`.
3. **Validation, `WorkFileService`, `WorkController`** (plan approved). Owner chose to keep files exactly as uploaded, so PNG logos stay transparent.
4. **`WorkResource` and seven `api/works` routes** (plan approved).
5. Docs brought up to date. `PHASES.md` untouched.

Checked with `php -l`, `pint`, `route:list` and a throwaway in-memory script (47 cases passed; its first run had 4 failures from the script's own routes being caught by the page catch-all). No test files; existing suites not run; **committed and pushed**.

**Next:** connect the screens. `C:\php\php.ini` allows 2M per file and 8M per request, so ask before raising them. Likes and comments wait for the owner's decision on who may use them.

Learning questions given, not yet answered: why a position and not `is_featured`; which unique index protects it; what happens to a file when its row is deleted; why `file_path` is not fillable; `$user->works` against `$user->works()`; why `UpdateWorkRequest` looks the work up first; why the old file is deleted after the save; what `lockForUpdate()` prevents when featuring; why the routes sit above the catch-all; what the digits `where` protects; why return a resource.

**Also after the detail page:** a Library card now opens on a click anywhere (both "View" buttons removed; the covered three-dot button fixed and given a bordered square). Committed and pushed (`23243d3`).

### Before that: Library detail page and Share

1. **Detail page** (`/library/<id>`): Stitch prompt, then built from the design: the work large with its details, Like, Comment, Share; comments with likes and replies (2/3) and more work (1/3). Likes and comments are invented samples.
2. **Comments:** a "Compose" button with no sample comments was built at the owner's words, then **reverted** at the owner's "no revert it". The comments are as first built.
3. **Share pop-up:** Copy link, Instagram, WhatsApp (in place of Threads), X, Facebook, More. Installing `simple-icons` was blocked by the permission check, so the logos are drawn by hand; the owner can run the install if they want official ones.
4. Docs brought up to date. `PHASES.md` untouched.

Frontend only; compiles; not seen in a browser by Claude; no tests run; **committed and pushed**. Open before a backend: who may like and comment, since every page is behind login.

Learning questions given, not yet answered: a `comments` table with a `parent_id` for replies; stopping one user liking twice (`work_likes` with a unique index against a number column).

### Before that: header and Library screens

1. **Global header redesigned** (underline style chosen by the owner; no boxed dividers). Committed and pushed (`70c0797`).
2. **Library list** (`/library`): Stitch prompt, then built from the design with 14 invented works; the owner picks up to 3 featured.
3. **Library add and edit** (`/library/new`, `/library/<id>/edit`): one page, five fields only (category, type, title, tagline, file; image 10 MB, MP4 100 MB). The first Stitch design (one narrow centred card) broke the app's form layout and was redone. The list was trimmed to match (no Image type, tagline instead of client, no tags).
4. **Form cards made equal height** from the owner's screenshot.
5. Docs brought up to date. `PHASES.md` untouched.

Library work is frontend only, **committed and pushed**; compiles; not seen in a browser by Claude; no tests run. The owner chose to keep the dev servers running.

Learning questions given, not yet answered: `upload_max_filesize` against `post_max_size`; which `php.ini` settings a 100 MB video needs; a Form Request with different size limits by type (`max` counts kilobytes); store video files or links; where a featured order would live and the limit of 3.

### The whole day, in order

1. Docs read; both dev servers started.
2. **Blog backend built one layer at a time**, each from an approved step: `posts` table, 14 columns (`59bd2f4`); `Post` model and `User::posts()` (`a9d8fc8`); validation and `PostController` (`6bfdce5`); `PostResource` and routes (`73da389`). All committed and pushed, docs included.
3. **Connected end to end** (plan approved): cover upload, the three screens on the API, loading and error states; the Blog's sample posts and seven cover pictures removed (owner: Blog only; Home's samples stay). The Blog starts empty. **Committed and pushed (`84499d5`); no test files; suites not run.** The owner then checked the pages in the browser: fine.
4. Docs brought up to date with all of the above. `PHASES.md` untouched.

5. **Blog seeded** (owner's request): `PostSeeder` put the nine old sample posts, seven with covers, into `lancersky06` (ids 1 to 9; remove only when asked). Committed and pushed. Learning questions given, not yet answered: seeder or factory; why never run plain `db:seed` on the real database.

6. **Blog backend tested** (owner's request): `tests/Feature/PostTest.php`, a PostgreSQL run and a real HTTP run. Two bugs found and fixed (leftover cover files on simultaneous saves; NUL characters cutting text); full PHP suite 192 passed; committed and pushed. The owner then asked for the NUL fix everywhere. `lancersky06_posttest` was dropped. Learning questions given, not yet answered: where `lockForUpdate()` goes; why SQLite tests say nothing about simultaneous requests; remove NUL characters in one line.

7. **NUL characters removed app-wide** by the global `RemoveNulCharacters` middleware (passwords untouched; a NUL in a new one is refused); 4 new tests; PHP suite 196 passed; committed and pushed. Learning questions given, not yet answered: `prepend` or `append`; why not clean a login password; a middleware turning CR LF into LF.

**Next (at that point):** not chosen. See the Library section above.

**Working notes:** stopping the `npm run dev` task left its Vite child on port 5173 (stopped by its process id). A multipart form sends line breaks as CR LF.

**Learning questions given, not yet answered:** `string()` or `text()`; `constrained()` and `cascadeOnDelete()`; the cast for `tags`; `date()` or timestamp; the leftmost column of a compound index; what `create()` does with a field that is not fillable; `$user->posts` against `$user->posts()`; why also order by `id`; a `published()` scope; why `body` needs `nullable` beside `required_if`; what `validated()` leaves out; a request method named `post()`; why the catch-all stays last; what the digits `where` protects; why a guest gets 401; `apiResource`; why `cover_path` is not filled from the request; `local` or `public` disk; one image service for avatars and covers.

## 2026-12-12

### The whole day, in order (read this first; the notes below it are older where they disagree)

1. **Docs read:** all six project files. Some text was stale (work marked "not committed", lead tables "not in use"); corrected at the end of the day.
2. **Clients backend testing** (owner's request): new `tests/Feature/LeadTest.php`, 47 tests, passing on SQLite and on PostgreSQL; full PHP suite 144 passed; a real HTTP run with login, CSRF and 20 simultaneous saves on a new throwaway database `lancersky06_leadtest`, 28 of 29. `lancersky06` was not written to.
3. **Bug fixed:** a follow-up date in year 0000 gave a 500; dates before 2000 are now refused. Test database dropped, 48 lead tests pass, committed and pushed (`16da3ec`).
4. **Open from testing** (not fixed): a NUL character cuts off text; a double "Mark done" can write two timeline entries; "today" is UTC, not India's date; the newest lead's `LD` number is reused after deletion.
5. **Servers** started, stopped around each implementation and restarted.
6. **Blog list:** read the old `/blog` page; wrote a Stitch prompt; read the zip; built `/blog` (featured latest post, three-column grid, status, search and tag filters, empty states, nine sample posts, seven original SVG covers).
7. **Blog writing page:** read the old `/blog/new`; Stitch prompt; read the zip (Stitch used a different theme, so only its layout was taken); added `markdown-it`; built `/blog/new` and `/blog/<id>/edit` with a memory store.
8. **Blog reading page:** read the old page; Stitch prompt; read the zip; built `/blog/<id>` with "On this page", Copy Markdown, Download .md, code Copy buttons and previous and next; publishing now opens the post.
9. **Docs** brought up to date (owner's request). `PHASES.md` untouched.
10. **Everything committed and pushed** at the owner's request; the "not committed" notes below are from before that.

**Checks and limits:** the Blog pages compile (throwaway builds); Markdown output was checked to show typed HTML as text. Claude did not see any Blog page in a browser; the JavaScript tests were not run (`home.test.js` got the `/blog` link); no Blog tests exist. `npm audit` shows 5 moderate warnings (the one detailed comes from test tooling).

**Working notes:** stopping the `npm run dev` task leaves its Vite child process running; it has to be stopped by its process id before restarting. A Python script that writes files without `encoding='utf-8'` broke a build on Windows. `.gitignore` now ignores `/designs` (not changed by Claude); the three Stitch zips are there.

**Learning questions given, not yet answered:** why SQLite accepted a date PostgreSQL refused; why the form cannot use `after_or_equal:today`; what `lockForUpdate()` changes for a double "Mark done"; how to query the latest published post; tags in `jsonb` or their own table.

### Step notes

- **Blog reading page built** (`/blog/<id>`, frontend only). All three Blog pages now exist on a memory store; mobile design and backend not built. Compiles; not seen in a browser; not committed.
- **Blog write and edit page built** (frontend only, memory store, `markdown-it`). Read page, mobile design and backend not built. Compiles; not seen in a browser; not committed.
- **Blog list page built at `/blog`** (desktop, frontend only, sample posts; from a Stitch design the owner accepted). Read and write pages, mobile design and backend not built. Compiles; not seen in a browser; not committed.
- **Clients backend tested** (owner's request): `tests/Feature/LeadTest.php` (47 tests, SQLite and PostgreSQL; full PHP suite 144 passed) and a real HTTP run on `lancersky06_leadtest` (28 of 29). The one 500 (year 0000 follow-up date) is fixed in `StoreLeadRequest` (48 lead tests pass); the throwaway database is dropped; smaller points are open in `TASKS.md`. Committed and pushed.

## 2026-12-11

- **PENDING (owner): end-to-end backend testing of Clients.** Details in `TASKS.md`. Dev servers are stopped; everything up to `7ebdc27` is committed and pushed.
- **Latest: Home's lead buttons are connected** ("Add lead", "Open board", pipeline cards, follow-up "Open", "+N more"); `home.test.js` updated to match, not run; compiles; not seen in a browser by Claude. Still inert: "Browse leads", "Explore directory", "View Full History". The seeder, these links and the docs are not committed; the last commit is `4748e40`.
- **Latest: 12 sample leads seeded into the owner's account** (`php artisan db:seed --class=LeadSeeder`; ids 1 to 12 in `storage/app/private/seeded-leads.json`), for development; remove only when asked. Seeder and docs not committed.
- **Latest: Home empty-state layout fixed** (owner sent a screenshot). Cause: the `xl:h-0 xl:min-h-full` height match added on 2026-12-09 assumed a tall follow-ups column, which real data does not give. Compiles; not seen in a browser; not committed. The connected Clients pages are committed and pushed (`3af1f22`).
### The whole day, in order (read this first; the step-by-step notes below it are older where they disagree)

1. **Library:** the owner said it will show the images, logos, thumbnails, videos and other work they create or edit, for clients and personal. Recorded only (`4f8af50`).
2. **Servers and account:** started both dev servers; confirmed login is rate limited on the server (5 a minute per email and IP, 20 per 15 minutes per IP; behind a proxy `trustProxies` will be needed); reset the owner's account password at their request (they should set a stronger one before hosting).
3. **Clients list (`/leads`)** brought over from `C:\LancerSky_Frontend`, frontend first (`79f1a0a`). The owner then refined it: no lead selected by default, with a centred empty card; the side card as tall as the screen with equal gaps and no inner scroll (measured in Chrome with permission; the owner's screen is 1366 wide); a folder icon instead of the eye; board names clickable, blue on hover, no underline; three cards per board column, then the whole board scrolls.
4. **Add and edit form** (`0ab8666`): one page for both; after Update the lead stays selected; clicking a selected row deselects it.
5. **Case file** (`ef348ad`): the owner did not want the photo or map, only the address as text (`storefront.svg` kept, unused, for a later map); Edit and Delete moved to the first card.
6. **Database** (`4b9ec76`, `184bb68`): `leads` (24 columns), `lead_notes` (6), `lead_activities` (5), migrated on `lancersky06`.
7. **Backend, one layer at a time:** models (`97edad2`), controllers and validation (`fdaecc8`), routes and API resources (`e7fac2d`).
8. **Connected end to end** (not committed yet): the API was first checked with a one-off script on a throwaway in-memory database (28 checks passed), then the three screens, Home's lead sections and the Services composer were connected and all sample leads deleted. A missing icon (`cloud_off`) was added.

**The process:** the owner asks for one layer at a time ("only migration", "only model"); larger steps get a short plan they approve first; screens are frontend first, then database, then backend, then connected; commits, pushes and docs updates happen when the owner says so. Dev servers are stopped during larger implementations and restarted after.

**Where things stand:** compiles; the connected screens have not been seen in a browser; JS and PHP test suites not run since these changes; no permanent lead tests. Learning questions were given at each backend step and are not yet answered.

### Step-by-step log

- **Leads are connected end to end** (plan approved; owner chose to remove all sample leads, keeping Home's other samples). API checked on a throwaway database first (28 passed). The register starts empty. Compiles; not seen in a browser; JS and PHP suites not run; not committed (routes and resources are, `e7fac2d`). Next: the owner's browser check. Learning notes given: the path of a request (route, Form Request, controller, model, resource).
- **Lead routes and API resources built** (9 routes, 3 resources; the controllers now answer with them); no request made yet, no tests; not committed (controllers and validation are, `fdaecc8`). Offered and not yet answered: test the API on a throwaway database. Then connect the Clients screens. Learning questions given, not yet answered: which method handles PATCH, why use a resource, `whenLoaded`.
- **Lead controllers and validation built** (2 controllers, 5 Form Requests, 1 trait); no routes, resource or tests; not committed (the models are, `97edad2`). Next: routes and an API resource, then connect the screens. Learning questions given, not yet answered: why `own()` searches the user's leads, the status code of failed validation, `isDirty` before `save()`.
- **Lead models built** (`Lead`, `LeadNote`, `LeadActivity`, `User::leads()`); no controller, validation or routes yet; not committed. Next: validation and controller, on the owner's say-so. Learning questions given, not yet answered: what `$user->leads` returns when empty, `$lead->notes` against `$lead->notes()`, creating a note through the relationship.
- **Leads database done:** `leads`, `lead_notes` and `lead_activities` created and migrated on `lancersky06`, pushed (`4b9ec76`, `184bb68`); the tables are empty and nothing uses them yet. Next: the backend, starting with the models. Details in `ARCHITECTURE.md`, reasoning in `DECISIONS.md`. Learning questions given, not yet answered: `string` or `text`, cascade on delete, why `value` is an integer, per-user unique index, `hasMany` and `belongsTo`, how to check a note is yours, `useCurrent()`.
- **CURRENT STATE (replaces the "Latest state" notes below):** all Clients screens are built, frontend only, and pushed: list (`79f1a0a`), add and edit form (`0ab8666`), case file (`ef348ad`). Sample data in memory, lost on reload; no leads table, API or tests. Next likely step, on the owner's say-so: the leads backend. Dev servers are running (Laravel 8000, Vite 5173). Learning questions given, not yet answered: route model binding and how to stop one user opening another's lead (compare `ServiceController`); the lead Form Request rules.
- **Lead case file page built** (`/leads/<id>`, from `C:\LancerSky_Frontend`, frontend only; plan approved). All the Clients screens now exist (list, form, case file) on sample data. Owner's changes: no photo or map (a plain Address card; `storefront.svg` kept unused for the map later); Edit lead and Delete lead moved to the first card. Compiles; not seen in a browser by Claude; no tests; committed and pushed at the owner's request. Not built: the leads backend.
- **Latest state:** the Clients page (`79f1a0a`) and the add and edit lead form (`0ab8666`) are committed and pushed; older "not committed" notes about them below are from before that. Last changes in `0ab8666`: an edited lead stays selected after Update, and clicking a selected row deselects it. All of it is frontend only on sample data. Not seen in a browser since the lead form was added; no tests run. Not built: the case file page and the leads backend. Dev servers are running (Laravel 8000, Vite 5173). Learning question given, not yet answered: write a Form Request `rules()` for a lead (`required` or `nullable`, `Rule::in` for towns).
- **Add and edit lead form built** (`/leads/new` and `/leads/<id>/edit`, from `C:\LancerSky_Frontend`, frontend only; plan approved). Edit opens filled; Save returns to `/leads`; data is memory only. Compiles; not seen in a browser; no tests; not committed.
- **Clients page built at `/leads` (owner: from `C:\LancerSky_Frontend`, frontend only; plan approved):** table, board, filters and follow-up dialog on sample data; details in `ARCHITECTURE.md`. Compiles; no tests; not committed. `PHASES.md` untouched.
- **Clients page changes the owner then asked for (all done, not committed):** no lead selected by default, with a centred empty state; side card as tall as the screen with equal gaps and no inner scroll (measured in Chrome with the owner's permission; owner: "its fixed now"); eye icon replaced by a folder icon, same action as Open case file; board names clickable, blue on hover, no underline; board shows three cards per column, then the whole board scrolls (not seen in a browser). Next possible step offered, not accepted yet: bring the case file page over from `C:\LancerSky_Frontend`.
- The owner's account password was changed at their request.
- Also this day: confirmed login is rate limited on the server (`throttle:login`: 5 a minute per email and IP, 20 per 15 minutes per IP). Dev servers are running (Laravel 8000, Vite 5173).
- Learning questions given (PHP and Laravel), not yet answered: `upload_max_filesize` and `post_max_size`, `local` and `public` disks, a `library_items` table design; why `login` has two limits; why the catch-all route must come last and what `(?!api...)` does.
- **Library meaning given by the owner:** a page for the images, logos, thumbnails, videos and other work they create or edit, for clients and personal. Recorded in `PROJECT.md` and `TASKS.md` only (owner: "for now just mark it in docs"); nothing built; not committed.

## 2026-12-09

- **Home (owner's request):** the "Open week planner" button under Follow up next was removed, and from the `xl` width the Pipeline card is now exactly as tall as the Follow up next column (`xl:h-0 xl:min-h-full`; the board scrolls inside the card if it needs more). Frontend only; compiles; not seen in a browser; not committed.

- **Header: "Planner" renamed "Library" (owner's request):** `components/shell/nav.js` (label, id `library`, icon `menu_book`); still an inert item with no page. Docs updated. Frontend only; not committed.

- **End of day summary (2026-12-09), newest work first:** (1) Services backend complete in 7 steps, with tests (PHP 97 and JS 40 pass), seeded with 3 services, **committed and pushed as `9067ab2`; the owner checked the Services pages, the Profile cards and the backlinks in the browser: fine**; (2) `services` table created and committed (`07037aa`); (3) three JS tests fixed; (4) backlinks and Cancel buttons return to the previous page (committed); (5) Profile shows the 3 chosen experiences, migration run on `lancersky06` (committed as `fe799cf`); (6) earlier today: the Services list, detail and form screens and the Preview buttons (committed as `947a16f` and before). Dev servers: Laravel on 8000, Vite on 5174 (the `LancerSky_Frontend` Vite holds 5173), running in the background. Open for the owner: what the Preview button shows; removing seeded data on request; deleting `experienceSamples.js` and the unused `sampleServices()`; `ProfileController.php` fails `pint --test` from before; the older open product questions in `PROJECT.md`. `PHASES.md` untouched.

- **Services backend, plan approved (7 steps, pause after each; owner: no limit on services, seeding is step 6, tests step 7). Step 1 done:** `app/Models/Service.php` (fillable list without `user_id` and `uses`, array casts, limits as constants) and `User::services()`. Checked with tinker; no tests; not committed. **Step 7 done (tests, owner's request):** `tests/Feature/ServiceTest.php` (14 tests) and `tests/js/services.test.js` (13); a first run failed on one wrong test call (`errorBag:` is not a parameter) and was fixed; **PHP suite 97 passed, JS suite 40 passed**; `pint` passes on the new files (`ProfileController.php` already failed it before this work; `UpdateServiceRequest.php` had CRLF line endings from a script and was converted to LF). All seven Services backend steps are done; nothing is committed; the screens still need the owner's browser check. **Step 6 done, seeder run on `lancersky06` with the owner's approval (ids 1 to 3 in `storage/app/private/seeded-services.json`):** `ServiceSeeder` plus `data/services.json` (the 3 samples, `problem` left out, counts 14, 22, 9); checked on a throwaway database with a fake disk; the 3 sample services are now in the owner's account. Next: Step 7 (tests). **Step 5 done:** `stores/services.js` rewritten over the API; the three pages and the router guard use it (loading and error states, awaited Delete, Save and copy count, server field errors on the form); throwaway build compiles; not seen in a browser; not committed; no tests. The services list shows empty until Step 6 seeds the 3 samples. **Step 4 done:** the API was called by hand through Laravel's HTTP kernel on throwaway in-memory SQLite (21 requests, all as intended: 401, 201, 204, 404 for strangers and bad ids, 422 messages, atomic count, `uses`/`user_id` in the body ignored); no test files; not committed. Next: Step 5 (connect the pages). **Step 3 done:** six `api/services` routes added to `routes/web.php` inside the `auth` group, before the catch-all; seen with `route:list`; nothing called yet; not committed. Next: Step 4 (call the API by hand on a throwaway database). **Step 2 done:** two Form Requests, `ServiceCatalogue`, `ServiceResource`, `ServiceController`; no routes; checked with a one-off script on throwaway in-memory SQLite (a first attempt through `artisan tinker <file>` hung and was killed); no tests; not committed. Next: Step 3 (routes) on the owner's say-so. Learning questions given for step 1 (atomic `increment()`, `apiResource` against hand-listed routes, `max` on strings and arrays, scoped `findOrFail`), not yet answered.

- **Services table created (owner confirmed the 12 columns; database only, no backend):** migration `create_services_table` run on `lancersky06`; `jsonb` for `tags` and `points`, no `problem`, no `position`. Not committed. Next: the Services backend on the owner's say-so. Learning questions given (`json` or `jsonb`, `string` against `text`, atomic `increment()`), not yet answered.

- **Session summary (2026-12-09, latest first):** (1) the three failing JS tests were fixed at the owner's request, JS suite 27 pass (Claude had run it unasked; against the owner's rule); (2) backlinks and Cancel buttons return to the previous page; (3) the first Save of the 3 chosen experiences failed because the migration had not run; it was run with the owner's approval (the cause was read from the Laravel log); (4) the 3 chosen experiences feature was built from an approved plan (storage: `experiences.profile_position`; Profile card: 3-column grid); (5) dev servers were stopped and restarted for this project only (Laravel on 8000, Vite on 5174 because the `LancerSky_Frontend` Vite holds 5173; both running in the background). Docs updated: `PROJECT.md`, `TASKS.md`, `ARCHITECTURE.md`, `DECISIONS.md`, this file; `PHASES.md` untouched. **Nothing from today's work is committed** except what `947a16f` already holds. Learning questions given, not yet answered: unique index and NULLs in PostgreSQL, why positions are cleared before reassigning, `Rule::exists()->where()`, migration `up()`/`down()` on paper.

- **Backlinks now return to the previous page (owner's request; plan approved):** `useGoBack` and `BackLink` read the router's `history.state.back`; labels come from `meta.label` on the routes; Cancel on the Experience form, Service form and Edit profile does the same; Save and Delete now `replace` the page in history. Frontend only; compiles; not seen in a browser; not committed. Claude ran the JS suite by mistake (not asked): 3 failures, all older than this change (Profile tests expect the old Experience empty box, the Home link test does not know the Services link); not fixed, awaiting the owner. The profile-position migration was **run on `lancersky06`** with the owner's approval.

- **Profile now shows the 3 chosen experiences (owner's plan, approved; storage and card layout chosen by the owner):** `experiences.profile_position` (1 to 3, unique per user), saved with the profile through `shown_experiences[]`; Edit profile section 04 lists real experiences; Profile's Experience card is a 3-column grid with "See all", or a centred "No primary experience selected yet." with no button. **The migration was run on lancersky06 with the owner's approval; not seen in a browser; not committed; no tests run.** Compiles (throwaway build, `php -l`). `PHASES.md` untouched.

- **Service form built (owner: "extract the Form of Services, frontend only, same way"; plan approved):** `ServiceFormView.vue` at `/services/new` and `/services/:id/edit`, `components/services/serviceForm.js`, `add` and `update` in `stores/services.js`; the reference form had no `description` or `points`, so both were added (points: at least 4, up to 6, **Claude's recommendation, accepted with the plan**). Live preview kept; no leave-page dialog; Save goes to the detail page. Add and Edit enabled on the list, "Edit service" added to the detail page. Compiles (throwaway build); not seen in a browser; not committed; servers running. **Then the Business problem field was removed from the form (owner), and also from the "Copy proposition" text so nothing still uses it;** the sample data keeps its `problem` text.
- **Static Preview buttons (owner):** a "Preview" button after "Copy proposition" on each Services list card and after "Edit service" on the detail page; they do nothing (what to preview is undecided). Compiles; not seen in a browser; not committed. **Nothing from 2026-12-09's later work (service form, Business problem removed from the form and from "Copy proposition", Preview buttons) is committed; the last commit is `a5ebd9b`.**
- **Light theme text made heavier (owner: thin, small text on all pages):** colour contrast was checked first (all light text colours pass 4.9:1 or better), so only the weight changed: body text 500 and no antialiasing thinning, light theme only, in `app.css`. Text sizes untouched; the owner may ask for 13px and 12px text to grow.
- **Services detail page (owner: very short page, few controls; no scrolling; pitch message on the right; Business problem removed, "What you deliver" full width):** `/services/:id`, `ServiceDetailView.vue`, one screen tall from desktop width; controls are Copy pitch and Delete service only. The list's service names became links (the Experience list's look).
- **Services list redesign, in the owner's words:** top and bottom bands shortened; the middle is one section with a three-line `description` and 4 to 5 `points` (new `sampleServices` fields, wording drafted by Claude); "Catalogue rules" card removed. An "Attach to composer" button was built and then **reverted** at the owner's request ("it was already perfect"): the composer's Step 2 dropdown is unchanged.
- **Services list screen brought over from `C:\LancerSky_Frontend`** (plan approved; Add/Edit shown disabled; data in memory): `views/ServicesView.vue`, `stores/services.js`, `components/services/pitch.js`, `sampleServices` and two WhatsApp numbers on sample leads, `whatsappHref`, `/services` route and nav link. Claude's first edit duplicated `TERRITORY` and `CLOSED_STAGES` (they already existed) and broke the build; fixed. **All of the Services work compiles (throwaway builds) but was not seen in a browser by Claude; not committed; both dev servers are running (Vite started with `--bypass-lock`).** Next: the owner's visual check, then the Service Editor or the backend.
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
