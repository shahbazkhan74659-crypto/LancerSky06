# Current Tasks

## Active

**Notification bell (owner, 2026-12-16; plans approved):**

- [x] **New and Marked Read (owner, 2026-12-19; plan approved):** new notifications are highlighted in a New tab; a Marked Read tab at the bottom holds the earlier ones of the last 6 months, newest first, 10 at a time loaded on scroll. Read by a tile click, a per-tile "Mark as Read" button or "Mark all Read"; opening the bell marks nothing. Backend: `NotificationController` (`index` with `tab` and `offset`, `markRead` with optional `ids`), new `MarkNotificationsReadRequest`. Frontend: `stores/notifications.js`, `NotificationPanel.vue`. `php -l`, `pint`, `route:list` and a throwaway build pass; **no behaviour test run, not seen in a browser, not committed.**
- [x] **Panel rebuilt from the Stitch design (owner, 2026-12-19; plan approved; `designs/stitch_lancersky_notification_panel_ui.zip`):** the first panel was rejected. Frontend: `NotificationPanel.vue` is now the shell; new `components/shell/notifications/` (`NotificationBell`, `NotificationTile`, `NotificationList`, `NotificationState`, `NotificationTabs`), `composables/useOnline.js`, `utils/notificationTime.js`; store gained `markFailed` and `leaving`; tokens `--new-fill` and `--danger-wash` and the `wifi_off` icon added. States built: bell (idle, badge 1/9/99+, hover, focus, open), header strip (hover, focus, disabled), tabs, all tiles (like, comment single and grouped, follow-up today and overdue, daily-task expiry non-clickable), new and read tiles with hover, focus, pressed and the slide-out, skeleton, empty, error, offline (live, from `navigator.onLine`), failed-to-mark bar, Marked Read day headings, loading next 10, end of list, empty, error, narrow window and reduced motion. Share and Client Message tiles not built (not live). Backend: one small change, `at` (and `overdue` on follow-ups) on each entry. Compiles (throwaway build), `pint` passes; no test run, not seen in a browser, not committed.
- [x] **Backend checked and closed (owner's request, 2026-12-19):** new `tests/Feature/NotificationTest.php` (11 tests: guests refused; New shows only unread grouped, Marked Read the rest; `at` and `overdue`; marking by ids, an empty list marks nothing, no ids marks all; another user's and unknown ids change nothing, bad ids give 422; no one sees another user's notifications; Marked Read newest first, 10 at a time, stops at 6 months; bad `tab` and `offset` refused; unlike and comment removal take their notification back; deleting a post removes its like and comment notifications). Full PHP suite 207 passed. **One gap found and fixed:** deleting a work, post or project left its `CommentAdded` notifications (tiles opening a missing page); `HasLikesAndComments` now removes them with the likes' ones. A suspected gap (`ids: []` marking everything) was a false alarm: Laravel's `filled()` is true for an empty array, so nothing is marked; now covered by a test. Old read notifications (over 6 months) are left in the table on the owner's choice. Not committed.
- [x] **Stitch design step (2026-12-19):** the owner rejected the first New / Marked Read panel; Claude wrote a master prompt for Stitch (every state, both themes, real tokens and wording); the owner brought back `designs/stitch_lancersky_notification_panel_ui.zip` (one `code.html` state board: bell and badge, header strip, tabs, all tile types and states, New and Marked Read list states, narrow window, reduced motion, keyboard order), which was extracted outside the repo and read in full.
- [ ] Owner's browser check of the rebuilt panel against the board (both themes): bell badge, New with several types, check button, Mark all, tile click opens its page and moves to Marked Read, scroll Marked Read for the next 10, end of list, empty states, offline (DevTools), error (stop the server), narrow window, reduced motion.
- [ ] Owner: learning questions on `unreadNotifications()` vs `readNotifications()`, `whereIn` on ids, and why grouping happens before slicing.


- [x] Panel under the header bell instead of a full page (`components/shell/NotificationPanel.vue`): one tile per notification with a heading and a line; first built with six sample tiles.
- [x] Owner's browser check of the panel: the page scrolled behind it and it was too big. Fixed: the page is locked while it is open, and it is narrower and shorter.
- [x] **Like connected end to end:** `notifications` table (migrated on `lancersky06`), `ThingLiked`, `NotificationController`, two `api/notifications` routes, `stores/notifications.js`. The five other sample tiles are hidden (`sampleNotifications` stays in `data/sample.js`, unused). A throwaway check through the real routes passed (19 assertions) and the `data` searches were run on PostgreSQL in a rolled-back transaction; compiles; no test files; **not committed**.
- [ ] Owner's browser check: the smaller panel, then like, open the bell, unlike, on a post, project and Library work.
- [x] **All possible types connected (2026-12-18):** `CommentAdded` (the owner's own comments notify, **temporary**; removed with their replies' when a comment is deleted), `FollowUpDue` (command `followups:remind`, every 15 minutes, sent once per lead and date; cleared when the follow-up is moved, done or the lead deleted) and `DailyTasksExpired` (shared `Support/DailyTaskExpiry`, run by `tasks:expire` at 00:05 India time and by the task list). `NotificationController` maps every type; `schedule:work` joins the dev processes (`AppServiceProvider`). Throwaway check in a rolled-back transaction passed (reminders sent once on two runs, expiry once); no test files; **not committed**; not seen in a browser. The first scheduler run notifies every already-overdue follow-up once.
- [x] **Tiles open the thing (2026-12-18):** like and comment tiles name it ("Post: Title") and are links to its detail page (`/library/:id`, `/blog/:id`, `/projects/:id`); the entry carries `path` (and `on` for a lone comment). Other types are not links yet. Backend checked (rolled back); not seen in a browser; not committed.
- [x] **Badge appears by itself (2026-12-18, owner's bug report):** it only showed after the bell was clicked. `NotificationPanel.vue` now also reloads after every successful non-GET request, when the tab becomes visible and every 30 seconds. Frontend only; not seen in a browser.
- [x] Dev servers: stopped by Claude Code for low memory on 2026-12-19 and started again on request (`composer run dev`, which includes `schedule:work`; ports 8000 and 5173 answered). Not confirmed: the queue worker and the scheduler lines in the output.
- [ ] Next: make the follow-up and task-expiry tiles open something (follow-up: the lead's case file); owner's browser check of all four types. Still not built: Share and Client Message tiles (drawn on the Stitch board as "later"); real paging for Marked Read if the data ever grows.
- [ ] Still hidden: shares (not recorded yet) and client messages (needs client accounts). With public pages: remove the own-comment and own-like notices.
- [ ] With public pages: do not notify the owner of their own likes.
- [ ] Owner: the learning questions on database notifications.

**Loading skeletons across the app (owner, 2026-12-16; plan approved):**

- [x] Built (frontend only, no PHP): `ui/SkeletonBlock.vue`, `ui/LoadingRegion.vue`, the `skeleton` style in `css/app.css`, and layout skeletons in `components/skeletons/` (`ListSkeleton`, `TableSkeleton`, `DetailSkeleton`, `FormSkeleton`, `SkeletonCard`, `SkeletonLines`). They replace the "Loading your …" lines on Projects, Clients, Blog, Library, Services and Experience, and fill Home's pipeline board, follow-ups and running projects card, and Profile's name, town and experiences.
- [x] Pages about one record (project, work, post, lead, service, experience; detail, edit and the experience "new" page) now **open at once with a skeleton**: `router/recordGate.js` wraps each real view, which is unchanged, and sends the owner back to the list when the record is unknown or the list cannot be loaded (experiences open anyway when the list fails, as before). The old `known…` router waits were removed; `validExperienceAddress` keeps the id-format check.
- [x] Not given a skeleton on purpose: the sign-in screens (no data), Browse (static, no data) and the add-new forms for project, post, work and lead (no record to wait for; they show at once). (Edit profile was first left out and got a full-page skeleton in round two.)
- [x] **Round two (owner, 2026-12-16): the skeleton covers the whole main area, top to bottom** (header and footer untouched). Each data page now shows either its full-page skeleton or its real content: `components/skeletons/PageSkeleton.vue` (strip, title card with counts, filter bar, body; used by Projects, Clients, Blog, Library, Services, Experience and Edit profile), `HomePageSkeleton.vue`, `ProfilePageSkeleton.vue`, `StripSkeleton.vue`; `composables/useFirstLoad.js` makes the flag (first load only, so a kept list never flashes it). `router/recordGate.js` shows `PageSkeleton` (with the strip where the page has one) on record pages. The round-one inline "Loading…" skeleton areas in the lists and Home were removed; `RunningProjectsCard` keeps its own for reloads. Compiles; **not seen in a browser by Claude; no tests run** (`home.test.js` and `profile.test.js` mount these pages and may now meet the skeleton if their stores are not loaded).
- [x] **Follow-ups the same day (owner's checks):**
  - Home and the six lists: the owner could not see a skeleton on Clients and Library. Cause, by design: a skeleton shows on a page's **first load only** (a store with nothing stored yet), and Home already loads the leads, so Clients opens with data; a Library visited earlier in the session is stored too. A reload of the tab on `/leads` or `/library` starts empty and shows it. Showing it on every visit was offered and not chosen (it would flash a skeleton on every return to a kept list, against "lists come back as they were left").
  - **Record pages with comments (Library work, Blog post, Project detail):** only the Comments area showed a skeleton, because the page opened when the list had loaded and its likes and comments loaded afterwards. `router/recordGate.js` got a `thread` option (`work-<id>`, `post-<id>`, `project-<id>`) and now also waits for `useCommentsStore().load(thread)`, so the whole page appears at once. `WorkComments.vue` no longer shows its own "Loading…" text on a re-fetch (only before its thread exists).
  - **Profile:** the skeleton almost never showed, because `App.vue` loads the profile at sign-in. `ProfileView.vue` now stays a skeleton until the profile, the experiences and the projects (the Running and Completed tiles) have each loaded once.
  - Editor: the editor's CSS checker flagged Tailwind's `@source`, `@theme`, `@utility` and `@custom-variant` in `css/app.css` as unknown at-rules (warnings, not errors). A local, git-ignored `.vscode/settings.json` sets `css.lint.unknownAtRules` to `ignore`. Nothing in the project changed.
  - To let the owner see the skeletons, a **temporary 4-second delay on every GET** except `/api/me` was added to `lib/http.js` twice and **removed both times** (the file matches git); the dev servers were stopped for each implementation and started again on request, and are stopped now (owner).
- [x] **Owner's check in the browser (2026-12-16): the skeletons are fine.** The dev servers are stopped (owner).
- Compiles (throwaway build); checked by the owner in the browser; no tests run; **committed** (`1921b04`). Learning notes: none (frontend only, no PHP).

**Home's Current Clients section hidden (owner, 2026-12-16):**

- [x] The section has no backend, so it is hidden, not removed: moved unchanged into `components/home/CurrentClientsSection.vue` (a `clients` prop; a note at the top explains how to show it again) and no longer rendered by `HomeView.vue`, which keeps a comment where it was. `useHomeData` and `sampleClients` in `data/sample.js` are kept. `home.test.js` now expects no "Current Clients" text (**not run**). Compiles (throwaway build); not seen in a browser by Claude; committed and pushed.
  - Details: the section's markup was cut out of `HomeView.vue` and pasted into the component with only its indentation changed; its imports (`BaseChip`, `BaseIcon`, `PageLink`, `formatDate`, `relativeDay`) moved with it, and `HomeView.vue` still needs its own copies of the same imports for other cards. `useHomeData().clients` still returns three sample clients but nothing reads it. No server involved.
- [ ] Later, on the owner's word: show it again and connect it to real clients (leads that are won).
- [ ] Owner's check of Home: the Current Clients section is gone and the cards above it are unchanged.

**Lists come back as they were left (owner, 2026-12-16; plan approved):**

- [x] Clients, Services, Experience, Library, Blog and Projects lists are kept alive while the owner is in their section and come back unchanged after Cancel, Save/Update or a backlink; leaving the section starts the list fresh. Files: `layouts/AppLayout.vue` (the keep-alive), `router/listMemory.js` (new: kept lists, remembered address and scroll), `router/index.js`, `composables/useKeptList.js` (new), and one line in each of the six list views. Clients filters and view survive a Save through a router redirect to the remembered address, so `LeadFormView.vue` and `LeadDetailView.vue` did not need changes (the plan named a helper `utils/listLocation.js`; this replaced it). Compiles (throwaway build); not seen in a browser by Claude; no tests; committed and pushed.
  - Details: the kept list is chosen by `route.meta.nav` (`KEPT_LISTS` maps `leads`, `services`, `experience`, `library`, `blog`, `projects` to their view's name); `rememberList`, `listRedirect`, `listScroll` and `forgetOtherLists` in `router/listMemory.js` are called from the router's `beforeEach`, `afterEach` and `scrollBehavior`; `useKeptList` uses `onBeforeRouteLeave` to read the inner scroll positions before the page is hidden and `onActivated` to reload and restore them (the first activation is the page's own start and is skipped). Not covered: a box that is rebuilt because its data changed loses its position, and the browser cannot scroll a detached page.
- [ ] Owner's check on each of the six lists: set a filter or search, select or scroll, open a record, return by Cancel, Save and a backlink (the list unchanged), then go to Home and back with the header (a fresh list). On Clients also the board view and a filter that stays after Update.

**Projects page and experience limit (owner, 2026-12-14; recorded, not started):**

- [ ] Projects page: coding and web projects only, no limit; add, edit, delete, status changes, like, comment, share.
  - [x] Stitch designs for the list, detail and add/edit screens (2026-12-15; zips in `designs/`, ignored by Git).
  - [x] List page `/projects`, frontend only with 10 sample projects (2026-12-15). Compiles; no tests; not seen in a browser by Claude; committed and pushed.
  - [x] The screenshot on the featured card and each row is clickable, the same as the project name (owner's request, 2026-12-15). Compiles; both do nothing until the detail page exists.
  - [x] Owner's browser check of the list page (2026-12-15, with the other two).
  - [x] Detail page `/projects/<id>`, frontend only (2026-12-15); the list's name, screenshot and Comment open it. Sample comments work in memory. Compiles; no tests; not seen in a browser by Claude; checked by the owner in the browser; committed and pushed.
  - [x] Owner's browser check of the detail page (2026-12-15).
  - [ ] Owner's check of one Blog post (its "On this page" list is now a shared component).
  - [x] Add and edit page (`/projects/new`, `/projects/<id>/edit`), frontend only (2026-12-15). The Projects frontend is complete. Compiles; no tests; not seen in a browser by Claude; committed and pushed.
  - [x] Fixed (owner's screenshot, 2026-12-15): the empty space under the Explanation card; the Markdown box now stretches so both columns end level. Compiles; not seen in a browser by Claude; committed and pushed.
  - [x] Fixed (owner's report, 2026-12-15): the counts on the list's top card did not look like the Library's; their colours were removed. Compiles; not seen in a browser by Claude; committed and pushed.
  - [x] Owner's browser check of the form (2026-12-15, fine).
  - [ ] Owner's check of writing a Blog post (its Markdown editor is now a shared component), and of one Blog post's "On this page" list.
  - [x] `projects` migration written (16 columns, approved by the owner, 2026-12-15); checked with `php -l`, `pint` and `migrate --pretend`; committed and pushed.
  - [x] Run on `lancersky06` at the owner's word and checked with `db:table` (16 columns, both indexes, cascade delete).
  - [x] Model `app/Models/Project.php` (model only, as asked), with the likes and comments trait; `php -l`, `pint`, `model:show`; no tests; committed and pushed.
  - [x] `User::projects()`, the three requests and `ProjectController` (2026-12-15, plan approved); `php -l`, `pint` and a throwaway in-memory check (31 passed); no test files. The `Project` model and this step are **committed and pushed**.
    - Checked: create with trimmed tags and LF line breaks; featured moves and stores null; 10 refusals (empty form, end date while in progress, missing end date, end before start, year 0000, bad links, nine tags, duplicate tag, long title, unknown type and status); status changes fill and clear the end date; screenshot saved, replaced, removed and deleted with the project; a PDF refused; another user's id is 404 for all eight actions. Nothing written to `lancersky06`.
    - Not covered: simultaneous requests, and the routes (none exist yet).
  - [ ] Owner: learning questions (why `projects()` is `hasMany` and in which order; what happens to a like saved as `App\Models\Project` if the class is renamed; why `feature()` validates only after finding the project).
  - [x] `ProjectResource`, eight `api/projects` routes and `project` added to the likes and comments routes and the morph map (2026-12-15, plan approved); `php -l`, `pint`, `route:list` (14 project routes) and a throwaway check through the real routes on in-memory SQLite (33 passed); no test files; PHP suite not run; committed and pushed.
    - Checked: guests refused (401); the answer's shape and that it hides `user_id` and the file path; like, comment and reply on a project; a reply under another project refused; types stored as `project`; list counts and order in few queries; status, feature and update answers keep the counts; another user's id is 404 on all ten addresses; deleting a project deletes its likes, comments and screenshot.
  - [x] **Connected end to end (2026-12-15, plan approved):** `stores/projects.js` rewritten over the API; `stores/comments.js` serves projects like works and posts (its in-memory branch removed); list, detail and form load, save and delete on the server with loading, error and empty states, server messages under fields and a Save spinner; the router guard loads from the server. Compiles (throwaway build); not seen in a browser by Claude; no JS tests; committed and pushed.
  - [x] `ProjectSeeder` tried on a throwaway in-memory database first (10 rows, one featured, nine screenshots, a second run refused), then **run on `lancersky06`** (owner's choice, plan approved): 10 projects, ids 1 to 10, no likes or comments. A read-only look at the real API showed the list, a project, its screenshot (404 for the one without) and empty comments and likes.
  - [x] `data/projectSamples.js` deleted (nothing imported it any more; covered by the approved plan).
  - [x] Fixed (owner's report, 2026-12-15): "Newest first" sorted by start date, so a project just added (Test, started 2025-12-12) was not first. The owner chose date added: Newest and Oldest first now go by when a project was added (its id). Compiles; not seen in a browser by Claude; committed and pushed.
  - Seen in the real database (2026-12-15): the owner added a project called "Test" (id 11, in progress, started 2025-12-12) through the new form, so saving from the screen works. It is the owner's own entry, not seeded, and is not in `seeded-projects.json`.
  - Files of the connection: `stores/projects.js` (rewritten), `stores/comments.js` (in-memory branch and `localCount` removed), `ProjectsView.vue`, `ProjectView.vue`, `ProjectFormView.vue`, `ProjectCard.vue` (comment count from the project), `router/index.js` (async `knownProject`), `database/seeders/ProjectSeeder.php` and `data/projects.json`; `data/projectSamples.js` deleted.
  - [ ] Remove the seeded projects when the owner asks (ids in `storage/app/private/seeded-projects.json`).
  - [x] Owner's browser check of all three Projects pages: fine (2026-12-15).
  - [ ] Owner: learning questions on the seeder (why it is run by name; why it goes through `StoreProjectRequest`; what the record file protects).
  - [ ] Owner: learning questions on the model (which fields are fillable and why `user_id`, `cover_path` and `is_featured` are not; the casts for `tags`, `started_on`, `ended_on`, `is_featured`; the trait and `AppServiceProvider` change for likes and comments).
  - [x] Then connect the screens and remove the samples (done 2026-12-15, see "Connected end to end" below).
- [x] Home's "running projects" card redesigned, **frontend pass only, not connected** (owner's request, 2026-12-15; plan approved): `components/home/RunningProjectsCard.vue`; only running (in progress) projects; each row shows the screenshot, name, type, "Since <month> · <how long>", the brief, up to three technologies with "+N", likes, comments and a Live site link; three rows show, the rest scroll; "View all projects" link; empty state with "Add project". Built first on sample data in the real projects' shape; `runningFor` added to `utils/dates.js`. Committed and pushed (`106a575`).
  - Details: rows are 7.5rem tall and show three at once (`max-h-[22.5rem]`); the screenshot is hidden below the `sm` width and the likes, comments and Live site link below `md`; the type comes from `WEB_PROJECT_TYPES`; the start month and "how long" come from `formatDate` and the new `runningFor` (days under a month, then months, then years and months); the sample projects' start dates are counted back from the day Home is opened. `useHomeData` filters to `status === 'progress'` and sorts newest start first. The old status mapping `PROJECT_STATUSES` in `data/constants.js` is no longer used (left in place, awaiting the owner's say-so). The Activity card's samples and everything else on Home are untouched.
- [ ] Owner's check of the card on Home (both themes, scrolling past three rows, a narrow window, the row beside it).
- [x] **Connected (2026-12-15, plan approved; owner chose the card and the Profile project tiles):** `useHomeData` reads `stores/projects.js` (loaded when Home opens) and keeps only the running ones (In progress), newest start first, with its load state; the card has loading and "could not be loaded" (Try again) states, and a project's name and screenshot open `/projects/<id>`; likes and comments are the real counts. The Profile's **Running** (in progress) and **Completed** (live or shipped) tiles count the real projects (archived ones are in neither); Clients and Connections stay 00. Removed: `sampleProjects` and its drawing helper in `data/sample.js`, and the unused `PROJECT_STATUSES` in `data/constants.js` (the Experience form's own constant of that name is separate and stays). Compiles (throwaway build); not seen in a browser by Claude; committed and pushed.
  - Files: `composables/useHomeData.js` (reads the store, filters, sorts by start date then id, gives `projectsStatus` and `reloadProjects`), `views/HomeView.vue` (passes `:status` and `@retry` to the card), `components/home/RunningProjectsCard.vue` (new `status` prop and `retry` event; `RouterLink` on the name and the screenshot, the screenshot skipped by the Tab key), `views/ProfileView.vue` (`stats` is now computed from the projects store, which it loads when the page opens), `data/sample.js` and `data/constants.js` (removals), the two tests.
  - The Home page and the Projects pages share one projects store, so a change made on one shows on the other the next time Home or the list is opened; nothing is cached across accounts (the store empties when the signed-in user changes).
  - Expected with the owner's data: 4 running (Finch Accounting UI, Harborline Freight Portal, Pinecone Homestay, Test; the card shows three rows, then scrolls) and 5 completed.
  - Tests updated, **not run**: `tests/js/home.test.js` answers `/api/projects` with two running and one live project (checks the filter, the order and the link; the expected link list gained `/projects/1` and `/projects/2`); `tests/js/profile.test.js` answers it too and has a new test for the tiles (`00, 02, 01, 00`).
  - [ ] Owner's check: Home (the card, opening a project from it, a reload, a status change on Projects then Home again) and the Profile tiles.
- [x] Experience limit lowered from 15 to 10 (owner, 2026-12-15; plan approved): `Experience::MAX_PER_USER` and `experiencesMax` in `constants.js` (every message, the bar and the guard read them); comments in `ExperienceService` and `router/index.js`; `tests/js/experience.test.js` now uses 9 and 10 entries (**not run**). Checked with `php -l`, `pint`, a throwaway in-memory check through `ExperienceService` (10 created, the 11th refused with 409 "You have reached the limit of 10 experiences.", a delete makes room again) and a throwaway build. No PHP experience tests exist; the PHP suite was not run. The owner's account holds 6 experiences. Committed and pushed.
  - [ ] Owner's check of the Experience list (the "N / 10" bar and wording).
  - [ ] Owner: learning questions on the limit (why `create()` locks the user's row before counting; why the limit is a constant on the model).
- [x] Today's other task: the notifications bell (built 2026-12-16 as a panel, see "Notification bell" above).

**Where things stand (2026-12-13, latest):** everything is committed and pushed, including likes and comments connected on both detail pages. Dev servers are running (Laravel 8000, Vite 5173), started by Claude.

**Activity card and notifications (2026-12-13):**

- [x] Activity card removed from Home; projects and daily tasks now 2/3 and 1/3 (its component and sample data are kept, unused). Not seen in a browser by Claude; committed and pushed.
- [x] The header bell uses Laravel's built-in `notifications` table with a real unread badge (2026-12-16: a panel, not a page; likes only so far).
- [ ] Owner: learn the database channel (`via()`, `toArray()`, unread notifications, where to call `notify()` so your own like sends nothing).

**Likes and comments on the screens (2026-12-13; plan approved):**

- [x] Comment screens on the Blog reading page and the Library detail page (layout, comments list, dialog, blue owner avatar); committed and pushed.
- [x] Both pages connected: like and unlike, comment, reply, delete (asks first), loading and error states; the owner posts only under their own name; the 54 sample comments removed. Compiles; no tests; committed and pushed.
- [ ] Owner's browser check: like, comment, reply, delete, reload.
- [ ] Later, with public pages: `StoreCommentRequest` accepts and requires a visitor's `name`, approval and rate limits.

Waiting on the owner:

- Browser check of likes and comments.
- Whether single comments should have their own Like.

**Likes and comments (2026-12-13, one layer at a time):**

- [x] `likes` and `comments` migrations written and run on `lancersky06` (plan approved); committed and pushed.
- [x] Models `Like` and `Comment`, the trait on `Work` and `Post`, the morph map (plan approved); `php -l`, `pint` and a throwaway in-memory check; no test files; committed and pushed.
- [x] Validation and controllers for the owner's likes and comments (plan approved); `php -l`, `pint` and a throwaway in-memory check (40 passed); no test files; committed and pushed.
- [x] `CommentResource` and the like and comment routes for works and posts (plan approved); `route:list` and the throwaway check through the real routes; committed and pushed.
- [x] Library and Blog screens connected (see above).
- [ ] Before going public (later): a public Library and Blog, the visitor cookie, rate limits, comment approval, removing hidden data from files.

- [x] Home's lead totals changed to Opportunities, Won, Lost (2026-12-13, frontend); `home.test.js` numbers updated, not run; committed and pushed.
- [x] Checked that the three totals already read the `leads` table (7 open, 3 won, 1 lost that day); the owner wants nothing more.

**Where things stood after daily tasks:** everything is committed and pushed (Quick actions, daily tasks end to end, Home's new lead totals and these docs). The owner found the card fine. Dev servers are running (Laravel 8000, Vite 5173), started by Claude.

**Daily tasks (2026-12-13, one layer at a time; plans approved):**

- [x] `daily_tasks` table (7 columns), migrated on `lancersky06`; committed and pushed.
- [x] Model `DailyTask`; `php -l`, `pint`, `model:show`; committed and pushed.
- [x] `User::dailyTasks()`, two requests and `DailyTaskController` with the midnight expiry; committed and pushed.
- [x] `DailyTaskResource` and four `api/daily-tasks` routes; the throwaway check through the real routes passed 25 cases; no test files; committed and pushed.
- [x] Home's card connected with the expiry message; the five sample tasks deleted; committed and pushed.
- [x] Owner's check of the card: fine (2026-12-13).
- [ ] Still to be seen: the expiry message on the next day.

**Home cards (2026-12-13, owner's requests):**

- [x] Welcome card shows the profile's town, state and work type and a real follow-up sentence; committed and pushed.
- [x] Calendar card follows the server clock (`GET api/clock`) with a live time; committed and pushed.
- [x] Quick actions: a 2 x 2 grid of blue buttons (Add lead, Add experience, Add work, New post); no service button (the services are a fixed handful that rarely change); `home.test.js` updated, not run; committed and pushed.

**Header and account menu (2026-12-13, committed and pushed):**

- [x] Header order: Home, Clients, Services, Experience, Projects (static), Library, Blog.
- [x] Experience moved to the header, Browse to the account menu; "Saved" added there (static).

Waiting on the owner:

- Browser check of the header, the account menu, Home's cards and the connected Library.
- What Projects and Saved should show.
- Who may like and comment was answered: visitors without accounts, later, with public pages; for now only the owner (tables and screens built 2026-12-13).
- Whether to install `simple-icons` for the official logos in the Share pop-up (the install was blocked; the marks are hand-drawn).

**Library backend (2026-12-13, one layer at a time):**

- [x] `works` migration written (13 columns, approved by the owner); checked with `php -l`, `pint` and `migrate --pretend`. Run on `lancersky06` (owner), checked with `db:table`; committed and pushed.
- [x] Model `Work` and `User::works()`; checked with `php -l`, `pint` and `model:show`; no tests; committed and pushed.
- [x] Validation, `WorkFileService` and `WorkController` (plan approved); `php -l`, `pint` and a throwaway in-memory check (37 passed); no test files; committed and pushed.
- [x] `WorkResource` and seven `api/works` routes (plan approved); `php -l`, `pint`, `route:list` and the throwaway check through the real routes (47 passed); committed and pushed.
- [x] Screens connected end to end (plan approved); sample data and artworks deleted; Like and Comment shown only; compiles; no tests; committed and pushed.
- [x] A change keeping a single featured work at 2/3 width, with the newest works beside it, was made (owner's screenshot) and then **reverted** at the owner's word.
- [x] 20 sample works seeded with `WorkSeeder` (owner's request): 10 drawn logos, 10 picsum.photos thumbnails, 3 featured, no videos; committed and pushed.
- [ ] Remove the seeded works when the owner asks (ids in `storage/app/private/seeded-works.json`).
- [ ] Owner's browser check: add a PNG logo, a thumbnail and an MP4, reload, edit, replace, feature, delete, a refused file.
- [x] PHP limits raised (100M, 110M; `php.ini.bak` kept).
- [x] Laravel server restarted with the new limits (the owner stopped the old one; later all servers were stopped and started fresh at the owner's request).

**Library screens (2026-12-13, frontend only; plans approved):**

- [x] Stitch prompts written for the list and the form (the first form design was one narrow centred card and was redone to the app's form layout).
- [x] The two section cards on the form made the same height (owner's screenshot); compiles.
- [x] The list's Image type removed, tagline shown instead of client, tags dropped, to match the form's fields (owner).

- [x] `/library` built from the Stitch design with 14 sample works; compiles (throwaway build); `home.test.js` link list updated, not run; committed and pushed.
- [x] Add and edit page (`/library/new`, `/library/<id>/edit`) built from the second Stitch design, five fields; list trimmed to match; compiles; no tests; committed and pushed.
- [x] Detail page (`/library/<id>`) built from the third Stitch design: likes, comments, replies, share, more work; compiles; no tests; committed and pushed.
- [x] Share pop-up with six options (owner's screenshot); no new package; compiles; committed and pushed.
- [x] WhatsApp put in place of Threads (owner).
- [x] A "Compose" button with no sample comments was tried and **reverted** at the owner's word; the comment box is always open and the sample comments stay.
- [x] List cards open the work on a click anywhere; both "View" buttons removed (owner); compiles; committed and pushed.
- [x] Fixed: the card's click area covered the three-dot button (owner's report). The button now has a small bordered square (owner). Committed and pushed.
- [ ] Owner's browser check of the detail page.
- [ ] Owner's browser check (dark and light, filters, search, sort, Load more, featuring, delete; add a logo and an MP4, refused files, edit and replace).
- [ ] Later, on the owner's say-so: mobile design, backend (video storage to be decided), a public view for clients.

**Global header redesign (2026-12-13, frontend only; plan approved):**

- [x] Header, account button and brand mark restyled; compiles (throwaway build); no tests; committed and pushed.
- [ ] Owner's browser check (light and dark, drawer below 1280px, below 640px, account menu and log out).

**Blog backend (2026-12-13, started at the owner's request; one layer at a time):**

- [x] `posts` table (14 columns, approved by the owner), migrated on `lancersky06`; checked with `php -l`, `pint`, `migrate --pretend` and `db:table`. Committed and pushed as `59bd2f4`.
- [x] Model `Post` and `User::posts()` (plan approved; checked with `php -l`, `pint` and `model:show`; no tests). Committed and pushed.
- [x] Validation (`StorePostRequest`, `UpdatePostRequest`) and `PostController` (plan approved; `php -l`, `pint` and a throwaway in-memory check; no test files). Committed and pushed.
- [x] `PostResource` and five `api/posts` routes (plan approved; `php -l`, `pint`, `route:list` and a throwaway HTTP check; no test files; existing suite not run). Committed and pushed.
- [x] Cover image upload (`PostCoverService`, `GET api/posts/{id}/cover`) and the three screens connected (`stores/posts.js`, router guard, loading and error states); the Blog's sample posts and seven cover pictures removed (plan approved; owner chose Blog-only removal and cover upload). Checked with `pint`, a throwaway in-memory run with a fake disk, and a throwaway build. No test files; suites not run; Committed and pushed as `84499d5`.
- [x] Owner's browser check of the Blog pages: fine (2026-12-13).
- [x] Nine sample posts seeded into `lancersky06` with `PostSeeder` (owner's request; tried on a throwaway database first). Committed and pushed.
- [ ] Remove the seeded posts when the owner asks (ids in `storage/app/private/seeded-posts.json`).
- [ ] Later: Blog mobile design.

**Blog backend testing (done 2026-12-13, owner's request):**

- [x] `tests/Feature/PostTest.php` added; passed on in-memory SQLite and, before the fixes, on PostgreSQL (46 of 46). Full PHP suite after the fixes: 192 passed.
- [x] Real HTTP run on four servers against the throwaway database `lancersky06_posttest` with separate storage (login, CSRF, uploads, simultaneous requests); `lancersky06` was not written to.
- [x] Fixed: cover files left behind by simultaneous saves; text after a NUL character silently lost. HTTP run repeated: no failures.
- [x] NUL characters removed app-wide (`RemoveNulCharacters`, owner's request); `tests/Feature/NulCharacterTest.php`; PHP suite 196 passed. Committed and pushed.
- [ ] Decide: an upload over `post_max_size` (8 MB) answers with a raw PHP warning (set `display_errors` off when hosting).
- [x] `lancersky06_posttest` dropped (owner's say-so, 2026-12-13).
- JavaScript tests not run. Committed and pushed.

**State on 2026-12-13 after the Blog (history):** the Blog is built end to end; the latest step (covers and connected screens) is committed and pushed (`84499d5`). Dev servers are running (Laravel 8000, Vite 5173).

Waiting on the owner:

- Next feature: Blog mobile design or Library.
- Whether to keep the Draft / Published switch on the write page (the two bottom buttons already set the status).

**Blog list page (2026-12-12, owner's request; desktop, frontend only; plan approved):**

- [x] `/blog` built from the Stitch design with sample posts; compiles; not seen in a browser; no tests (`home.test.js` link list edited, not run). Not committed.
- [ ] Owner's browser check (light and dark).
- [x] Write and edit page (`/blog/new`, `/blog/<id>/edit`) built from the Stitch layout in the app's theme, with `markdown-it` (2026-12-12; plan approved). Posts are in memory only. Compiles; not seen in a browser; not committed.
- [x] Reading page (`/blog/<id>`) built from the Stitch design (2026-12-12; plan approved). Compiles; not seen in a browser; not committed.
- [ ] Later, on the owner's say-so: mobile design. (The backend was built on 2026-12-13, see above.)

**Clients backend testing (done 2026-12-12, owner's request):**

- [x] `tests/Feature/LeadTest.php` (47 tests) added; passes on in-memory SQLite and on PostgreSQL. Full PHP suite: 144 passed.
- [x] Real HTTP run against the throwaway database `lancersky06_leadtest` (login, CSRF, whole lead lifecycle, 20 simultaneous saves): 28 of 29 checks passed. `lancersky06` was not written to.
- [x] Fixed (2026-12-12): a follow-up date in year 0000 gave a server error (500); add and edit now refuse dates before 2000. A test case was added; the lead tests pass (48) after the fix.
- [ ] Decide: (the NUL problem was fixed on 2026-12-13) two simultaneous "Mark done" requests can write two timeline entries; "today" for follow-ups is UTC, not India's date; the newest lead's `LD` number is reused after it is deleted.
- [x] `lancersky06_leadtest` dropped (owner's say-so, 2026-12-12).
- [ ] Screens with the backend in a browser (not part of this run); JS tests not run.

**Seeded leads (2026-12-11, owner's request; plan approved):**

- [x] `LeadSeeder` written, tried on a throwaway database, then run on `lancersky06`: 12 invented leads with notes and timeline. Committed since (`7ebdc27`).
- [ ] Remove the seeded leads when the owner asks (ids in `storage/app/private/seeded-leads.json`).

**Home layout fix (2026-12-11, owner's report):**

- [x] With no leads, the pipeline's empty state spilled over the cards below, because the card was forced to the height of the short "Follow up next" column. The height now matches only when there are three follow-ups (`HomeView.vue`). Compiles; not seen in a browser; not committed.
- [ ] Owner's check.

**State on 2026-12-11 (history):** Clients is built end to end (three screens, database, API) and the sample leads are gone. Committed and pushed up to `e7fac2d` (backend and routes); **connecting the screens is not committed yet.** Dev servers are running (Laravel 8000, Vite 5173).

Waiting on the owner:

- Browser check of the connected Clients pages (see below).
- Next feature: Home's inert lead buttons, permanent lead tests, or Library.

**Leads database (2026-12-11, owner's request; built, migrated on `lancersky06`, committed and pushed as `4b9ec76` and `184bb68`):**

- [x] `leads` table (24 columns).
- [x] `lead_notes` and `lead_activities` tables.
- [x] Models `Lead`, `LeadNote`, `LeadActivity` and `User::leads()` (plan approved; checked with `php -l`, `model:show` and `pint`; no tests). Committed and pushed as `97edad2`.
- [x] Controllers and validation (plan approved; `php -l`, `pint` and class loading only; behaviour not tested). Committed and pushed as `fdaecc8`.
- [x] Routes and API resources (plan approved; checked with `route:list` and `pint`). Committed and pushed as `e7fac2d`.
- [x] API checked on a throwaway in-memory database (28 checks passed).
- [x] Clients list, form and case file, Home's lead sections and the Services composer connected; sample leads deleted (plan approved). Compiles; not seen in a browser; not committed. `tests/js/home.test.js` updated, JS tests not run.
- [ ] Owner's browser check: add a lead, reload, edit, note, follow-up, delete.
- [x] Home's "Open board" opens the Clients page on the board view (`/leads?view=board`, 2026-12-11; `home.test.js` updated, not run; not committed).
- [x] Home's "Add lead" opens the form; pipeline cards and the follow-up "Open" buttons open the lead's case file; "+N more" opens the board filtered to that stage (2026-12-11; test updated, not run; not committed).
- [ ] Home's "Browse leads", "Explore directory" and "View Full History" still do nothing.
- [ ] Permanent tests for leads, if the owner wants them.

**Clients page (`/leads`, owner's request 2026-12-11, frontend only; plan approved):**

- [x] The register from `C:\LancerSky_Frontend` re-written here: table with side panel, board, filters, follow-up dialog; first on sample data (connected to the server later the same day). `tests/js/home.test.js` was updated for the new header link. Committed as `79f1a0a`.
- [x] No lead selected when the page opens; the side card shows a centred "No record selected".
- [x] The side card fills the screen under the header with equal gaps above and below, with no scrolling inside (checked in Chrome; the owner confirmed it is fixed).
- [x] Table Actions: the eye button became a folder button that opens the case file, like "Open case file".
- [x] Board: names are clickable (blue on hover, no underline) and open the case file.
- [x] Board: three cards fit in a column; with more, the whole board scrolls and the column headings stay.
- [x] Add and edit form (`/leads/new`, `/leads/<id>/edit`, owner's request; plan approved): Add lead and Edit lead are enabled; Edit opens filled. Compiles; not seen in a browser; no tests. Committed and pushed as `0ab8666`.
- [x] After Update lead record, the Clients page opens with that lead still selected.
- [x] Clicking the selected row again deselects it.
- [x] The Clients page and its changes were committed and pushed (`79f1a0a`, then `0ab8666`).
- [x] Case file page (`/leads/<id>`, owner's request; plan approved): opened from "Open case file", the folder icon and the board names. Then, at the owner's requests, the photo and map became a plain Address card and Edit lead and Delete lead moved to the first card. Committed as `ef348ad`.
- [x] The leads backend (see "Leads database" above). The owner's one browser check of the connected pages covers the board, form and case file.

**Library page (owner, 2026-12-11; recorded only, not planned or started):**

- [x] A Library page showing the work the owner creates or edits as a freelancer. Its screens were built on 2026-12-13, frontend only (see "Library screens" above); the backend is not started.

**State on 2026-12-09 (end of day):** authentication, the profile, **experiences** and **services** (database, backend, API and screens) are built; Profile shows the 3 chosen experiences; backlinks go to the previous page. The app shell and Home are built (partly sample data); Browse is frontend only. Committed and pushed up to `07037aa` (the 3 chosen experiences, the backlinks, the test fixes and the services table), then the Services backend (Steps 1 to 7) was committed and pushed as `9067ab2`. **The owner checked the Services pages, the Profile cards and the backlinks in the browser and said they are fine (2026-12-09).** Dev servers are running (Laravel 8000, Vite 5174).

**Services screens (2026-12-09; built as frontend only, connected to the server in the backend steps below; not yet seen in a browser by the owner as a whole):**

- [x] **Services list** (`/services`, `views/ServicesView.vue`), brought over from `C:\LancerSky_Frontend` and redesigned at the owner's requests: header card; numbered cards whose top and bottom bands were shortened, with **one middle section** (a three-line `description` and 4 to 5 `points`; the older problem, deliverable and hook columns no longer show there); the pitch word count and "Copied N times" in the bottom band; service names styled as links like the Experience list; the **Pitch composer** on the right (lead, proposition, live message, Copy complete pitch, Open in WhatsApp). The "Catalogue rules" card was removed. "Add service" and "Edit" open the service form (they were disabled until it was built). Delete asks first.
- [x] **Service detail** (`/services/:id`, `views/ServiceDetailView.vue`), our own design (the reference has none): one screen tall from desktop width; left card with number, tags, title, explanation, points, "What you deliver" (full width) and the hook; right blue panel with the **pitch message**, its figures (words, characters, times copied) and Copy pitch. Controls: Copy pitch and Delete service only. An unknown id returns to the list. Business problem was removed from this page (it still feeds "Copy proposition").
- [x] **Service form** (`/services/new` and `/services/:id/edit`, `views/ServiceFormView.vue`, 2026-12-09, not committed, not seen in a browser), re-written from `C:\LancerSky_Frontend`'s service editor: eight fields (title, summary, tags, **description**, **key points** (4 to 6 lines, at least 4 required), deliverable, hook, pitch; the Business problem field was removed at the owner's request, as it is gone from the list and detail pages), a live outreach preview (WhatsApp or plain email, filled from a sample lead, Copy to clipboard), a sticky bottom bar (Unsaved changes, Cancel, Save service); Save goes to the service's detail page. "Add service", "Add first service" and each card's "Edit" are enabled; the detail page has an "Edit service" button. `description` and `points` are fields the reference form did not have. No leave-page dialog and no Revert (as on the Experience form). Compiles; frontend only.
- [x] **Static "Preview" buttons (2026-12-09, owner's request):** one after "Copy proposition" on each list card and one after "Edit service" on the detail page. They do nothing yet (static); what a preview shows is not decided.
- [x] **Data and parts:** `stores/services.js` (Pinia; was in memory, **connected to the server in Step 5, 2026-12-09**), `sampleServices` and a WhatsApp number on two sample leads in `data/sample.js`, `components/services/pitch.js` (`fillPitch`), `whatsappHref` in `utils/format.js`, `services` and `service-detail` routes, the Services nav link.
- [x] **Light theme (all pages):** body text is weight 500 and not thinned by antialiasing (`resources/css/app.css`); dark theme untouched. Text sizes (13px and 12px) were not changed.
- [x] Tried and **reverted** at the owner's word: an "Attach to composer" button and highlight on the list cards.
- [ ] Open: what the Preview button should show; owner's visual check of the three pages (light and dark, narrow widths); read and wording check of the `description` and `points` text Claude drafted; whether the detail page's footer position (below the screen, as on Browse) is right.

**Services table (2026-12-09, owner's request: database only):**

- [x] Table `services` built and migrated on `lancersky06` (12 fields, 13 columns with both timestamps; see `ARCHITECTURE.md`). Checked with `db:table`.
- Services backend plan approved (2026-12-09), 7 steps, pause after each (owner: no limit on the number of services):
  - [x] Step 1: model `Service` and `User::services()` (2026-12-09; checked with tinker: `user_id` and `uses` ignored by mass assignment, `tags` cast to an array).
  - [x] Step 2: `StoreServiceRequest`, `UpdateServiceRequest`, `ServiceCatalogue`, `ServiceResource`, `ServiceController` (2026-12-09; no routes yet; checked with a one-off script on throwaway in-memory SQLite: validation, create, atomic copy count, update keeps the count, delete).
  - [x] Step 3: six routes in `routes/web.php` (2026-12-09): `GET` and `POST api/services`, `GET`, `PUT` and `DELETE api/services/{service}`, `POST api/services/{service}/use`; inside the `auth` group, before the catch-all, ids digits only (checked with `route:list`; not called yet).
  - [x] Step 4: API checked by hand (2026-12-09): 21 real requests through Laravel's HTTP kernel on throwaway in-memory SQLite, never `lancersky06`: 401 for guests; create 201; list only the own rows; show, change, delete, and the copy count (2 after two copies); 404 for a stranger's id and a missing or non-numeric id (also when the body is invalid); 422 for too few points, too many tags, a long title and an empty body; blank rows dropped; `uses` and `user_id` in the body ignored. No test files.
  - [x] Step 5: List, Detail and Form connected (2026-12-09; throwaway build compiles; **not seen in a browser**, not committed): `stores/services.js` rewritten over the API, `knownService` guard loads it, loading and error states on the list, awaited Delete, Save and copy count with toasts, server field errors on the form. An edit address opened while the services cannot be loaded goes to the list, so the form can never save a new service by mistake. `sampleServices()` is unused and left in place (deleting it needs the owner's say-so).
  - [x] Step 6, written (2026-12-09): `database/seeders/ServiceSeeder.php` and `database/seeders/data/services.json` (the 3 sample services without `problem`, with their copy counts 14, 22 and 9); same validation and handler as the app; refuses a second run; records its ids in `seeded-services.json` on the private disk. Checked on throwaway in-memory SQLite with a fake disk (3 created, counts kept, second run refused). **Run on `lancersky06` with the owner's approval (2026-12-09): 3 services, ids 1 to 3, counts 14, 22 and 9.**
  - [ ] Remove the seeded services when the owner asks (ids in `storage/app/private/seeded-services.json`).
  - [x] Step 7: tests written and run (2026-12-09, owner's request): `tests/Feature/ServiceTest.php` (14 tests: guests refused, own rows only and oldest first, create, empty deliverable and hook, blank rows dropped, 15 rule cases, boundary sizes, read/change/delete, update checked like create, another user's id is 404 for every action even with an invalid body, bad ids, exactly +1 per copy, `uses` and `user_id` ignored from the body, cascade on user delete) and `tests/js/services.test.js` (13 tests: store load, string ids, error and offline handling, save in place, field errors, remove, server-side copy count, account change, and the router guard for a known, unknown and unloadable id). **Results: PHP suite 97 passed (569 assertions); JS suite 40 passed in 6 files; pint passes on the new and Services files.** `ProfileController.php` fails `pint --test` already without today's changes (older style issues; left alone).
  - [x] Owner's browser check of the three pages: checked and fine (owner, 2026-12-09).

**Backlinks go to the previous page (2026-12-09, owner's request; frontend only, compiles, not seen in a browser, not committed):**

- [x] `composables/useGoBack.js` and `components/ui/BackLink.vue`: the top backlink on Experience, Experience detail and form, Service detail and form names the page you came from (`meta.label` on each route) and goes back to it; a page opened directly uses its old fixed target. Cancel on the two forms and on Edit profile does the same. After Save or Delete the page is replaced in history (`router.replace`), so Back skips a form just saved or an entry just deleted.
- [x] Owner's browser check of the backlinks and Cancel buttons: checked and fine (owner, 2026-12-09).
- [x] The three failing JS tests were fixed at the owner's request (2026-12-09): `profile.test.js` now mocks `/api/experiences` and expects "No primary experience selected yet." with no button; `home.test.js` lists the Services link. JS suite: 27 pass.

**Profile shows the 3 chosen experiences (2026-12-09, migration run on `lancersky06` with the owner's approval; not seen in a browser by Claude; not committed):**

- [x] Backend: migration `add_profile_position_to_experiences_table`, `ExperienceService::showOnProfile`, `shown_experiences` rules in `UpdateProfileRequest`, `ProfileController@update`, `profile_position` in `ExperienceResource`.
- [x] Frontend: Edit profile section 04 lists the real experiences and saves the choice; Profile's Experience card shows them as a 3-column grid with "See all", or only a centred message (no button) when none is chosen.
- [x] Migration run on `lancersky06` (owner's approval). The first Save failed with "something is wrong" because the column did not exist yet; this was the cause (read from the Laravel log).
- [x] Owner's browser check of picking 3, saving, the Profile cards, "See all" and the empty message: checked and fine (owner, 2026-12-09). No new backend tests (owner's rule).

**Pending (2026-12-04):**

- [ ] **Owner's review of the experience screens** (on their own account).
- [x] Fix 1 (2026-12-09, not committed): the bar above Save lists only server messages no field shows itself (`hasOwnField` in `utils/experienceSaving.js`).
- [x] Fix 2 (2026-12-09, not committed): friendlier server messages (`messages()` and new `attributes()` in `StoreExperienceRequest`; the 409 reworded in `ExperienceService`).
- [x] Fix 3 (2026-12-09, not committed): the edit page corrects an old title in its address like the detail page; its reset now watches the id, not the whole address.
- [x] Fix 4 (2026-12-09, not committed): `experience-new` has a route guard (`roomForAnother`) that sends 15 entries back to the list; "+ Add blank entry" is hidden at the limit.

The four fixes are done but **not yet seen in a browser**; waiting for the owner's check.

**Next: the owner tests the final state in the browser** (owner, 2026-12-04, on returning home). To start: `php artisan serve` and `npm run dev` (`public/hot` is left over, so without Vite the page loads blank).

**To test:** add one of each type and each freelance layout; add, replace, remove pictures and change only a caption; edit; delete; leave a required field empty; look at the six seeded entries.

**Waiting on the owner:** the browser test; deleting `experienceSamples.js`; whether to write permanent experience tests; the browser check of the 3 on Profile and of the new backlinks; the next feature.

- [x] Storage decided and the tables built: `experiences` and `experience_images` (2026-12-04).
- [x] Address: id and name; only the id finds the row (2026-12-04).
- [x] Backend Step 1 of 7: models, enums and `User::experiences()` (2026-12-04).
- [x] Step 2: controller, service and resource, no routes (2026-12-04).
- [x] Step 3: validation rules per type; tag cap 30 (2026-12-04).
- [x] Step 4: API routes (2026-12-04). The PHP suite was run after Step 5 (owner): 83 passed; it has no experience tests.
- [x] Step 5: picture upload and private serving (2026-12-04).
- [x] Step 6: screens connected to the API (2026-12-04; built, not checked in a browser). The 3 on Profile: later.
- [ ] Owner: check add, edit, pictures and delete for every type in the browser.
- [ ] Owner's say-so to delete `resources/js/data/experienceSamples.js` (no longer imported).
- [x] Step 7: six invented entries and seven random photos seeded into the owner's account (2026-12-04, `ExperienceSeeder`).
- [ ] Remove the seeded entries when the owner asks (ids in `storage/app/private/seeded-experiences.json`).
- [ ] PHP has no certificate bundle (`curl.cainfo` is empty in `C:\php\php.ini`), so PHP HTTPS requests fail; set one before any feature needs them.
- [x] Required fields decided and built in the forms.
- [x] About: 2,000 characters.
- [x] Archived projects can have an End date.
- [x] Limit of 15 experiences stays.
- [x] Pictures are owner only for now (public later, if needed).
- [x] With the backend: cap the number of tags on the server (30, 2026-12-04).
- [x] Owner: check Save and its messages on each form type, and the Archived end date, in the browser. Checked by the owner (2026-12-04).

- [x] Owner: check the Internship form and the selector in the browser (switching keeps values, certificate pick and remove, locked selector on the edit page). Checked by the owner (2026-12-04).
- [x] Owner: check the Job form, the shorter header and both bottom bars in the browser (dark, light, narrow). Checked by the owner (2026-12-04).
- [x] Video editing goes with Logo and Thumbnail (owner, 2026-12-04).
- [x] Job proof link and certificate: no longer an open point; the new Job detail page shows only what the Job form asks for (2026-12-04).
- [x] About length: 2,000 characters (owner, 2026-12-04).

- [ ] Owner: answer the three open questions in `PROJECT.md` (public posts, client logins, lead list or publishing first).
- [x] Owner: choose the design for the signed-in pages (`LancerSky_Frontend`, 2026-12-01).
- [ ] Owner: check the last header and scrollbar changes in the browser (not tested).
- [ ] Owner: check Browse in the browser, especially its height at about 1366 x 768 and when the window is narrowed (not tested).
- [x] Owner: say what Blog and Library mean (both given and their screens built).
- [ ] Owner: check the profile flow in the browser (save, photo upload and removal, scroll position on Cancel and Save).
- [ ] Owner: the saved profile row holds old sample facts (territory, stack, billing, response, work type) that the owner says they did not type; cause not found. Clear them on Edit profile, or approve clearing the columns.
- [ ] Decide whether the Portfolio link is required (the form marks it so, the server does not).
- [ ] Owner's say-so needed before removing the test accounts a@, b@, c@ and d@example.com from `lancersky06_test`, or dropping that database.

## Next

- [x] Notifications: decided on a bell dropdown (2026-12-16); built for likes. A "See all" page may come later.
- [x] Experience detail page (`experience/:slug`), frontend only with sample data (2026-12-03; not checked in the browser).
- [x] Review of the first detail page: replaced by the six new layouts (2026-12-04); their browser check is listed below.
- [x] Picture fields on the forms: certificate, screenshots and gallery exist on the types that use them (2026-12-04; nothing is stored).
- [ ] Decide whether "Delete entry" stays on the view-only detail page ("Add in edit" is gone).
- [x] Experience list page (`/experience`), frontend only with sample data (2026-12-03; not checked in the browser).
- [x] Owner: compare `/experience` with the source page in the browser. Checked by the owner (2026-12-04).
- [x] Add experience page (`/experience/new`), frontend only, Save does nothing (2026-12-03; not checked in the browser).
- [x] Edit experience page, one static sample address (2026-12-03; not checked in the browser).
- [x] With the experiences backend: the detail and edit pages read real entries (2026-12-04).
- [x] Experience fields decided: the four forms (2026-12-04); how they are stored is listed above.

**Experience types (2026-12-04, owner chooses when):**

- [x] Create/Edit: the Job form, with the selector shown but not working.
- [x] Make the type selector work, keep typed values per type, lock the type on Edit (2026-12-04; not checked in the browser).
- [x] Create/Edit: the Internship form (2026-12-04; not checked in the browser).
- [x] Create/Edit: the Projects form (2026-12-04; the owner said it needs no changes).
- [x] Create/Edit: the three Freelance forms with their sub-selector (2026-12-04; not checked in the browser by Claude).
- [ ] Decide the "Client link" field: keep, rename to "Client or work link", or drop it on Frontend & Website, which also has a live page URL.
- [x] Owner: confirm the dates and removed fields are right on every form (the owner mentioned mismatching screens). Checked by the owner (2026-12-04).
- [x] Detail pages for each type from the Stitch designs, with filled Edit forms (2026-12-04; not checked in the browser by Claude).
- [x] Owner: check the list, the six detail pages and the six edit pages in the browser (dark, light, narrow). Checked by the owner (2026-12-04).
- [x] Archived projects can take an End date (2026-12-04). One left empty still shows "Present".
- [x] Refuse an end date before the start; fill a shipped project's end date on the server (2026-12-04).
- [x] Connect Profile and Edit profile section 04 to experiences (2026-12-09; the old field names were replaced by `organisation`, `period` and `typeLabel` from `utils/experience.js`).
- [x] Experiences backend: tables, models, API, private images, sample data replaced (2026-12-04; scoped lookups instead of a Policy).

**Private year (see `PROJECT.md`). Order proposed by Claude, not yet confirmed** (step 1, owner-only sign-in, is done):

- [ ] 2. Personal leads: add, edit, list, filter, status, notes, follow-up date.
- [ ] 3. Google map with the owner's own markers. **On hold until the owner has a payment card** (owner, 2026-12-02): until then map work happens in the Google Maps app and Browse stays static.
- [ ] 4. Hosting and backups, for daily use.
- [ ] 5. Clients, projects and work tracking.
- [ ] 6. Blog and portfolio publishing.

The lead, slot, moderation, seeding, beta and launch tasks further down belong to the commercial launch; deferring them is proposed, not yet confirmed.

**Screens and backend still to build (design in `ARCHITECTURE.md` and `DECISIONS.md`):**

- [ ] Decide which future pages are public (Terms, Privacy, business removal request) before building them.
- [x] App shell and Home page, sample data (2026-12-01). The new design uses a drawer on small screens instead of a bottom bar.
- [x] Browse page, sample data, map as a placeholder (2026-12-02, frontend only; not yet checked by the owner in the browser).
- [ ] Browse: connect the Google map and build its backend. **Waiting for the owner's payment card** (Google chosen 2026-12-02; see `DECISIONS.md`).
- [ ] Owner: get a payment card for a Google Maps billing account; meanwhile use the Google Maps app for all map work.
- [ ] Replace the sample data on Home with real data (needs the leads and profile backend).
- [x] Profile backend: profile and profile photo (2026-12-02).
- [x] Experiences backend (at most 15, private images) (2026-12-04).
- [x] Experience screens: list, add and sample edit (2026-12-03, frontend only).
- [x] Make the Experience screens work (create, edit, delete) (2026-12-04; owner's browser test pending).
- [x] Save which 3 experiences Profile shows: built 2026-12-09 as `experiences.profile_position` (see above).
- [x] Profile page (`/profile`) and Edit profile page (`/profile/edit`), connected to the database (2026-12-02). Data & backup and Privacy policy are inert until their pages exist; Share copies a summary.

**Left for later around authentication** (not blocking):

- [ ] A phone and narrow-tablet layout for the sign-in screens (below 1024px they still scroll).
- [ ] Terms of Service and Privacy Policy pages (plain text on the sign-in screens for now).
- [ ] Before hosting: production email, a limited database user and a replacement for the removed `/up` health check.

**Profile, later:**

- [ ] Real Stats counts on Profile: Running and Completed are real since 2026-12-15; Clients (won leads) and Connections still show 00.
- [x] Actions behind "Edit experience" and "Add experience" (they open the Experience screens, 2026-12-03).
- [x] Save which 3 experiences Profile shows (2026-12-09).
- [x] "See all" on Profile's Experience card (2026-12-09; shown only when at least one is chosen).
- [x] Profile image upload, replace and remove (2026-12-02).
- [ ] Images or video as proof of work.
- [ ] Delete experience and profile picture files when an account is deleted (the database cascade does not remove files).
- [ ] Hosting must provide PHP `gd` and `exif` and allow a 256M memory limit for image uploads.
- [ ] Older Experiences weak spots, partly handled by the new backend (uploads are redrawn, broken images refused, size messages given). Still open: no rate limit on the experience endpoints; the 15 limit is enforced only in Laravel; text with a NUL character not checked.

**Account safety and open choices:**

- [ ] Owner: use a strong private account password.
- [ ] Owner: protect the email account with two-step verification (a mailed code can sign in).
- [ ] Owner: decide whether to keep "Free to use", "Built for Indian freelancers", "Report a lead" and "Remove my business".
- [ ] Owner: confirm versions for Projects, Services and Notifications, and define Browse and Clients.

**Suggested order for the rest of v1.0** (the owner decides the order; each step follows the Learning Rules in `CLAUDE.md`):

- [ ] Database migrations (leads, saved_leads, lead_slots, lead_reports, contact_log). See `ARCHITECTURE.md`.
- [ ] Switch the password reset mail from Gmail SMTP to SendGrid for production.
- [ ] Lead API: list, search and filters, detail with contact fields locked.
- [ ] Slot booking (3 per lead, 5 per freelancer, atomic) and the daily 14-day expiry job.
- [ ] My Leads: save, status and notes.
- [ ] Profile page: decide the edit flow, replace or remove the sample stats before real users see the page, and make "Contact support" and "Report an issue" real once a support channel exists.
- [ ] App shell: nested routes, real nav links, real destinations for Experience, My Leads and Settings.
- [ ] Vue app beyond the auth screens: dashboard, lead feed, lead detail, My Leads.
- [ ] Lead submission, moderation, reports and the admin panel.
- [ ] Seed curated leads (aim for 200 to 500 for the DNH area).
- [ ] Private beta with 20 to 30 freelancers; fix issues.
- [ ] Public launch. Before it: privacy policy, terms of service, a removal path for listed businesses, and a check of SendGrid pricing.
- [ ] Finalize branding (domain and logo).

## Blocked

- Browse backend and the Google map inside LancerSky: blocked until the owner has a payment card for a Google billing account (owner, 2026-12-02). Browse stays static (no data, map placeholder). Other features go ahead without needing a map in the app.
- Hosting and Nginx: deferred by the owner. Needed before deployment, not before development.
- Domain name: not chosen (check `lancersky.in` and `lancersky.com`).

## Completed

### App shell and Home, frontend only (2026-12-01)

- `AppLayout.vue` with the header (drawer, account menu, theme switch) and footer.
- The full Home page with sample data; sign-out moved to the account menu.
- Links to unbuilt pages do nothing.
- Interface fixes: no overflow or bounce on desktop sign-in screens, no bounce past the footer, equal-width nav links, buttons flush right in the header, no page scrollbars.

### Authentication (done 2026-12-01)

- Backend: password sign-in, no sign-up, reset by emailed code, sign-out, `me`, rate limits and `php artisan user:password`.
- "Remember me" for 30 days, ended by sign-out or a password reset.
- Five screens at `/login`, connected to the backend, with light and dark themes.
- Only `/login` is public; every other page needs authentication.
- Desktop: the card is centred, one size on all five screens, and never scrolls; the "LS" watermark was removed.
- Real email through Gmail SMTP.

### Log
- 2026-12-09: Home: the "Open week planner" button removed and the Pipeline card made as tall as Follow up next from the `xl` width (its board scrolls inside if needed), at the owner's request. Frontend only; compiles; not seen in a browser; not committed.
- 2026-12-09: Services backend built end to end in 7 approved steps, pausing after each (owner: no limit on the number of services). Model and `User::services()`; two Form Requests, `ServiceCatalogue`, `ServiceResource`, `ServiceController`; six routes; the API called by hand on throwaway SQLite (21 requests); the three pages connected through a rewritten `stores/services.js` and an async `knownService` guard; `ServiceSeeder` run on `lancersky06` (3 services, ids 1 to 3); then tests: PHP suite 97 passed, JS suite 40 passed. Not committed. Not seen in a browser.
- 2026-12-09: `services` table created and migrated on `lancersky06` (owner confirmed the 12 fields; no `problem`, no `position`); committed and pushed (`07037aa`).
- 2026-12-09: Three failing JS tests fixed at the owner's request after Claude ran the suite unasked (against the owner's rule): `profile.test.js` (mock for `/api/experiences`, new empty message, no button) and `home.test.js` (the Services link).
- 2026-12-09: Backlinks and Cancel buttons made relative (owner's request): `useGoBack`, `BackLink`, `meta.label` on the routes, `router.replace` after Save and Delete. Frontend only; committed and pushed.
- 2026-12-09: Profile shows the 3 chosen experiences (owner's plan): `experiences.profile_position` migrated on `lancersky06` after a first Save failed because the column did not exist yet; `ExperienceService::showOnProfile`; `shown_experiences[]` on `POST /api/profile`; Edit profile section 04 lists real experiences; Profile's Experience card is a 3-column grid with "See all" or a centred "No primary experience selected yet." with no button. Committed and pushed (`fe799cf`).
- 2026-12-04: Claude tested the experience pages in Chrome (owner's request) on a throwaway copy of the app (own SQLite database and file folder; the real account was signed out and its data unchanged). All six layouts: view, add, edit round trip, picture replace, remove and caption change, validation, rename and addresses, delete, the limit of 15, light theme and a 500px window passed with no console errors. Four small issues found (listed above). Not covered: print, drag-and-drop, a real phone, a dropped connection. No permanent tests; no code changed.
- 2026-12-04: Experiences backend built in 7 approved steps (database, models, controller and service, validation, API, pictures, screens, seed), pausing after each. PHP suite passed (83) after Step 5; no experience test files; screens built but not seen in a browser by Claude. Docs brought up to date at the owner's request and dev servers stopped. Then committed and pushed at the owner's request.
- 2026-12-04: Migrations for `experiences` and `experience_images` written and run on `lancersky06` (approved plan, database only); checked with `php -l`, `migrate --pretend` and `db:table`; no tests; not committed.
- 2026-12-04: The owner checked all the experience screens in the browser and declared the next step: the backend for all the Experience pages.
- 2026-12-04: Docs brought up to date and stale text corrected (owner's request): old experience endpoints, rules and table marked as outdated; router, tests, sample data file and limits corrected. `PHASES.md` and `CLAUDE.md` untouched.
- 2026-12-04: Required fields on the forms (approved plan): new `utils/experienceValidation.js`; Save shows what is missing and stores nothing. About raised to 2,000 characters; End date open for Archived projects. Components compile, a throwaway build succeeded and the six samples pass the rules; no tests; not seen in a browser by Claude (the owner checked the screens later); committed and pushed.
- 2026-12-04: Review of whether the list and detail pages are backed by the forms (owner's request): every shown fact comes from a field or is worked out from one, and every field is shown somewhere (checked by reading the code and the sample data, not in a browser). Six gaps were found and handled: a gallery caption without a picture is now shown; "Live build" only with a live URL; a hint under End date, and the career timeline's month became a full date; the End date picker starts at the Start date; a project's End date is locked unless Live / Shipped; Profile is left unconnected until the backend. No tests; committed and pushed.
- 2026-12-04: Six experience detail views built end to end (approved plan), frontend only: new `components/experience/detail/`, `data/experienceSamples.js`, `data/experienceOptions.js`, `utils/experience.js`; list, router and edit mode updated; old sample entries removed. Components compile, a throwaway production build succeeded and the sample data was checked against the form limits; no tests; committed and pushed.
- 2026-12-04: "02 Description" (200 characters) added to every experience form; later cards renumbered. Committed and pushed.
- 2026-12-04: Owner's changes after the Freelance forms: Service type made a dropdown with every combination; Engagement and Status removed from all Freelance forms; on all four forms "Start month" became "Start date", "End month" was removed, "Ongoing / Present" was removed, then "Expected close date" was added and renamed "End date". Committed and pushed.
- 2026-12-04: Three Freelance forms built (approved plan), frontend only: new `FreelanceFields.vue` and `freelanceForm.js`; `ImageAttach.vue` and `ExperienceFormView.vue` changed. Components compile; no tests; committed and pushed.
- 2026-12-04: Projects form built (approved plan), frontend only: new `ProjectFields.vue`, `projectsForm.js` and `ImageAttach.vue` (also used by the Internship certificate). The owner said the screen needs no changes. Components compile; no tests; committed and pushed.
- 2026-12-04: Internship form review changes (owner): "Mentor" replaced by "Department / team" (Claude's choice of replacement); project tags renamed "Tech stack & tool tags" with no limit on the number; a GitHub repo or live site URL added to each project, below the tags. Committed and pushed.
- 2026-12-04: Type selector made functional and the Internship form built (approved plan), frontend only: new `InternshipFields.vue` and `internshipForm.js`; `SegmentedControl` and `ExperienceFormView.vue` changed. Components compile; no tests; not seen in a browser by Claude; committed and pushed.
- 2026-12-04: Docs brought up to date at the owner's request (`PHASES.md` untouched). All the 2026-12-04 work below is frontend only (committed and pushed at the owner's request); components were checked to compile, no tests were run, and Claude has not seen the pages in a browser.
- 2026-12-04: Job form review changes: Status and Team size removed; section 02 rows are role name plus responsibility; skills moved above primary focus; section 04 renamed "Your best results" with plain labels; a one-line note under each section heading; heading card made shorter.
- 2026-12-04: Bottom bar of the experience form made like Edit profile's (full width, "Unsaved changes", Cancel, Save), Revert removed, then both pages' bars made shorter (`ProfileEditView.vue` changed too).
- 2026-12-04: Global header reduced from 64px to 52px (`AppHeader.vue`, `AppLayout.vue`, `app.css`, `BrowseView.vue`).
- 2026-12-04: Add/Edit experience rebuilt as the Job form (approved plan): new `components/experience/JobFields.vue`, `jobForm.js`, `components/ui/RepeatList.vue`; four icons added; live preview, proof link and certificate removed.
- 2026-12-04: Stitch designs for the four experience types received (six detail, six Add) in `temp/`, which `.gitignore` now ignores.
- 2026-12-04: "Projects" removed from the navigation (`components/shell/nav.js`); the Experience detail "Entry record" panel became an attachment checklist.
- 2026-12-03: Experience detail: added "About this experience" below the Screenshot and Certificate cards (no card, centred column, no length limit; sample text on entry 01 only). To be refined after the owner reviews it. Backend later: a long-text field and a way to write it in the form. Not committed.
- 2026-12-03: Screenshot card made read-only (owner: no editing on the Detail page): upload removed, "No image available" shown. Adding a screenshot belongs in the Add/Edit form (not built). Compiles; no tests; not committed.
- 2026-12-03: Experience detail: the Description card replaced by a Screenshot card (one PNG or JPG, 2 MB, preview only, not saved); right-column cards removed and Certificate moved under the record panel; proof link moved to the top card. Storing the screenshot is a backend task. Compiles; no tests; not checked in the browser; not committed.
- 2026-12-03: Experience detail page added from a Stitch design (owner's request), frontend only. New `views/ExperienceDetailView.vue`; slugs and a sample certificate in `data/sample.js`; route `experience-detail`; list titles and a "View" menu item link to it. Compiles; no tests; not checked in the browser; not committed.
- 2026-12-03: Experience list: Edit and Delete moved into a three-dot menu on each card (owner's request). Compiles; no tests; not committed.
- 2026-12-03: Edit experience page added at `/experience/e-commerce-ledger-payment-gateway/edit` (owner's request: static sample address), frontend only, same view as the add page. Save and Delete do nothing. Compiles; no tests run; not checked in the browser; not committed.
- 2026-12-03: Add experience page added at `/experience/new` (owner's request), frontend only. New: `views/ExperienceFormView.vue`, `formatBytes`. Add buttons link to it; Save does nothing. Compiles; no tests run; not checked in the browser; not committed.
- 2026-12-03: Experience list page added at `/experience` (owner's request), frontend only, sample data. New: `views/ExperienceView.vue`, `components/ui/ProgressBar.vue`, `sampleExperiences`; links from the account menu, Profile and Edit profile. Add, Edit and Delete are inert. Compiles; no tests run; not checked in the browser; not committed.
- 2026-12-03: Fixed (owner's bug report): the scroll position carried over from one page to the next. The router now opens a new page at the top and restores the position on going back; Cancel and Save on Edit profile go back to Profile when the owner came from there. JS tests pass (22); not checked in the browser; not committed.
- 2026-12-03: Bio limit raised from 1,000 to 100,000 characters (owner's request): `Profile::MAX_BIO`, `LIMITS.bio` and the one test value. No database change (`bio` is already `text`). Tests not run. Not committed.
- 2026-12-02: Edit profile is connected to the `profiles` table end to end (owner's request). Backend: `POST /api/profile` (create or update, multipart) with `UpdateProfileRequest` (rules from `Profile::rules()`), `GET /api/profile/photo` (owner only), `AvatarService` (GD redraw, private disk), `ProfileResource` now returns `photo_url` and always answers 200. Frontend: `stores/profile.js` `save()`; `ProfileEditView.vue` loads the real row, saves, shows server field errors, uploads or removes the photo; section 04 is empty (owner's choice); header, menu and Home use the real profile (`App.vue` loads it after sign-in); `sampleProfile` and `sampleExperiences` deleted. Checked without new test files: `php -l`, route list, a temp-folder build, one-off scripts on in-memory SQLite and a fake disk (resize, orientation, white background, fake image, limits, create, update, replace and remove photo, 404), the PHP suite (83) and the JS suite (22) both pass; two existing assertions were updated (`ProfileTest` expects `photo_url`; `home.test.js` uses the profile store). The dev database still has 0 profiles. Not committed. Open: owner checks the whole flow in the browser; Experience feature (table, page, the 3 shown); Portfolio link required or optional; photo files when a user is deleted; real Stats counts.

- 2026-12-02: Profile page, no-profile screen (owner's request): instead of one "No profile yet" box, the whole page shows with placeholders: `-` in the first card (name, location, chip, skills), a "No profile yet" note in the top strip, a centered "Nothing to show yet." in the Bio card and the Experience empty state; Stats stay 00 and Share is disabled. Frontend only (`ProfileView.vue`); the no-profile test in `tests/js/profile.test.js` was rewritten and passes. Not committed.
- 2026-12-02: The Profile page now reads the database (owner's request; Edit profile was not touched). Backend: `Profile` model (rules, casts, `belongsTo`), `User::profile()`, `ProfileResource`, `ProfileController@show`, `GET /api/profile`. Frontend: `stores/profile.js`; `ProfileView.vue` shows loading, failed, "No profile yet" and the real profile; Stats tiles show `00`; Experience shows its empty state; the sample experiences, "Sample" labels and `completedProjects` are gone; `UserAvatar` takes optional `name` and `photo`. The owner dropped the planned `profile:set` command (file deleted). Then asked for tests: `tests/Feature/ProfileTest.php` (9) on the in-memory SQLite test database and `tests/js/profile.test.js` (4); the whole PHP suite passes (83) and the JS tests pass. The first run caught a real bug: a missing profile was answered as `{"data": null}` while a real one is unwrapped, so the page would never have shown a real profile; it is now 204 No Content. The dev database has 1 user and 0 profiles, so the page shows "No profile yet" until Edit profile can save. Not committed. Open: owner checks the page in the browser; save from Edit profile (`PUT /api/profile`, Form Request, photo upload); make the header, menu and Home use the real profile; real Stats counts; Experience table and page.
- 2026-12-02: Backend: the `profiles` table is created and migrated on `lancersky06` (migration `2026_12_02_000001_create_profiles_table.php`; 18 columns; unique `user_id` foreign key to `users`, cascade on delete; skills in two jsonb columns, owner's choice). Table only, at the owner's request: no model, `hasOne` relation, route, API or tests yet. Not committed. Still open: `Profile` model and the `User` relation, the profile API, validating the limits (15 skills, 3 primary), the avatar upload, then connecting Edit profile and Profile to it.
- 2026-12-02: Profile screens ready (owner). Last changes, frontend only, not tested, not committed: Edit profile's "Second link (optional)" field removed; sections 02 and 03 swapped (02 Bio, 03 Skills with Primary skills); Primary skills wording shortened and its "up to 3" note removed; "My leads" removed from the avatar menu and drawer (`components/shell/nav.js`). Docs brought up to date (`ARCHITECTURE.md`, `PROJECT.md`, `MEMORY.md`, this file); `PHASES.md` untouched.
- 2026-12-02: Edit profile: section 02 now has "Primary skills" (owner's request): up to 3 of the added skills, chosen by clicking them, to show below the name on Profile. The first three skills added become primary on their own; a removed skill stops being primary; only added skills can be chosen. `LIMITS.primarySkills` and `sampleProfile.primarySkills` added; Profile reads `primarySkills`. Frontend only: nothing is saved. Later (backend): store the primary skills per user (a `primary` flag or position on the skills, at most 3, enforced in Laravel). Not tested; not committed.
- 2026-12-02: Edit profile: the Headline field removed (also from the completeness check, the Share summary and the sample data), the Portfolio link moved into section 01 below Availability, and section 03 renamed "Bio" (the Portfolio link is no longer in it; the Second link stays). The "No unsaved changes" text removed: the bottom bar shows "Unsaved changes" only after something changes. Frontend only; not tested; not committed.
- 2026-12-02: Edit profile: fourth card "04 Experience on Profile" added (owner's request): choose up to 3 of the created experiences to show on Profile; it does not create, edit or delete them (they will have their own page). Frontend only: nothing is saved and Profile still shows the first 3; `sampleExperiences` grew from 3 to 6 entries; `LIMITS.experiencesOnProfile` added. Not tested; not committed.
- 2026-12-02: Edit profile: the Profile photo card merged into the identity card (owner's request), now "01 Identity, location & photo" (photo on the left from 1024px, fields on the right; stacked below). With no side column left, the three cards are full width. The `#photo` link from Profile still scrolls to the photo. Frontend only; not tested; not committed.
- 2026-12-02: Edit profile: the "Location hub" block removed too (owner's request); the right column now holds only the Profile photo card. Frontend only; not tested; not committed.
- 2026-12-02: Edit profile: the "Live preview" card was removed (owner's request) and the right column (Profile photo, then Location hub) made sticky so it stays in view while the left column scrolls. Frontend only; not tested; not committed.
- 2026-12-02: Edit profile page added at `/profile/edit` (owner's request), frontend only, no backend change, not tested, not committed. New: `views/ProfileEditView.vue`, `components/ui/TagInput.vue`, `components/ui/FileDrop.vue`, `utils/files.js`; the Profile page's Edit profile button, photo pencil and Update now link to it. **Save does nothing (owner's choice)**; no validation, no leave-page guard; the photo is a local preview only. Still to build when the backend exists: saving, validation (`StoreProfileRequest` rules in `ARCHITECTURE.md`), the unsaved-changes guard, photo upload.
- 2026-12-02: Profile page added at `/profile` (owner's request), frontend only, no backend change, not tested, not committed. Sample data in `data/sample.js` (`sampleProfile` extended, `sampleExperiences`), labelled "Sample" on the page; the email and "Joined" date are real (auth store). New: `views/ProfileView.vue`, `components/ui/PageStrip.vue`, `components/ui/SectionHead.vue`, `composables/useClipboard.js`, `utils/profile.js`; `AVAILABILITY` in `data/constants.js`, `displayUrl` in `utils/format.js`. The account menu's Profile item (and the drawer's) now links to it. Changes from the source page: no stores, "Saved in this browser" and "From your records" replaced by "Sample data" / "Sample", the "Your data stays with you" box reworded to "Data & privacy", certificates not copied.
- 2026-12-02: Browse's sample data removed (owner's request). The page now has empty `directory` and `savedLeads` lists and says so honestly: "No businesses yet / There is no data to show" in the list, the Dense list table and the map placeholder; "No results match" with Reset appears only when there is data and filters hide it. Home still uses the sample data. Same day, also at the owner's request: the Observed need, Sector and Town dropdowns are empty and disabled ("No needs yet", "No sectors yet", "No towns yet"); their lists must come from real data later. `NEEDS`, `CATEGORIES` and `CITIES` in `data/constants.js` are now unused (left in place, not deleted). Frontend only; not tested; not committed.
- 2026-12-02: Map provider decided: Google Maps, but the owner has no card yet, so until then the map is used in the Google Maps app and Browse stays static (no backend). Other features continue with small differences. Docs only; no code changed.
- 2026-12-02: Browse committed and pushed (`79ef01f`) with its follow-up changes: coverage chip removed, both headers 4rem tall, Sector and Town beside the legend on the right, "Observed need" a dropdown beside a narrower search, count and Sort bar removed, smaller selected card, closing the card clears the list highlight, footnote under the map removed. The map placeholder text stays until a map exists.
- 2026-12-02: Browse relaid out as two columns (owner's request, layout only): filters and the list on the left, scrolling inside themselves; the map fixed on the right; the pager removed; one-screen-tall card from 1024px, footer kept below. `AppLayout` now also gives pages `--page-zoom`. Frontend only; not tested (owner is checking it in the browser).
- 2026-12-02: Browse page (`/browse`) added from `C:\LancerSky_Frontend`: filters, paged list, selection card, Map / Dense list switch, all on sample data. The map is a placeholder at the owner's request (no map package installed); Browse in the header is now a link. Not tested (owner is checking it in the browser).
- 2026-12-02: Home's year-plan card removed; the running-projects card (unchanged, same width) has two quarter-width cards beside it: "Today's tasks" (tick, add, remove; not saved; smaller add box) and "Activity" (anonymous Likes, Comments and Shares counts and lines like "3 new likes on <name>"). Sample data, frontend only. Later: save the daily note per day (backend); real activity needs public blogs and projects (open question 1 in `PROJECT.md`).
- 2026-12-02: Scrolling boxes use `.scroll-area` (thin, light scrollbar with no arrows; scroll chaining to the page is on). A hill-shaped edge cue and blocked chaining were tried and removed at the owner's request.
- 2026-12-02: Home's "Get started checklist" card replaced by "My running projects" (client and own projects, name / type / status badge, four rows visible, the rest scroll inside the card); sample data, frontend only.
- 2026-12-02: Home's bottom section is now "Current Clients": three cards with service, requirement, a red deadline, progress and a "View Full History" link; sample data, frontend only. Real clients and projects data still needs a backend.
- 2026-12-02: Pipeline card made as tall as the follow-ups column, and all its column headings the same height.
- 2026-12-02: Home content uses the same scale factor as the sign-in card (`loginScale`); the owner confirmed the sizes match; committed and pushed, with the rule that all future pages follow this scaling (`ARCHITECTURE.md`, `DECISIONS.md`).
- 2026-12-01: the sign-in card fits desktop windows without scrolling; committed and pushed.
- 2026-12-01: sign-in screens from `LancerSky_Frontend` connected at `/login`; "Remember me"; only `/login` public; committed and pushed.
- 2026-12-01: authentication backend ported without the profile and connected to PostgreSQL `lancersky06`; 69 tests pass, 31 HTTP checks pass on SQLite and PostgreSQL; owner account created; committed and pushed.
- 2026-12-01: lock on every page; light and dark theme switch, dark by default, on the sign-in screens and Home.
- 2026-12-01: mail values filled by the owner; a real reset email and its code tested through the API.
- 2026-12-01: PostgreSQL `lancersky06` created and migrated; stale `public/hot` file removed.
- 2026-12-01: new Laravel 13 project with Vite and Vue 3; pushed to GitHub (restart).
