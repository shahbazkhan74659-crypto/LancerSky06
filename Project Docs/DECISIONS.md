# Technical Decisions

<!-- One entry per significant decision, newest last. Template:

## Decision: <title>

- Status:
- Date:
- Context:
- Decision:
- Reasoning:
- Consequences:
-->

Carried over on 2026-12-01 for the restart from scratch. Each entry's **Status** line says whether the decision still applies and, where it says so, what is built in the new project; apart from those and the Vue, Vite and Laravel base, nothing is implemented yet. The text records the decision as it was taken, so some context lines describe the earlier build.

## Decision: Ship in versions, with v1.0 for freelancers only

- Status: Decided, not implemented
- Date: 2026-11-24
- Context: A two-sided marketplace needs both freelancers and clients from day one, which is hard to bootstrap.
- Decision: v1.0 has only freelancer accounts: find, save, mark and contact clients. It is free. Client accounts, chat, workspace, payments, languages and regions come in later versions.
- Reasoning: Validates demand from one side first with a smaller build.
- Consequences: Leads must come from somewhere other than client accounts (see the lead-sources decision). Monetization is not planned yet and must be decided before v2.0.

## Decision: Lead sources are both curated and freelancer-submitted

- Status: Decided, not implemented
- Date: 2026-11-24
- Context: With no client accounts, the app needs another source of leads.
- Decision: The admin curates leads, and freelancers can submit leads that wait for admin approval.
- Reasoning: Curated leads give quality at launch; submissions let the data grow. Scraping was rejected because it may break other sites' terms and raises privacy risk under India's DPDP Act.
- Consequences: Needs moderation, duplicate detection, and a report/removal path. About 200 to 500 curated leads are needed before launch.

## Decision: Laravel (PHP) is the main backend; Supabase is minimal

- Status: Decided. Laravel in use; Supabase not used
- Date: 2026-11-24
- Context: Supabase can provide Postgres, auth and an API, which would overlap with a PHP backend.
- Decision: Laravel owns auth, OTP, business logic and access control. Supabase is used only as hosted PostgreSQL, with other features only if clearly needed. Vue talks only to the Laravel API.
- Reasoning: One place for logic and security; the owner wants to learn PHP and Laravel; plain Postgres keeps hosting portable.
- Consequences: No use of Supabase Auth or Row Level Security as the security layer. The database can move to any Postgres host later without code changes.

## Decision: Passwordless email OTP, SendGrid in production and SMTP in development

- Status: **Passwordless sign-in superseded 2026-11-27** (see "Password sign-in without sign-up"); the mail choices still apply. Gmail SMTP works in development (2026-12-01); SendGrid not set up
- Date: 2026-11-24
- Context: The owner chose SendGrid for production and SMTP for development.
- Decision: Login is by email OTP. The mail driver is selected by environment config. No SMS or phone OTP in v1.0.
- Reasoning: Email OTP avoids SMS cost and password handling.
- Consequences: SendGrid's free plan has changed before, so pricing must be checked before launch and the driver kept swappable (for example to Amazon SES or Brevo).

## Decision: Server-side sessions

- Status: Decided. Built (2026-12-01)
- Date: 2026-11-24
- Context: Choice between server-side sessions and JWT.
- Decision: Server-side sessions with an httpOnly cookie, using Laravel's built-in session login (database driver, `Auth::login`) and the normal CSRF cookie. **Sanctum is not used in v1.0** (updated 2026-11-24; the first version of this decision said Sanctum SPA auth).
- Reasoning: Cookies are hard for frontend scripts to steal, and an admin can end any session. Vue is served from the same Laravel site, so the plain session works and Sanctum would only add a package and settings. It can be added later if the API moves to its own domain or a mobile app needs tokens.
- Consequences: The Vue app and the Laravel API must share a parent domain, which affects the hosting choice. JSON endpoints live in `routes/web.php` under an `api` prefix so the session and CSRF middleware apply.

## Decision: One user type, no role column in v1.0; admins created manually

- Status: Decided; admin marker still open. `users` built without a role column (2026-12-01)
- Date: 2026-11-24
- Context: v1.0 has only freelancers. Client accounts arrive in v2.0.
- Decision: `users` has no `role` column in v1.0, and signup has no "select role" step. Admins are not created through signup; the owner creates them by hand. The mechanism that tells an admin from a freelancer is decided when the admin panel is built.
- Reasoning: A role column or screen with one possible value does nothing yet; it is added when v2.0 needs it.
- Consequences: A `role` column will need a migration in v2.0. Until the admin marker exists, no feature may depend on "is admin".

## Decision: Passwordless users table and flow

- Status: **Superseded 2026-11-27** (see "Password sign-in without sign-up")
- Date: 2026-11-24
- Context: Login is email + OTP only.
- Decision: The `users` table has no `name`, `password` or `remember_token` (dropped by a new migration, since the old one had already run). The OTP is verified first, then the user row and session are created in the database; new users complete a profile while logged in. A user without a `profiles` row is treated as needing the profile step. The OTP is stored as an HMAC-SHA256 hash, with a 10-minute expiry, a 5-attempt limit and a 60-second resend cooldown.
- Reasoning: Matches the owner's flow, with the session created right after verification so profile completion is authenticated.
- Consequences: A new user who quits halfway sees the profile screen on the next login. The attempt limit and expiry, not the hash, are what stop code guessing.

## Decision: Slot system for contacting leads

- Status: Decided, not implemented
- Date: 2026-11-24
- Context: Many freelancers contacting the same small business would annoy the business and lower everyone's chances.
- Decision:
  - 3 slots per lead and 5 active slots per freelancer.
  - Slots are booked manually with a Book Slot button; saving a lead does not use a slot.
  - Contact details are hidden and locked until the freelancer books a slot, and the API enforces this.
  - No waitlist in v1.0: a full lead stays full.
  - A slot is released on `Won`, `Lost` or `Not Interested`, manually, or automatically 14 days after booking. The 14 days are flat: no reset on status or notes updates (owner's decision, 2026-11-24).
- Reasoning: Limits spam, keeps odds reasonable, and locking the details removes the case of contacting a lead that cannot be held.
- Consequences: Freelancers cannot see contact details before committing one of their 5 slots (accepted for v1.0). Booking must be atomic in the database. A daily scheduled job is needed for expiry. Because the expiry is flat, a freelancer who is still talking to a lead after 14 days loses the slot and the lead may be taken by someone else.

## Decision: Start in the DNH area with Restaurants and Hotels, and Local Services

- Status: Decided, not implemented
- Date: 2026-11-24
- Context: A marketplace needs density in one place before growing.
- Decision: Start with DNH (Dadra and Nagar Haveli), Naroli, Bhilad, Khanvel and surrounding areas, with the categories Restaurants and Hotels, and Local Services.
- Reasoning: Owner's choice; a small region makes manual seeding of leads possible.
- Consequences: More cities and categories come in later releases.

## Decision: Use PG_USERNAME and PG_PASSWORD for the Postgres connection

- Status: Decided. Built (2026-12-01); the database is now `lancersky06`
- Date: 2026-11-24
- Context: The owner's Windows user environment has `DB_USERNAME=root` and `DB_PASSWORD` set (for other projects). Real environment variables beat `.env`, so Laravel would log in as `root`. Postgres has no `root` role; the working superuser is `postgres`.
- Decision: In `config/database.php` the `pgsql` connection reads `PG_USERNAME` and `PG_PASSWORD`. `.env` sets them to the `postgres` user; `.env.example` has `PG_PASSWORD` blank. The Windows variables are left alone. Local development uses the `postgres` superuser on database `lancersky`.
- Reasoning: Fixes the clash without touching variables other projects use. Same approach as the owner's DaymarkLedger project.
- Consequences: A tracked config file differs from Laravel's default. Before production, a dedicated database user with limited rights should replace the `postgres` superuser. The database may later move to Supabase-hosted Postgres by changing `.env` only.

## Decision: Neumorphic design built with Tailwind 4 custom classes and Plus Jakarta Sans

- Status: Decided. **Superseded 2026-12-01** (see "Sign-in screens from LancerSky_Frontend, connected, at /login")
- Date: 2026-11-24
- Context: The sign-in screens were designed in Stitch (neumorphic: soft blue-grey canvas, raised shells, inset fields, deep-blue glass panel). The exported HTML uses the Tailwind 3 CDN, and each export ships a `DESIGN.md` that describes a flat white-card style that does not match the screenshots.
- Decision: The screenshots and `code.html` in `SDesign/` are the visual source of truth; `DESIGN.md` is ignored for styling. The neumorphic and glass looks are plain CSS classes in `resources/css/app.css` (`@layer components`), because Tailwind utilities cannot express the dual shadows readably. The font is Plus Jakarta Sans through Laravel Vite's Bunny provider (self-hosted at build, no Google Fonts call). Shared pieces (layout, logo, stepper) are Vue components reused by screens 2 and 3. The Stitch spec header bar is not implemented.
- Reasoning: Matches what the owner approved visually, avoids a CDN dependency and a Tailwind 3 setup, and keeps screens consistent.
- Consequences: Screens 2 and 3 should reuse `AuthLayout`, `BrandLogo` and `StepIndicator`. Stitch exports must be checked for invented claims and spec annotations before they are built.

## Decision: The sign-in screens stay on one URL; Vue Router comes with Home/Dashboard

- Status: Decided. One URL still applies, now `/login` (2026-12-01; see "Sign-in screens from LancerSky_Frontend, connected, at /login")
- Date: 2026-11-24
- Context: The owner wants the URL to stay the same while the visitor moves from the email screen to the code screen (and later the profile screen); the URL should change only on Home/Dashboard.
- Decision: `App.vue` keeps a `step` value and shows one sign-in page component at a time. No Vue Router for the sign-in flow. The email typed on screen 1 is kept in an in-memory `ref` (`composables/useSignIn.js`) so screen 2 can show it; it is never put in the URL. Vue Router will be added when Home/Dashboard needs real URLs.
- Reasoning: Matches the owner's wish, needs no new package, and keeps personal data out of the address bar.
- Consequences: The browser's Back button does not step back through the sign-in screens (the on-screen "Back" does). A page refresh returns to screen 1 and forgets the typed email. When Router is added, decide how the sign-in screens fit in it (for example one route with the same in-page switch).

## Decision: On the login screen, the page changes only after the server has sent the OTP email

- Status: The endpoint is superseded (2026-11-27); the "move only after the server accepts" rule still applies and the built screens follow it
- Date: 2026-11-24
- Context: The login screen's transition (left content fades out, screen changes, stepper glides, badge swaps, verify screen fades in) currently starts the moment "Send me a code" is pressed, because nothing is connected to the backend yet.
- Decision: When the login screen is connected to the backend, pressing "Send me a code" first sends `POST /api/auth/otp/request`. While it runs the button shows its loading state ("Sending...") and further clicks are ignored. **The transition effects start only after the server answers 200, which means the OTP email has been triggered.** If the server answers with an error (422 invalid email, 429 cooldown or rate limit, 503 email could not be sent), the page stays on the login screen and shows the matching message from the design; nothing fades or moves.
- Reasoning: Never show "Check your email" before a code has actually been sent; the user must not wait on a screen for an email that was never sent. Errors belong next to the field that caused them.
- Consequences: `LoginPage.submit()` must await the request before the existing fade-and-switch sequence. Loading, error and rate-limit states must be built on screen 1 (they are not yet). Screen 2's resend countdown is 45 seconds in the design while the backend cooldown is 60 seconds (`resend_after` in the response): decide whether to use the server's value (recommended) or change the backend. "Use a different email" is a plain screen change with no server call. The same rule for "Verify and continue" was decided on 2026-11-24: see the next decision.

## Decision: On the verify screen, the fade-out starts only after the server has verified the code

- Status: The endpoint is superseded (2026-11-27); the same rule still applies and the built screens follow it
- Date: 2026-11-24
- Context: On screen 2, "Verify and continue" currently fades the left content out and switches to the profile screen at once, accepting any six digits, because nothing is connected to the backend yet.
- Decision: When screen 2 is connected, pressing "Verify and continue" first sends `POST /api/auth/otp/verify`. While it runs the button shows a loading state and extra clicks are ignored. **The fade-out, the badge exit, the stepper glide and the switch to the next screen start only after the server has successfully verified the code (HTTP 200).** On a wrong, expired, used or locked code (422) or a rate limit (429) the page stays on screen 2, shows the message ("The code is invalid or has expired.", and so on) and nothing fades or moves.
- Reasoning: Same as the login screen: never move the visitor forward before the server has accepted the step. A wrong code must leave the code boxes and the error in view.
- Consequences: `VerifyPage.verify()` must await the request before calling `leave('next')`. Loading, error, rate-limit and locked-code states must be built on screen 2. After a 200, `needs_profile` from the response decides the next screen: the profile screen for new users, the dashboard for users who already have a profile (which also means screen 3 is skipped for them).

## Decision: Connect the sign-in screens with axios and plain composables; Vue Router only for `/` and `/home`; session restored on load

- Status: **Partly superseded.** Built 2026-12-01: axios and asking the server who is signed in before the app mounts. Replaced: the addresses (now `/login` and `/`), "No Pinia" and the older screen set (see "Sign-in screens from LancerSky_Frontend, connected, at /login")
- Date: 2026-11-25
- Context: The static screens had to be wired to the finished backend. Home needed a place to land, and a signed-in user who refreshes must not see the first screen again.
- Decision:
  - **axios** (it copies Laravel's `XSRF-TOKEN` cookie into the `X-XSRF-TOKEN` header by itself) through one instance in `lib/http.js`; all API calls live in `composables/useAuth.js`; shared state stays in plain module-level refs (the existing `useSignIn.js` pattern). **No Pinia** for now.
  - **Vue Router** with two routes: `/` (the sign-in flow, still one URL for all three screens) and `/home` (a plain placeholder Home, owner's choice 2026-11-25; may later become `/dashboard`). The path is a constant in `router.js` and one route in `routes/web.php`.
  - On load the app calls `GET /api/me` before mounting: nobody logged in shows screen 1, logged in without a profile resumes at screen 3, logged in with a profile goes to `/home`.
  - The resend countdown starts from the server's `resend_after` (60 s), not the design's 45 s.
  - Error messages come from the Stitch designs and the backend, shown in place of an existing line so the card height does not change. The backend gives one message for wrong, expired, used and locked codes, so the "code locked" state is not built separately.
- Reasoning: Three screens do not need a store library; axios removes manual CSRF code; the router keeps the earlier rule that the URL changes only on Home; the server is the only source of truth about who is logged in.
- Consequences: Revisit Pinia when the dashboard needs shared state. Renaming `/home` needs two edits (router and Laravel route). A refresh on screen 2 still returns to screen 1 (the typed email is in memory only).

## Decision: App shell for signed-in pages (4 points agreed)

- Status: Decided
- Change (owner, 2026-11-27): the bottom bar shows all six nav items as icons only, like Instagram.
- Change (owner, later the same day): the Groups item was removed from the header and the bottom bar, leaving five. The v3.0 Groups idea itself was not discussed.
- Change (owner, 2026-11-27): the slot counter was removed from the header, with the "Slots used" card and "Submit a lead" button on Home. Slots are not needed during the private year.
- Change (owner, later the same day): every on-screen mention of slots and lead submission was replaced with text about the private-year plan (sign-in screen, Home, footer). The product documents keep the slot system as the commercial plan.
- Update (2026-11-27; replaces the older text below where they differ): the avatar menu has working **Profile** and **Log out** items, and the Home nav label and logo link to `/home`; the other nav labels and menu items are static. The wallet icon mentioned in point 3 is removed. The footer is larger than point 4 describes (about, Explore, Trust & safety, This year's plan).
- Date: 2026-11-25
- Context: The sign-in screens use `AuthLayout` (a locked full-screen card with no header or footer). `/home` is a one-off placeholder card. Signed-in pages need a shared frame.
- Decision:
  1. **Two layouts chosen by the router:** `AuthLayout` stays for `/`; a new `AppLayout` wraps every signed-in page (nested routes, one `<RouterView>` inside). A `requiresAuth` route flag may replace the hand-written guard check.
  2. **Navigation on phones: a bottom tab bar.** **Desktop and tablet (owner's decision, 2026-11-25): no sidebar and no subheader.** The nav links sit in the one global header, between the logo and the slot count and avatar. (The owner first designed a collapsible subheader with a switch, then dropped it the same day.) The links are hidden on small screens until the tab bar exists.
  3. **Header:** logo, the slot counter (for example "3 of 5 slots used") and an avatar menu. A popup with Profile, My Leads, History, Settings and Log out (History was removed 2026-11-27). An Experience item (static) was added under Profile on 2026-11-26. Update 2026-11-26 (owner): the header nav labels are now Home, Browse, Projects, Services, Groups, Leads (static, shown from the `lg` breakpoint). Projects, Services and Groups have no defined v1.0 feature in `PROJECT.md`. A static notification bell was added left of the slot count the same day; notifications are not in `PROJECT.md` either. A static wallet icon was added right of the bell the same day; `PROJECT.md` places payments in v4.0 and excludes them from v1.0.
  4. **Footer:** small, with Terms, Privacy, "Report a lead" and the business removal request (the removal path the DPDP Act rules call for).
- Not decided: whether only the frame uses the neumorphic style while dense lists stay flatter; an admin layout under `/admin`; the first nav items; phone-first versus desktop-first.
- Reasoning: Slots are the core rule of the product, so the counter belongs on every page; the removal path must always be reachable; the same router can serve two layouts without a store library.
- Consequences: Do not add nav items for pages that do not exist yet.

## Decision: Signed-in pages always span the full width of the screen

- Status: Decided
- Date: 2026-11-25
- Context: The first Home and Profile builds centred their content in a capped column (1140px and 820px, copied from the Stitch designs). The owner wants content to use the whole screen width.
- Decision: **Global rule: every page inside `AppLayout` fills the full width of the page area.** Pages do not add a `max-width` or a centred wrapper (no `mx-auto max-w-...`); the layout's side padding is the only margin, and the layout's top padding is the one gap under the header (pages add no top padding of their own, so Home, Profile and every later page start at the same distance from the header). Inside a page, parts may still limit their own width when that reads better (for example the Profile page's value column is capped at 560px and its section titles at 280px); the rule is about the page as a whole. The sign-in screens keep their fixed 1100px card (a locked design with its own layout, `AuthLayout`).
- Reasoning: One consistent look and one place to control spacing (the layout); stops each Stitch export from bringing its own width.
- Consequences: When building a page from a Stitch export, drop the export's centring wrapper. Very wide monitors will show wide rows and cards; fix that with grids or capped inner parts, not by capping the page. The rule is also written as a comment above `<main>` in `AppLayout.vue`.

## Decision: Experiences replace the experience level; certificates are private files

- Status: Decided; the field list (name, description, one link, one certificate) was replaced on 2026-12-04 by four types with their own fields (see below). The limit of 15 and owner-only pictures still stand
- Date: 2026-11-26
- Context: A Beginner/Intermediate/Expert level says little about a freelancer.
- Decision (owner): drop `profiles.experience_level`; add an `experiences` table owned by the user, with required name and description, one optional proof-of-work link and one optional certificate image (jpg, jpeg, png, max 2 MB), at most 15 per user. Certificates are owner only for now.
- Reasoning: Concrete work shows more than a self-chosen level. One link and one certificate fit in two columns, so no links table is needed. Certificates can show personal details, so they go on the private disk and are served by an owner-checked route. Ownership is checked by looking up through the user's own relationship (another id gives 404), which was chosen over a Policy for being shorter.
- Consequences: Old level values are gone (the migration's rollback restores only the column). Showing certificates to others needs a new access rule. Files are not removed when a user row is deleted (no delete-account feature yet). Images or video as proof of work need a new design later. The 2 MB limit matches PHP's `upload_max_filesize`, which the server must also allow.

## Decision: Profile image is a private file, redrawn on upload

- Status: Decided
- Date: 2026-11-26
- Context: The app showed only initials.
- Decision (owner): add `profiles.avatar_path`; jpg, jpeg or png, max 2 MB; visible only to its owner for now (the owner first said everyone, then chose owner only); replaceable, with no removal; every upload is saved again by Laravel.
- Change (built 2026-12-02): "no removal" no longer applies. Edit profile has "Remove photo", and `POST /api/profile` accepts `remove_photo`. The column built is `profiles.photo_path`, not `avatar_path`.
- Reasoning: Redrawing removes location data and hidden content before an image might later be shown to others. A private file behind a route without a user id cannot be requested for someone else.
- Consequences: Showing images to other users needs a new route and access rule. Uploads are limited to 4096 x 4096 pixels and the request raises PHP's memory limit to 256M. Animated PNGs become a single frame and colour profiles are dropped. Files are not removed when a user row is deleted.

## Decision: Profile stats stay static; nothing is stored for them yet

- Status: Decided
- Date: 2026-11-26
- Context: Stars, running projects, completed projects and connections are shown on the Profile page, but the features that would produce them do not exist.
- Decision (owner): keep them static for now; no columns in `profiles` and no new table.
- Reasoning: They are counts of records that do not exist yet; stored columns would have nothing to update them. Counting from real tables (with a cached column only if needed) stays open for later.
- Consequences: The numbers are made up and must be replaced or hidden before real users see the page. A cached count column, if added, must not be fillable.

## Decision: The desktop Profile page follows a second Stitch design

- Status: Decided (desktop and phone)
- Date: 2026-11-27
- Context: The owner disliked the Profile page and designed a new one in Stitch.
- Decision (owner): copy `SDesign/Profile/Redesign_Profile` on desktop only; keep the current header; show the design's "Available for new projects" and "Profile strength 95%" as static samples.
- Reasoning: Owner's choice of look.
- Change (owner, later the same day): the badge and buttons moved to the top right, and "Profile strength" was removed.
- Change (owner, later the same day): the phone and tablet view now follows its own Stitch design (content area only; the app header and bottom bar stay), using the app's icons.
- Consequences: The desktop and phone views are now separate markup in two files. The availability badge (with its "Full-time & Contract" pill) and the stats are made up and must be replaced or hidden before other people see the page.

## Decision: Meaning of the new header sections

- Status: Decided, not implemented (there is no header yet)
- Date: 2026-11-26
- Context: The header got new nav labels, a notification bell and a wallet icon that had no defined feature.
- Decision (owner): Projects lists a freelancer's completed and ongoing projects. Services are prepared once by a freelancer and reused when contacting clients. Groups lets several freelancers unite on one project and is a placeholder until v3.0. Notifications carry anything from the client side, the system or the system admin.
- Reasoning: Not stated beyond the descriptions.
- Consequences: Versions for Projects, Services and Notifications are not confirmed. Client-side notifications need client accounts (v2.0). Browse and Leads are not yet defined.

## Decision: An internal wallet with commission, added to v1.0

- Status: **Dropped from v1.0** (see the next decision); never designed or implemented. Kept as history.
- Date: 2026-11-26
- Context: Payments were planned for v4.0 and excluded from v1.0. The owner now wants freelancers to receive client money and withdraw it through the app, and wants the app to earn from it.
- Decision (owner): add a wallet to v1.0 as the app's internal money store. The app takes about 5 to 10% depending on the amount. Clients never see the freelancer's bank details. The owner asked for bank details to be stored by hashing, "or any secure way", so that even the team cannot see them.
- Reasoning (owner): keeps freelancers' bank details private from clients and gives the app income.
- Technical correction: hashing cannot be used for bank details, because a hash cannot be turned back into the account number needed to pay out. Options: let a licensed payment provider hold the details and store only its reference and the last 4 digits (recommended by Claude), or encrypt them in the database (the server, and whoever holds the key, can then read them).
- Open challenges (raised by Claude 2026-11-26, not yet answered by the owner):
  1. **Licence:** a stored balance is likely a prepaid payment instrument, and collecting clients' money for others is payment aggregation. Both need RBI authorisation with a net worth in crores (see the sources below). The likely alternative is a licensed provider's marketplace split product (for example Razorpay Route or Cashfree Easy Split), where the app never holds the money.
  2. **Tax:** an e-commerce operator may have to deduct TDS and collect GST TCS and file returns, and GST applies to the commission. To be confirmed by a chartered accountant.
  3. **Payer:** v1.0 has no client accounts, so the payment method (for example a payment link) is undefined.
  4. **Bypass:** clients are contacted outside the app, so nothing makes either side pay through it.
  5. **Trust:** disputes, refunds, chargebacks, fraud and identity checks have no process.
  6. **Margin and positioning:** gateway fees and taxes come out of the 5 to 10%, and `PROJECT.md` names high platform fees as a problem to solve.
  7. **Scope:** it delays the lead features that v1.0 is meant to test, and money handling raises the security and hosting needs.
- Sources checked 2026-11-26 (verify before relying on them): RBI Payment Aggregator direction of 15 September 2025 (non-bank net worth ₹15 crore at application, ₹25 crore by the third year), <https://www.rbi.org.in/Scripts/NotificationUser.aspx?Id=12896&Mode=0>; RBI **draft** PPI directions of 2026 (₹5 crore, then ₹15 crore; no final version found), <https://ksandk.com/newsletter/rbi-draft-ppi-directions-2026/>.
- Consequences: Do not build any money handling until points 1 to 3 are settled with legal and tax advice. Existing text saying the app is free or that payments are out of v1.0 is kept as history; `PROJECT.md` now records the change.

## Decision: No wallet or money transactions in v1.0

- Status: Decided (scope decision)
- Date: 2026-11-26
- Context: The wallet was added to v1.0 earlier the same day and Claude raised challenges about it (previous decision).
- Decision (owner): drop the wallet and any money transaction from v1.0 completely.
- Reasoning: The owner gave none beyond the decision; it followed the challenges above.
- Consequences: Payments stay in v4.0 in the version table. Whether a wallet is ever built is not decided. The static wallet icon was removed from the header at the owner's request. The challenges above should be reviewed before any later money feature.

## Decision: Hosting and Nginx deferred

- Status: Deferred
- Date: 2026-11-24
- Context: Hosting options (managed static plus PHP hosting, or a VPS with Nginx) were not chosen.
- Decision: Decide later.
- Reasoning: Not needed to start development.
- Consequences: Must still allow the frontend and API to share a parent domain for the session cookie.

## Decision: Everything is locked behind login by default

- Status: Built, backend and Vue Router (2026-12-01). **Tightened 2026-12-01**: the only public page is `/login` and `/up` is gone (see "Sign-in screens from LancerSky_Frontend, connected, at /login")
- Date: 2026-11-27
- Context: Pages were guarded only in Vue Router; Laravel served `/home` and `/profile` to guests.
- Decision (owner): no page, current or future, can be seen without login; only the sign-in screens are public. Implemented as one catch-all page route with the `auth` middleware, a test that rejects unlisted open routes, a session re-check in the browser, and `serve` turned off for the private disk.
- Reasoning: A new page or route is protected without anyone remembering to protect it. The alternative, listing each page inside an `auth` group, is easy to forget.
- Consequences: Unknown addresses redirect guests to sign-in instead of giving a 404. Any public page added later (Terms, Privacy, the business removal request) must be declared as public in `routes/web.php`, `router.js` and the test's list; the removal path in `PROJECT.md` is for businesses, which have no accounts. Each move between pages makes one `/api/me` request. `/up` stays public for hosting checks.

## Decision: Run LancerSky privately for one year before the commercial launch

- Status: Decided (direction); details open
- Date: 2026-11-27
- Context: The next feature was to be browsing a list of leads around DNH for many freelancers.
- Decision (owner): use the app personally for the next year, as a private application for clients, publishing work, blogs, projects, technology explanations and all freelance work. Leads become a personal list to save and manage, not a lead-finding system. The commercial launch follows.
- Reasoning (owner): the goal is the same; the path is stretched so the platform is run personally first.
- Consequences: The slot system and the other multi-user lead decisions above are not dropped, but are not needed for one user (deferral proposed, not yet confirmed). Daily use needs hosting, backups and real OTP much earlier than planned. Sign-in is still open to any email, which a private app should change. Public blogs or projects would conflict with the "locked behind login" decision. Client logins or chat would be a much larger scope than recording contact.

## Decision: Google map for personal leads, storing only the owner's own data

- Status: Map wanted by the owner; the storage rule follows Google's terms. **Postponed until the owner has a payment card** (see "Until there is a card, the map is used in the Google Maps app")
- Date: 2026-11-27
- Context: The owner wants to fetch a map from Google and adapt it, highlighting shops, restaurants and hotels.
- Decision: Use a Google map with the app's own markers. Do not save Google's business names, phones or addresses as leads. A place ID may be stored indefinitely; latitude and longitude from the Places API may be cached for at most 30 days.
- Reasoning: Google's terms apply to private use too.
- Consequences: Lead details are typed in by the owner from the business itself. Needs a billing account, a restricted API key and quota limits; reported India free limits should cover personal use, and the map-display price is unconfirmed. Alternative if storage matters more: OpenStreetMap with Leaflet (attribution and share-alike terms; coverage in DNH unchecked).
- Sources (checked 2026-11-27, re-check before building): <https://cloud.google.com/maps-platform/terms/maps-service-terms>, <https://developers.google.com/maps/documentation/places/web-service/policies>, <https://developers.google.com/maps/billing-and-pricing/pricing-india>

## Decision: Password sign-in without sign-up; the emailed code only resets a password

- Status: Built, backend and screens (2026-12-01). The reset behaviour described here (same answer for every email, deferred mail, one reset step) was **changed the same day** (see "A verified code unlocks two choices"), and "no remember-me" is **superseded 2026-12-01**
- Date: 2026-11-27
- Context: The app will be private for a year, but any email could request a code and get an account.
- Decision (owner): sign in with email and password; remove sign-up completely; use the OTP only for "Forgot Password"; delete every user except the owner's; backend only, leaving the screens as they are.
- Choices made in the approved plan: own controllers reusing `OtpService` (rather than Laravel's `Password` broker, which mails links, or Breeze/Fortify, which add a package); password 10 to 72 characters; no remember-me; reset does not sign in and deletes the user's session rows (rather than the `AuthenticateSession` middleware); the reset answer and cooldown do not reveal which emails exist, and mail is deferred; `user:password` command for the first password; development bypass removed, because it would have let any code reset a password.
- Consequences: Forgot password needs working mail (a failure is only logged). Session deletion depends on the database driver. `POST /api/profile` and `needs_profile` remain. Opening sign-up at the commercial launch would need a new decision.

## Decision: New sign-in screens are built first with simulated replies

- Status: The screen flow is built and connected to the server (2026-12-01); nothing is simulated
- Date: 2026-11-27
- Context: The backend moved to password sign-in; the screens still used the removed code sign-in and sign-up.
- Decision (owner): remove the third screen and the stepper completely; screen 1 takes email and password; screen 2 opens only from "Forgot password?" and runs email, code, success animation, then "Go to Home" or "Reset Password"; frontend only, every reply simulated.
- Reasoning (owner): agree the flow before connecting it. The earlier preference that the word "password" never appears on screen no longer applies.
- Consequences: Sign-in through the browser stays unavailable until connected. The earlier decisions about the sign-in screens and the stepper are history. Connecting needs backend changes: (1) the screen says when an email has no account, while the backend deliberately does not reveal that; (2) the code must be verified on its own, while the backend checks it only with the new password; (3) "Go to Home" without a new password makes an emailed code a second way to sign in. The router no longer requires a profile.

## Decision: A verified code unlocks two choices; unknown emails are told so

- Status: Built, backend and screens (2026-12-01)
- Date: 2026-11-27
- Context: Connecting the screens. The owner's flow checks that the email exists, verifies the code on its own, then offers "Go to Home" or "Reset Password".
- Decision: An unknown email is told "No account uses this email." A correct code stores a 10-minute, single-use verification in the server session; "Go to Home" signs in with it and "Reset Password" sets a new password with it. The code email is sent before the answer again, with a 503 on failure.
- Reasoning: Follows the owner's flow. Keeping the verification in the session means nothing secret reaches JavaScript.
- Consequences: Anyone can test whether an address has an account (limited by rate limits). **The email inbox is a second way into the account**, so it needs a strong password and two-step verification. A verification works only in the browser session that entered the code. Revisit both choices before opening the app to other users.

## Decision: Phones get their own sign-in layout from one set of screens

- Status: Decided. **Superseded 2026-12-01** by the responsive layout of the new design
- Date: 2026-11-27
- Context: On a phone the desktop card was scaled to about 40% and unreadable.
- Decision (owner): follow the Stitch mobile design, fixing only what would break (cut text, short screens), on one screen with swipeable cards; the forgot-password screen gets the same style. Built with responsive classes in the same Vue pages instead of separate mobile pages. Desktop is unchanged.
- Change (owner, later the same day): on phones the swipe cards are replaced by **one card with a single two-line description** on both screens.
- Reasoning: The sign-in logic stays in one place, so the two layouts cannot drift apart in behaviour.
- Consequences: Each sign-in screen carries both layouts' classes. The keyboard is inferred, because browsers do not report it. Very short screens scroll the form. The Stitch preview toolbar, pop-up, zoom block and external Tailwind and font links were left out.

## Decision: Light and dark themes through named colours, dark by default

- Status: Built (2026-12-01) with the new colour set, on the sign-in screens and the placeholder Home
- Date: 2026-11-27
- Context: The owner asked for a working theme switch right of the header bell. Colours were typed as fixed values across the screens.
- Decision (owner): save the choice in the browser, not the account; sign-in screens follow the theme but get no switch. The first choice, following the device until the switch is pressed, was **replaced the same day: dark is the default**. Built as named colour variables with one dark block in `app.css`, with a small script in `welcome.blade.php` to avoid a white flash.
- Reasoning: No database or API work is needed. One list of colours is simpler than adding `dark:` classes everywhere, and the light theme keeps its former values.
- Consequences: Each device remembers its own choice. New screens must use the colour names. The theme rule exists in two places (the composable and the blade script). The dark colours are a first pass.

## Decision: The restart ports authentication first, without the profile, into a new database

- Status: Done 2026-12-01; the screens and "Remember me" followed the same day
- Date: 2026-12-01
- Context: The app is being rebuilt in `C:\LancerSky`; the old sign-in replies also carried the profile.
- Decision (owner): copy the authentication backend as it was, with only the users table and authentication: no profile model, table or reply fields. Use a new PostgreSQL database, `lancersky06`. The owner types the secret `.env` values.
- Reasoning: Not stated beyond the choices. The old database and its data stay untouched.
- Consequences: `/api/me` no longer returns `needs_profile` or `profile`; the profile feature has to add them back. `otp_codes` is included because the password reset needs it. The owner's account must be created again.

## Decision: Sign-in screens from LancerSky_Frontend, connected, at /login

- Status: Done 2026-12-01
- Date: 2026-12-01
- Context: The restart had a sign-in backend and no screens. The owner has a separate frontend build in `C:\LancerSky_Frontend` with five sign-in screens on their own addresses.
- Decision (owner): copy those screens as they look, show all five at `/login` without changing the address, connect them to the backend, and use `/` as Home (no `/home`). Only `/login` is open to everyone, so `/up` is locked as well. "Remember me" must work. Demo content is removed and the footer line reads "Private workspace · Secure session". Home is a placeholder for now.
- Reasoning: Not stated beyond the choices.
- Consequences: This replaces the neumorphic design and brings in Pinia and Reka UI. The sign-in API calls and the files in `public/` stay public by necessity. Remembered sign-in lasts 30 days (chosen by Claude in the approved plan). Hosting uptime checks need another method than `/up`. The browser Back button does not step between the screens.

## Decision: On desktop the sign-in card fits the window and never scrolls

- Status: Done 2026-12-01
- Date: 2026-12-01
- Context: The copied card was about 780px tall plus a theme-switch row, so common laptop screens had to scroll.
- Decision (owner): on all five `/login` screens keep the whole card on screen, smaller, with no scrolling; desktop only for now; the theme switch stays in the top-right corner of the screen. Later the same day: the card is centred in the window. It has one fixed size on every screen, and the faint "LS" watermark was removed from the sign-in panel for consistency.
- Reasoning: Owner's choice. The method (compact spacing, one card size, then scaling down) was Claude's proposal in the approved plan.
- Consequences: The layout now differs from `C:\LancerSky_Frontend`. On short windows everything in the card is drawn smaller. Mobile views are deferred and still scroll. A new screen or longer content must fit the same card.

## Decision: LancerSky_Frontend is the design for signed-in pages; Home built first with sample data

- Status: Done 2026-12-01 (frontend only)
- Date: 2026-12-01
- Context: Signed-in pages had two designs, the older one in `ARCHITECTURE.md` and `C:\LancerSky_Frontend`. Home was a placeholder and there is no leads or profile backend.
- Decision (owner): take the shell (header, main, footer) from the Home page of `C:\LancerSky_Frontend` into `AppLayout.vue` and copy that whole Home page, adapted to this Laravel project (`resources/`, the real session and sign-out). Show sample data with the name "Shahbaz Khan" and the real signed-in email. Links to unbuilt pages look the same and do nothing.
- Choices made in the approved plan: header and footer stay separate components; the source's leads and profile stores are not copied (they save demo records in the browser); all sample values sit in one file.
- Consequences: This replaces the older shell and Home design, including the "App shell for signed-in pages" and full-width page rules (pages now use the 1440px `shell` container). The numbers on Home are not real and must be replaced as features are built. The navigation names Blog and Planner, which have no definition in `PROJECT.md`.

## Decision: Browse is built first with the map as a placeholder

- Status: Done 2026-12-02 (frontend only); the map itself is open
- Date: 2026-12-02
- Context: `C:\LancerSky_Frontend` has a Browse page with a Leaflet map on OpenStreetMap tiles. Leaflet is not installed here, and `PROJECT.md` records the owner's wish for a Google map (with the storage limits in "Google map for personal leads").
- Decision (owner): copy the whole page, but leave a placeholder where the map goes and add no map package in this pass. The page uses the existing sample directory and sample leads; buttons that lead to unbuilt lead pages do nothing.
- Reasoning: Not stated beyond the choice. The placeholder takes the same props and methods as the planned map component, so the map can be swapped in without changing the page.
- Update (owner, 2026-12-02): the page was then relaid out as two columns (filters and a self-scrolling list on the left, a non-scrolling map on the right, one screen tall, footer kept below, usual side margins). The pager, count bar and Sort were removed, "Observed need" became a dropdown, and Sector and Town moved to the map side. The placeholder's own text stays until a map exists. A design made in Stitch was tried first and rejected.
- Consequences: Which map to use (Leaflet with OpenStreetMap, as in the source, or Google) is still to be decided. Leaflet inside the zoom wrapper that scales signed-in pages must be checked for click and pin alignment when added. Pins and coordinates shown are sample data.

## Decision: Until there is a card, the map is used in the Google Maps app and Browse stays static

- Status: Decided (owner); in force until the owner has a payment card
- Date: 2026-12-02
- Context: The owner asked which map provider to use (free, with meaningful information). Claude compared Google Maps, OpenStreetMap with Leaflet or MapLibre, Ola Maps and Mappls. Google's map in an app has a free allowance in India (70,000 map loads a month for Dynamic Maps; figures from Google's India pricing page, to be re-checked) but needs a billing account with a card. OpenStreetMap is free without a card but had thin data around Dadra and Nagar Haveli (a read-only check of a box of about 44 x 42 km found 25 restaurants, cafés, fast food and bars, 19 hotels and guest houses and 25 shops). The owner has no card yet.
- Decision (owner): Google Maps is the map provider. Until the owner gets a card, **all map work is done in the Google Maps app, not in LancerSky**, and the **Browse page stays static**: the existing sample data and map placeholder, with no Browse backend and no map package. All other features (saving leads, managing clients and the rest) are built as planned, with small differences so that none of them needs a map inside the app.
- Reasoning (owner): no card means no Google billing account, so no map in the app yet. Claude's recommendation that led here: Google for display, because its own map already shows shops, restaurants and hotels, and the owner's own PostgreSQL table for business details, because Google's business data must not be saved.
- Consequences:
  - The Browse backend (a `businesses` table, its endpoints and replacing the sample directory) waits for the card. The map placeholder stays; its text stays until a real map exists.
  - Proposed, **not yet confirmed**, differences for the other features: a lead or client gets its place from details the owner types (address, town) and, if wanted, a link or Google place ID pasted from the Google Maps app, instead of a pin placed in LancerSky; nothing depends on coordinates. Each such feature should state its difference when it is planned.
  - When there is a card: create a Google billing account, a restricted API key, a daily quota cap and a budget alert, then connect the map (Maps JavaScript API) in place of `MapPlaceholder.vue` and build the Browse backend. Check the live pricing first, and check that clicks and pins line up inside the page's CSS zoom wrapper (see `ARCHITECTURE.md`).
  - If the card never comes, OpenStreetMap is the fallback (free, no card, data can be stored, but sparse around DNH); that needs a new decision.
- Sources (checked 2026-12-02, re-check before relying on them): <https://developers.google.com/maps/billing-and-pricing/pricing-india>, <https://operations.osmfoundation.org/policies/tiles/>, <https://openfreemap.org>, <https://maps.olakrutrim.com/pricing>

## Decision: Signed-in pages use the same scale as the sign-in card

- Status: Done 2026-12-02 (frontend only)
- Date: 2026-12-02
- Context: The sign-in card is scaled down to fit the window, so on small windows its parts looked smaller than Home's, which was not scaled.
- Decision (owner): Home's content is scaled by the same factor as the sign-in card, and all future pages must follow this scaling. Header and footer are not scaled. Method (CSS `zoom` on a wrapper in `AppLayout.vue`, one shared `loginScale()`) was Claude's proposal in the approved plan.
- Consequences: Every page placed in the shell is scaled automatically; new pages must not add their own scaling. The factor is 1 below 1024px and in large windows. Firefox older than 126 ignores `zoom`, so pages stay unscaled there.

## Decision: One profile per user, with skills in two JSON columns for now

- Status: Table built 2026-12-02 (migration only; no model, relation or API yet)
- Date: 2026-12-02
- Context: The Profile and Edit profile screens are finished with sample data and need a place to keep the profile. The restart left the profile out of the database (see "The restart ports authentication first").
- Decision (owner): a `profiles` table with a unique `user_id` linked to `users` (cascade on delete), holding the name, town, state, availability, work type, portfolio link, bio, photo path, territory focus, primary stack, billing and response time. Skills are kept in two JSON columns (`skills`, `primary_skills`) for now; a separate `skills` table is to be considered later.
- Reasoning: Not stated beyond the choices; Claude proposed JSON as the simplest option for one owner and a private year, and a `skills` table as the cleaner one if clients later search by skill.
- Consequences: One row per user. The limits (15 skills, 3 primary, primary a subset of skills) are not in the database and must be enforced in Laravel. Searching by skill is harder with JSON. The email and joined date stay on `users`; experiences and the 3 shown on Profile belong to a later `experiences` table.

## Decision: The Profile page reads the database; the profile is filled from Edit profile later

- Status: Built 2026-12-02 (not yet checked by the owner in the browser)
- Date: 2026-12-02
- Context: The `profiles` table existed but `/profile` still showed sample data. Edit profile (where the owner would type the profile) was left untouched in this step.
- Decision (owner): connect only the Profile page: a `Profile` model, `User::profile()`, `GET /api/profile` and the page reads it. The owner first chose an Artisan command to make the row, then **dropped it** the same day: the details will be added from the Edit profile page once its Save is built. The Stats tiles stay and show `00`, the Experience card stays and shows its empty state, and the header, menu and Home keep the sample name for now. Tests were then asked for and written (see Consequences).
- Reasoning: Not stated beyond the choices. A missing row answers 204 No Content (the app sends resources without a `data` wrapper, so a wrapped `{"data": null}` would not match the real answer) and the page shows "No profile yet" instead of an error. A first version of the test run caught exactly that mismatch.
- Consequences: Until Edit profile can save, the page shows "No profile yet" (the table is empty). The validation rules live in `Profile::rules()` so the future save endpoint can reuse them (a Form Request would be the better home then). The photo is not exposed until an upload exists. The name in the header and on Home can differ from Profile until those parts are switched. Tests: `tests/Feature/ProfileTest.php` (9, in-memory SQLite) and `tests/js/profile.test.js` (4).

## Decision: Edit profile saves the profile with one multipart POST; photos live on the private disk

- Status: Built 2026-12-02 (not yet checked by the owner in the browser)
- Date: 2026-12-02
- Context: The Profile page read the `profiles` table but nothing could write it; Edit profile ran on sample data.
- Decision (owner): connect Edit profile completely. Photo: a full upload (JPG or PNG up to 2 MB). Section 04 (experiences shown on Profile): kept but empty until the Experience feature exists. The header, account menu and Home use the real profile, and the sample profile is removed. No new tests were asked for.
- Reasoning: Not stated beyond the choices. Claude chose a single `POST /api/profile` that carries the fields and the photo together (multipart; PHP does not read multipart on PUT), so a brand-new profile can add its photo in the same save, with no half-made rows. Photos are redrawn with GD and kept on the private `local` disk, read back only through `GET /api/profile/photo` for their owner, because a public link would be open to anyone. `photo_url` carries a version (`?v=` the `updated_at`) so a replaced photo is never served from a cache. The save validates with `Profile::rules()` in a Form Request, as planned.
- Consequences: Photo files are not deleted when a user is deleted (the database cascade does not run model code); fine for one owner, to be handled if accounts ever get deleted. A double submit could race on the first save; the Save button is disabled while saving. Town is a free text on the server, while the form offers a fixed list. The Portfolio link shows a required mark but the server treats it as optional. Hosting must keep `storage/app/private` persistent and backed up, and provide PHP `gd` and `exif`.

## Decision: Experience screens are built first, frontend only, with sample data

- Status: Built 2026-12-03; the add and edit form was replaced by the Job form on 2026-12-04 (see below)
- Date: 2026-12-03
- Context: Experiences have no table or API. `C:\LancerSky_Frontend` has a list page and one form view for adding and editing.
- Decision (owner): copy the screens visually, frontend only: the list with sample data; the add page; the edit page at one fixed sample address shaped `/experience/{name}/edit`, to become dynamic with the backend. Edit and Delete on each card sit in a three-dot menu.
- Reasoning: The owner gave none beyond making this a frontend pass. Claude kept one view for add and edit, as the source does, so the form exists once, and allowed only JPG or PNG certificates (the source also offered PDF).
- Consequences: Nothing saves, validates, uploads or deletes. Still open before the backend: (1) the screens have title, organisation, period, type and location, while the planned `experiences` table has only name and description besides the proof link and certificate; (2) whether the edit address uses a name (unique per user, and a rename changes it) or the id.

## Decision: Experience detail page built from a Stitch design, one address per sample entry

- Status: Built 2026-12-03, frontend only (not yet checked by the owner in the browser)
- Date: 2026-12-03
- Context: Experiences had a list and a form but no read-only page. The owner made a design in Stitch.
- Decision (owner): copy the screen, frontend only, with the design's faults fixed: image certificate instead of PDF, no external assets, the app's own header and footer. All six sample entries get a page at `experience/:slug` (Claude's recommendation in the approved plan).
- Reasoning: Working addresses make Previous and Next real links.
- Consequences: The edit page still has one fixed address. With the backend, decide slug (unique per user; a rename changes the address) or id, for both pages. Certificate download, full-size view, delete (with a confirmation) and the "shown on Profile" status need the backend.

## Decision: The Experience detail page is view only, and was simplified after review

- Status: Built 2026-12-03, frontend only (not yet checked by the owner in the browser). Replaces parts of the previous decision
- Date: 2026-12-03
- Context: The owner reviewed the page built from the Stitch design and changed it step by step.
- Decision (owner): remove the right-column cards (proof of work, on your profile, other entries with Previous and Next) and the Description card; show the proof link in the top card; add a screenshot area beside the certificate, the same height; allow no editing on the page (an upload box tried first was removed); add a long explanation with no length limit below, without a card, in a centred column.
- Reasoning: A detail page only shows (owner). For the other changes none was given beyond the owner's wishes.
- Consequences: The page no longer has Previous or Next, so the reason given for one address per entry no longer applies; the addresses stay. The screenshot and the explanation need fields in the form, columns on `experiences` (the planned table has neither) and, for the screenshot, private storage. "No length limit" is still bounded by PHP's request size limits once saved.

## Decision: Experiences have four types, each with its own layout and form

- Status: Decided 2026-12-04; all four forms are built (frontend only)
- Date: 2026-12-04
- Context: One generic experience form and detail page could not describe a job, a freelance project, an internship and a personal project equally well. The owner designed the screens in Stitch (six detail layouts and six Add layouts, kept in the ignored `temp/` folder).
- Decision (owner): types Job, Freelance, Internship and Projects, chosen with a horizontal selector. Freelance uses three layouts (Logo or Thumbnail design; Frontend design or full website; client's small projects and SEO). The type is locked when editing. While adding, typed values are kept per type when switching. No live preview. Frontend only for now. First pass: the Job form only, with the selector not working.
- Reasoning: Each kind of experience needs different facts (owner).
- Consequences: The selector, its lock on Edit and the kept values are built (later on 2026-12-04). Video editing belongs with Logo and Thumbnail (confirmed by the owner later on 2026-12-04). Storage is not decided; options discussed were one table with `type`, shared columns and a JSON `details` column (Claude's recommendation), nullable columns, a table per type, or polymorphic relations.

## Decision: The Job form was simplified after review

- Status: Built 2026-12-04, frontend only
- Date: 2026-12-04
- Context: The owner reviewed the Job form built from the Stitch design.
- Decision (owner): remove the Status field (it duplicated "Ongoing / Present") and Team size; several roles at one company are entered as rows of role name plus responsibility in section 02, not as separate positions; technical skills come above primary focus; section 04 reworded in plain words; a one-line note under every section heading; no Revert button; the bottom bar matches Edit profile's and both are shorter.
- Reasoning: Status: the checkbox already answers it. Section 04: it could not be understood by looking at it. For the others none was given beyond the owner's wishes.
- Consequences: "Current role" or "Completed" must be derived from the end date, not stored. The design has no proof link or certificate, so the form no longer has them, while the detail page and the planned `experiences` table still do: to be settled before the backend. About is limited to 1,200 characters in the form, but the detail page's long explanation was decided to have no length limit: also to be settled.

## Decision: "Projects" removed from the navigation; a shorter global header

- Status: Built 2026-12-04
- Date: 2026-12-04
- Decision (owner): remove the Projects item from the header navigation, and reduce the header's height in two steps, from 64px to 52px.
- Reasoning: None given.
- Consequences: Six nav items. Anything that depends on the header height (content padding, scroll offset, Browse's full-height card) uses 3.25rem.

## Decision: The Internship form's fields

- Status: Built 2026-12-04, frontend only
- Date: 2026-12-04
- Context: The owner reviewed the Internship form built from the Stitch design.
- Decision (owner): no mentor field; project tags cover both tech stack and tools and have no limit on their number; each project gets one URL, a GitHub repo or a live site, below the tags. "Department / team" is Claude's choice for the field that replaced the mentor.
- Reasoning: None given.
- Consequences: With the backend, the server should still cap the number of tags to stop oversized requests (to be chosen), and accept only `http` and `https` links. One link per project: a project with both a repo and a live site can record only one.

## Decision: The Projects form follows its design as it is

- Status: Built 2026-12-04, frontend only; the owner said it needs no changes
- Date: 2026-12-04
- Context: The design has a Status dropdown beside "Ongoing / Present", the kind of duplicate removed from the Job form, and Team, Platform and Version fields.
- Decision (owner): keep Status as designed (to be refined later if needed), keep Team, Platform and Version, and put no limit on the number of tech stack tags.
- Reasoning: Claude recommended keeping Status because "Live" and "Archived" say something the checkbox cannot. The owner gave no further reason.
- Consequences: Status can contradict the dates (for example "In progress" with an end date). With the backend, the server should cap the number of tags.

## Decision: The Freelance forms, and a Start and End date on every form

- Status: Built 2026-12-04, frontend only
- Date: 2026-12-04
- Context: Freelance has three layouts. After seeing them the owner changed several fields.
- Decision (owner): video editing joins Logo and Thumbnail; no limit on tags; Service type is a dropdown listing every combination of a layout's services; no Engagement and no Status on any Freelance form (the owner first chose to copy Status from the design). On all four forms: a Start date and an End date as full days, and no "Ongoing / Present" checkbox.
- Reasoning: None given. The owner said they have a plan that these steps move towards.
- Consequences: Replaces the month fields and the checkbox described in the earlier decisions: "current" can now only be read from an empty End date. The service lists and "Other" are Claude's wording; "Micro-sites" is treated as its own service (not confirmed). One engagement list had been made for the three layouts and is gone with the field.

## Decision: Every experience has a short description, limited to 200 characters

- Status: Built 2026-12-04, frontend only
- Date: 2026-12-04
- Context: The list cards showed a description that no form asked for.
- Decision (owner): add a Description section as section 02 on every form, with a limit of 200 characters.
- Reasoning: Claude measured the mock descriptions (longest 172); the owner chose 200.
- Consequences: The backend needs a description column of at least 200 characters, validated in Laravel.

## Decision: Six detail layouts, driven by the same data as the forms

- Status: Built 2026-12-04, frontend only (not yet checked in the browser by Claude)
- Date: 2026-12-04
- Context: The owner designed a detail layout for each type in Stitch. The forms had since changed.
- Decision (owner): build all six; replace the old sample entries with the designs' six; the Entry record shows the designs' facts without repeating the first card; Edit opens each entry's own filled form with the type locked; dates show as month and year.
- Reasoning: Owner's choices, following Claude's recommendations.
- Consequences: Replaces the earlier detail page decisions (screenshot and certificate cards for every entry, the "Added / Not added" checklist). Where a design asked for something no form collects (Engagement, Team size, Job and Freelance Status, completion ticks, a timeline summary) it was left out. A sample entry has the form's shape, which is a likely starting point for the stored data; storage itself is still undecided.

## Decision: Date rules on the experience forms, and Profile waits for the backend

- Status: Built 2026-12-04, frontend only
- Date: 2026-12-04
- Context: A review found that an empty End date reads as "Present", that End could be earlier than Start, that a project's Status could contradict its dates, and that Profile shows no experiences.
- Decision (owner): keep the empty-means-ongoing rule and explain it with a hint; make the remaining month field a full date; limit the End date picker to the Start date onwards, with no warning message for now; allow a project's End date only when it is Live / Shipped, typed by hand until the server can fill it; leave Profile as it is until the backend.
- Reasoning: For the picker the owner expects it to be enough. For Profile, Claude pointed out that sample entries on the real Profile would look like the owner's own. No other reasons were given.
- Consequences: The browser limit is not a guarantee, so the server must check the order. An Archived project cannot hold an end date and therefore shows "Present".
- Change (owner, later the same day): Archived projects can have an End date; it is locked only while a project is "In progress".

## Decision: What an experience requires, and other choices before the backend

- Status: Built 2026-12-04 (forms and server). Storage and address were decided later that day (see below)
- Date: 2026-12-04
- Context: Eight questions had to be settled before designing the experiences table.
- Decision (owner): require title, description, start date and company or client (not on Projects), and a main field in a partly filled row; End date, Subtitle, Certificate and Link stay optional. About is 2,000 characters (replaces 1,200, and the earlier "no length limit"). Archived projects can have an End date. The limit stays at 15. Pictures are visible only to their owner for now, possibly public later. A cap on the number of tags waits for the backend. Storage and address are to be decided next.
- Reasoning: The required set is Claude's proposal (what the list card needs, so an entry can be saved quickly), agreed by the owner.
- Consequences: Laravel must repeat every rule, since the browser check can be bypassed. A gallery caption without an image is now refused by Save (the detail page can still display one). Public pictures later need a new access rule.

## Decision: Experiences are stored in one table with a JSON column, plus an image table

- Status: Built 2026-12-04 (tables, models, API and screens)
- Date: 2026-12-04
- Context: Four experience types (three freelance layouts) share some fields and differ in the rest; several carry pictures.
- Decision (owner, following Claude's recommendation): one `experiences` table with columns for shared and sortable fields and a `details` jsonb column for type-specific ones; one `experience_images` table with a row per picture. `type`, `kind` and `purpose` are plain strings.
- Reasoning: A wide table would be mostly empty and a table per type would repeat much code. A row per picture allows replacing, deleting and serving one without rewriting `details`, and keeps file paths apart from browser data. Strings need no migration for a new value.
- Consequences: The database does not check values or the contents of `details`, so Laravel must. Searching inside `details` is harder than on columns. Image files are not removed by the cascade.

## Decision: An experience's address carries its id and its name

- Status: Built 2026-12-04
- Date: 2026-12-04
- Context: The sample screens use a name in the address; stored entries need a lasting one.
- Decision (owner): `/experience/12-billing-console`. Only the id finds the row, among the signed-in user's own experiences; the name is built from the title.
- Reasoning: Readable, a rename does not break links, and no slug column or duplicate handling is needed.
- Consequences: An old name can remain in a saved link. Public clean addresses later would need a slug column.

## Decision: Build the experiences backend in small steps

- Status: Done 2026-12-04
- Date: 2026-12-04
- Context: The owner is learning PHP and Laravel while building.
- Decision: (owner) Seven steps: models; controller and handlers; validation; API; pictures; screens; seed data. Pause after each, give learning notes, continue only on the owner's word. Quick checks only, no test files.
- Reasoning: Each step stays small enough to understand.
- Consequences: No permanent tests cover experiences.

## Decision: Controllers stay thin; scoped lookups instead of a Policy

- Status: Built 2026-12-04; the screens await the owner's browser test
- Date: 2026-12-04
- Context: Every experience and picture belongs to one user.
- Decision: Work lives in services, rules in Form Requests and `ExperienceRules`; rows are found only through the signed-in user's relation. The API takes and returns the form's shape.
- Reasoning: Another user's id gives 404 with one line; the screens need no translation layer.
- Consequences: The limits exist in both Vue and PHP and must change together. The service throws an HTTP 409 itself.

## Decision: Server limits the forms do not have

- Status: Built 2026-12-04; the screens await the owner's browser test
- Date: 2026-12-04
- Context: Some tag lists have no limit on the form; "today" depends on the time zone.
- Decision: Cap unlimited tag lists at 30 of 40 characters (owner). A shipped project without an end date gets today's date in Asia/Kolkata (Claude).
- Reasoning: Stops oversized requests; the app is for India while Laravel runs on UTC.
- Consequences: The form does not show the cap; the server message does.

## Decision: Experience pictures are separate requests, redrawn and private

- Status: Built 2026-12-04; the screens await the owner's browser test
- Date: 2026-12-04
- Context: Pictures need replacing and serving one at a time.
- Decision: Save the experience, then send each changed picture. Every upload is redrawn as JPEG (at most 2048 px) by `ImageRedrawer`, shared with the profile photo, and served only to its owner.
- Reasoning: Simpler validation than one combined request; redrawing drops metadata and anything hidden.
- Consequences: A picture can fail after the entry is saved; the owner is then kept on the edit page. Stored size differs from the upload. PNG certificates become JPEG.

## Decision: Seed invented experiences into the owner's account

- Status: Done 2026-12-04
- Date: 2026-12-04
- Context: Realistic data was wanted for testing.
- Decision: (owner) Six entries in the owner's own account, not a demo account, with random photos from picsum.photos. The 3 shown on Profile were left for later.
- Reasoning: The owner's choice, against Claude's recommendation of a separate account.
- Consequences: Invented work sits in the real account until removed; ids are recorded for that. Photos do not match captions. PHP on this machine has no certificate bundle, so the run used Git's bundle for that command only; certificate checking stayed on.

## Decision: Services stay frontend-only, in memory, until the editor and backend are planned

- Status: Done 2026-12-09
- Date: 2026-12-09
- Context: The Services list was brought over from `C:\LancerSky_Frontend`, which kept services in the browser's local storage. LancerSky's other new screens were built against the backend.
- Decision: (owner) Sample data in a Pinia store in memory, with the same method names a later API would need; "Add service" and "Edit" shown disabled; the Service Editor screen and the backend come later.
- Reasoning: The owner wanted the screens designed first. A store with `byId`, `markUsed` and `remove` lets the API replace its bodies without touching the pages.
- Consequences: A refresh brings deleted services back; copy counts do not persist; nothing about services is stored on the server.

## Decision: Heavier body text in the light theme, not new colours

- Status: Done 2026-12-09
- Date: 2026-12-09
- Context: The owner found small thin text unclear in the light theme on all pages.
- Decision: Contrast was measured first (all light text colours pass 4.9:1 or better). Only the weight changed: body text 500 and default font smoothing in the light theme (`app.css`).
- Reasoning: The colours were already accessible; dark-on-light text with antialiasing looks thinner than light-on-dark. A weight change does not alter any colour token or the dark theme.
- Consequences: Light pages look slightly bolder everywhere. Small text sizes (13px, 12px) are unchanged and may be raised later if the owner still finds it small.

## Decision: Profile's three experiences are a position column on `experiences`

- Date: 2026-12-09 (owner chose from three options).
- Decision: A nullable `profile_position` (1 to 3) on `experiences`, unique per user, written when Edit profile is saved.
- Reasoning: It keeps the order the owner picked, lets the database refuse two entries in one place, and a deleted experience frees its place by itself. A yes/no flag would lose the order; an id list on `profiles` could hold stale ids and needs a profile row.
- Consequences: Saving the profile rewrites the places in one transaction (clear all, then assign). The Profile page reuses the experiences list instead of a second copy. The limit of 3 is checked in Laravel; the index only stops duplicate places.

## Decision: The services table keeps tags and key points as jsonb lists and drops the business problem

- Date: 2026-12-09 (owner confirmed the 12 fields).
- Decision: `services` has real columns for title, summary, description, solution, hook, pitch and `uses`, and two jsonb columns, `tags` and `points`. There is no `problem` column and no `position` column.
- Reasoning: Tags and points are only read and written as a whole list and never searched, so jsonb is enough (as `skills` on `profiles`); separate tables would add joins for nothing. The business problem was removed from the form and pages by the owner. The list shows oldest first, which `created_at` already gives.
- Consequences: Limits (1 to 8 tags, 4 to 6 points of 70 characters) are checked in Laravel, not by the database. Own ordering of services, or searching by tag, would need a column or an index later.

## Decision: The Services backend follows the experiences pattern, with an atomic copy counter and no limit

- Date: 2026-12-09 (owner chose "no limit" and the 7 steps).
- Decision: Services use the same layers as experiences (model, Form Requests, a handler class `ServiceCatalogue`, a resource, a controller, routes in `routes/web.php`). The "copied" count is a separate `POST api/services/{id}/use` that runs `increment('uses')` in the database; `uses` and `user_id` are not fillable. A user's id lookup goes through `$user->services()`, so another user's id is a 404, and the update request looks the row up before validating. There is no limit on the number of services. The three sample services were seeded into the owner's account by a seeder that refuses a second run.
- Reasoning: One pattern is easier for the owner to learn and keep. An atomic increment never loses a copy when two happen together, unlike reading the number and saving it back. Looking the row up first means a stranger cannot learn anything from validation messages. The owner works alone, so a cap protects nothing.
- Consequences: The page shows the count the server returns, so a failed count request does not change what is shown (a toast says the copy was not counted). Removing the seeded services is a manual step on the owner's request. If services ever need an order other than oldest first, a `position` column is needed.

## Decision: Leads use three tables, with the optional assessment as one jsonb column

- Date: 2026-12-11 (owner confirmed the 24 columns and the two extra tables).
- Decision: `leads` holds one row per lead, owned by a user, with `needs` and `assessment` as jsonb. Notes and the timeline are their own tables, `lead_notes` and `lead_activities`, without a `user_id`. The `LD-001` code is a per-user `number`, unique with `user_id`.
- Reasoning: The six assessment fields are optional and never filtered, so one jsonb column (24 columns) is simpler than six (29). Notes and history are lists that keep growing, so they get rows of their own instead of a jsonb column. Ownership follows from the lead.
- Consequences: Allowed values are checked in Laravel, not by the database. Every read of a note or entry must go through the signed-in user's lead. The planned directory `leads` table of the commercial v1.0 needs a different name.

## Decision: The leads API answers every change with the whole lead, and only the server writes the timeline

- Date: 2026-12-11 (owner approved the plans).
- Decision: Status, follow-up and notes have their own endpoints. Every change returns the whole lead with its notes and timeline. `lead_activities` has no controller: the server adds the entry as part of each change. The API takes the form's field names and `LeadResource` gives them back the same way.
- Reasoning: Replacing one stored lead keeps every screen in step with no second request. A timeline the browser could write could be faked. Matching names keep the screens simple.
- Consequences: The list sends every lead with its history, which is fine for one freelancer; paging would be needed for thousands. The allowed categories, towns and needs are written twice (`StoreLeadRequest` and `constants.js`) and must be changed together.

## Decision: The sample leads are removed everywhere; Home's other sample data stays

- Date: 2026-12-11 (owner chose).
- Decision: The Clients pages, Home's lead sections and the Services composer use only real leads. Nothing is seeded, so the register starts empty. Home's projects, tasks, activity, current clients, directory count and the notification badge stay as sample data.
- Reasoning: Those have no backend yet.
- Consequences: Home mixes real and sample content until those features are built.


## Decision: Blog posts are Markdown, rendered with markdown-it

- Status: Built 2026-12-12 (frontend only; posts in memory)
- Date: 2026-12-12
- Context: The write page needs a preview of the post body.
- Decision (owner): write posts in Markdown and add the `markdown-it` package. Raw HTML stays off and remote images are not loaded.
- Reasoning: Claude's recommendation; the older project used the same package. With raw HTML off, the output is safe to show as HTML.
- Consequences: If published posts are ever rendered on the server, PHP needs its own Markdown renderer with the same rules.

## Decision: Blog screens are built first from Stitch designs, with posts in memory

- Status: Built 2026-12-12, frontend only
- Date: 2026-12-12
- Context: The older project's Blog pages were crowded (a featured post, a side list and three category columns; a long side panel on the writing page).
- Decision (owner): redesign each page in Stitch and build it here, desktop only, with the app's own header, footer, colours and fonts: the list (latest post featured, the rest in a grid, the same filters), the writing page (writing left, settings in three cards right) and the reading page (few cards). No backend yet.
- Reasoning: The owner wanted pages that are easier to read and better organised. Keeping posts in a memory store lets every screen work before the database exists.
- Consequences: Anything written is lost on reload. The store's `add`, `update` and `remove` are where the API will go. Stitch exports are used for layout only: they load outside fonts, styles and images, and one invented its own theme.

## Decision: Blog posts are one table, with tags in jsonb and the cover as a file path

- Status: Built end to end 2026-12-13; checked by the owner
- Date: 2026-12-13
- Context: The Blog screens keep posts in memory; the backend needs a place for them.
- Decision (owner approved the 14 columns): one `posts` table owned by a user. `tags` is a jsonb list, `cover_path` holds the path of the image file, `excerpt` and `body` are nullable so a draft needs only a title and date, and neither reading time nor a slug is stored.
- Reasoning: Tags are read and written as a whole list, as `skills` and service `tags` are. An image kept in the row would make every list query heavy. Reading time can be worked out from the body, and the address is `/blog/<id>`.
- Consequences: Allowed values, the publish requirements and the limits must be checked in Laravel. Managing tags on their own would need a table later; public readable addresses would need a slug column.

## Decision: Blog covers are private files sent with the post, and the Blog's sample data is removed

- Status: Built 2026-12-13; checked by the owner
- Date: 2026-12-13
- Context: The write page already had a cover box, the screens ran on sample posts, and other pages still use sample data.
- Decision (owner): build cover upload together with connecting the screens; remove only the Blog's sample data (posts and cover pictures); Home's samples stay until those features exist. The controller does each post action itself, with no handler class.
- Reasoning: Without upload a chosen cover would silently be lost. Covers follow the profile photo: redrawn, stored privately, readable only by the owner. One multipart request saves the text and the image together, so no half-saved post exists; PHP reads files only from a POST, hence `_method=PUT`.
- Consequences: `PostCoverService` and `AvatarService` are nearly the same and could be merged. Publishing posts to other people would need a new access rule for covers. Files are not removed when a user row is deleted. The removed pictures remain in Git history.
- Change (2026-12-13, after testing): saving and deleting a post lock its row in a transaction and read it again. Without this, saves at the same moment each replaced the same old cover and left files behind. The image is redrawn before the lock, so it is held briefly. NUL characters were first removed in `StorePostRequest`; see the next decision.
- Change (owner, later the same day): the nine old sample posts were put into the database by a seeder, so the Blog has content during development. The SVG covers were rendered to PNG, because the server accepts only JPG and PNG.

## Decision: NUL characters are removed from all input by one global middleware

- Status: Built 2026-12-13
- Date: 2026-12-13
- Context: PostgreSQL silently dropped the text after a NUL character. It was found on the Blog and also affected leads and other forms.
- Decision (owner: fix it everywhere): `RemoveNulCharacters` cleans every request before trimming and validation. Passwords are left as typed, and a new password containing a NUL is refused.
- Reasoning: One place covers present and future forms; cleaning in each Form Request would be forgotten. Changing a password's characters could make a wrong one match, and bcrypt cannot hash a NUL.
- Consequences: No field can hold a NUL. Text cut off before this change cannot be recovered.

## Decision: A plain global header with an underline for the current page

- Status: Built 2026-12-13, frontend only (not yet checked by the owner)
- Date: 2026-12-13
- Context: A border around almost every header item made it read as a grid of boxes.
- Decision (owner chose the style from three): no dividers, plain text links, a bar under the current page. The boxed theme switch became one button in the header, and the city moved from the header into the account menu.
- Reasoning: The owner wanted a professional, clean header. The last two changes were part of the approved plan to reduce what the bar holds.
- Consequences: The height stays 52px. Nav links have their natural width, replacing the equal widths of 2026-12-01. Square corners and the colour tokens are unchanged.

## Decision: The Library is built first with sample works, and the owner picks what is featured

- Status: Built 2026-12-13, frontend only (not yet checked by the owner)
- Date: 2026-12-13
- Context: The Library is to show the owner's logos, thumbnails, videos and images for their own marketing. A list view was designed in Stitch.
- Decision (owner approved the plan): build the list first with sample data. The owner marks up to 3 featured works (Claude's recommendation, instead of the newest). Every card has the same frame size. A work never appears twice on the page.
- Reasoning: Marking keeps the best work on top. Equal frames keep square logos and wide thumbnails aligned.
- Consequences: The backend will need a featured mark with an order, a limit of 3, and storage for pictures and video, which is not decided. The page is behind login, so clients cannot see it.

## Decision: A Library work has five fields, and one page adds and edits it

- Status: Built 2026-12-13, frontend only (not yet checked by the owner)
- Date: 2026-12-13
- Context: The list page had been built with an image type, client names and tags.
- Decision (owner): only category, type (logo, thumbnail, video), title, tagline and one upload; images up to 10 MB (JPG, JPEG, PNG), video up to 100 MB (MP4). The same page edits a work. The list was trimmed to match. The title and tagline limits (80, 120) were Claude's proposal.
- Reasoning: The owner wants nothing more than these.
- Consequences: No client name or tags are stored. The year shown comes from the date added. A backend will need higher PHP upload limits for 100 MB video.


## Decision: New forms follow the app form layout, even from a Stitch design

- Status: Applied 2026-12-13 (Library add and edit)
- Date: 2026-12-13
- Context: The first Stitch design of the Library form stacked every field in one narrow card in the middle of the page.
- Decision (owner): use the layout of the other forms: top strip, title card, numbered section cards across the width and a sticky bar. The two section cards are the same height.
- Reasoning: One card for every field broke the app's layout theme.
- Consequences: Design prompts must describe this layout.

## Decision: The Library detail page has likes, comments and share, frontend only for now

- Status: Built 2026-12-13, frontend only (not yet checked by the owner)
- Date: 2026-12-13
- Context: The list's "View" did nothing.
- Decision (owner): the work large with its details and Like, Comment and Share beside it; below, comments (2/3) and more work (1/3). The equal 2/3 and 1/3 split on both rows was Claude's proposal in the approved plan.
- Reasoning: The owner's wish for how the work is presented.
- Consequences: The page is behind login, so only the owner can like or comment, and a shared link opens only for them. Comments from others need a public Library or client accounts, which must be decided before the backend.

## Decision: Sharing a Library work uses a small pop-up of share links, with no new package

- Status: Built 2026-12-13, frontend only (not yet checked by the owner)
- Date: 2026-12-13
- Context: Share only copied the link. The owner showed a pop-up of round icons as the model.
- Decision (owner): icons for Copy link, Instagram, WhatsApp, X, Facebook and More (WhatsApp replaced Threads), in the app's square style. Claude used each site's public share address, the system share panel for More, and copy-then-open for Instagram, which offers websites no share page.
- Reasoning: Plain links need no accounts, keys or third-party scripts. The `simple-icons` package was proposed for the logos, but its install was blocked, so the marks are simple drawings in the component.
- Consequences: The logos are not the official ones. The link needs sign-in and points at the owner's computer, so nobody else can open it and no site can show a preview until the app is hosted and the Library is public.

## Decision: Library works are one table, with the featured place as a column

- Status: Table built and migrated 2026-12-13
- Date: 2026-12-13
- Context: The Library screens keep works in memory; the backend needs a table.
- Decision (owner approved the 13 columns): one `works` table, one file per row, the file's path and details in the row, and `featured_position` (1 to 3) instead of a yes/no mark. Likes and comments are left out until it is decided who may like and comment.
- Reasoning: The same pattern as `profile_position` on experiences: it keeps the order and lets the database refuse two works in one place.
- Consequences: Allowed values, file rules and the limit of 3 are checked in Laravel. Deleting a row does not delete its file.

## Decision: Library files are stored as uploaded, not redrawn

- Status: Built 2026-12-13 (handlers, resource and routes; the screens are not connected)
- Date: 2026-12-13
- Context: Profile photos and blog covers are redrawn as JPEG, which has no transparency.
- Decision (owner): keep Library images and videos exactly as uploaded, on the private disk, after checking the extension, the real content type and the size.
- Reasoning: A transparent PNG logo stays transparent and nothing loses quality.
- Consequences: Hidden data such as camera location stays in the file; this must be revisited before the Library is made public.

## Decision: The connected Library starts empty, with likes and comments only shown

- Status: Built 2026-12-13 (not yet checked by the owner)
- Date: 2026-12-13
- Context: The screens held 14 invented works, likes and comments in memory; only works have a table.
- Decision (owner): start empty and delete the sample data and artworks; Like and Comment are shown but do nothing. PHP's upload limits were raised to 100M per file and 110M per request.
- Reasoning: The owner wants only real work in the Library. Who may like and comment is not decided.
- Consequences: The samples remain in Git history. The new PHP limits apply to every PHP project on this computer and must be set on the host.

## Decision: Library sample works use stock photos and drawn logos, not Pinterest images

- Status: Done 2026-12-13
- Date: 2026-12-13
- Context: The owner asked for 20 posts with images downloaded from Pinterest.
- Decision (Claude, told to the owner): do not take Pinterest images. `WorkSeeder` draws ten logos with invented names and takes ten photos from picsum.photos.
- Reasoning: The pictures belong to others, Pinterest does not allow automated downloading, and the Library presents works as the owner's own.
- Consequences: No video samples (no video tool on this computer). The seeded works are removed only on the owner's say-so, and before the Library is shown to anyone.

## Decision: Experience is in the header and Browse in the account menu

- Status: Built 2026-12-13
- Date: 2026-12-13
- Decision (owner): swap the two. Experience takes Browse's place in the header, drawer and footer; Browse moves to the account menu.
- Reasoning: None given.
- Consequences: The Experience pages highlight their header item; Browse highlights none.

## Decision: Header order, with Projects back as a static item

- Status: Built 2026-12-13
- Date: 2026-12-13
- Decision (owner): Home, Clients, Services, Experience, Projects, Library, Blog. Projects does nothing for now.
- Reasoning: None given.
- Consequences: Brings back the Projects item removed on 2026-12-04, without a page. What it will show is not decided.

## Decision: Home's calendar card follows a server clock

- Status: Built 2026-12-13
- Date: 2026-12-13
- Context: The card read the device's clock, said IST whatever the zone, and did not change at midnight.
- Decision (owner): take the time from the server and show a running clock. The server is asked occasionally, not every second.
- Reasoning: One trusted time, shown in India time, without constant requests.
- Consequences: The app still runs on UTC. Follow-ups, deadlines and tasks on Home still use the device's date.

## Decision: "Saved" in the account menu

- Status: Built 2026-12-13, static
- Date: 2026-12-13
- Decision (owner): add "Saved" after Browse in the account menu.
- Reasoning: None given.
- Consequences: It does nothing; what it will hold is not decided.

## Decision: Daily tasks expire at midnight in India and are deleted

- Status: Built end to end 2026-12-13; checked by the owner (the message not yet seen on a new day)
- Date: 2026-12-13
- Context: The Daily note card keeps nothing. The owner wants each day's tasks written that day and gone afterwards, with a message.
- Decision (owner approved the plan): one row per task in `daily_tasks`; a task is valid only on its `task_date` in India; older ones are deleted when Home is next opened, after counting them for the message.
- Reasoning: Rows keep ticking and removing single tasks simple and safe. Deleting on opening needs no scheduled job on a computer that is not always on.
- Consequences: Nothing carries over and past tasks cannot be looked back at.

## Decision: The expiry message is a closable band on the Daily note card

- Status: Built 2026-12-13
- Date: 2026-12-13
- Decision: after older tasks are deleted the card says how many were done and not finished, until it is closed. The card follows the server clock's date, so it also happens at midnight with Home open.
- Reasoning: The owner asked for a message; the card is where the tasks were.
- Consequences: The message is not stored: reloading the page before reading it loses it.

## Decision: Home counts Opportunities, Won and Lost, in the browser

- Status: Built 2026-12-13
- Date: 2026-12-13
- Context: Home showed Saved leads, Contacted and Won.
- Decision (owner): show Opportunities, Won and Lost. Claude defined Opportunities as leads still being worked on and left "Not Interested" out of Lost. The owner chose to add no link and no server-side count.
- Reasoning: The leads are already loaded for the rest of Home, so counting them needs no new request.
- Consequences: The totals change when a lead's stage changes. With thousands of leads, counting on the server would be better.

## Decision: Likes and comments are two shared tables that allow visitors without accounts

- Status: Built end to end for the owner 2026-12-13 (tables, models, controllers, routes and both detail pages); visitor use is not built
- Date: 2026-12-13
- Context: The owner wants likes and comments on Library works and blog posts, and never wants people to make accounts. Everything stays behind login until the app is fully built, then becomes partly public.
- Decision (owner approved the columns): polymorphic `likes` and `comments` tables; a row is the owner's (`user_id`) or a visitor's (`visitor_hash`, plus a typed name on comments, approved by the owner).
- Reasoning: One pair of tables serves both kinds of content, and the visitor columns avoid a later change.
- Consequences: The database cannot clean up likes and comments of a deleted work or post. A visitor who clears cookies can like again. Public pages, the cookie, spam protection and cleaning hidden data from uploaded files are needed before anything is public.

## Decision: Comments are written in a centred dialog and listed plainly on both detail pages

- Status: Built 2026-12-13; connected to the server the same day (not yet checked by the owner). The point about the typed name is replaced by the decision below on the owner's name
- Date: 2026-12-13
- Context: Blog posts and Library works need the same way to read and write comments.
- Decision (owner): on the Blog, Like, Comment and Share in a sidebar row with a plain list below, no card and no open comment box; the Library page uses the same list beside More work. A name is required. The dialog was Claude's recommendation over a small pop-up. The owner's avatar is always blue, others grey.
- Reasoning: A dialog has room for two fields, works on a phone and serves replies too; one component keeps both pages alike.
- Consequences: The owner's photo is not shown beside comments. Telling the owner apart by the typed name is only safe while nothing is saved; the server must decide from the login.

## Decision: The signed-in owner always comments under their own name

- Status: Built 2026-12-13
- Date: 2026-12-13
- Context: The dialog's name was editable while comments were only in memory.
- Decision (owner): once saved, the owner's comments are always theirs; the name is shown locked. The invented sample comments were removed. Delete beside Reply was Claude's addition in the approved plan.
- Reasoning: Only the owner can sign in, and a comment under another name could later pass for a real person's.
- Consequences: Visitors' typed names need the server to accept `name` when pages become public.

## Decision: Notifications behind the header bell replace Home's activity card

- Status: Card removed 2026-12-13; built for likes 2026-12-16 as a panel, not a page (see the last decisions)
- Date: 2026-12-13
- Context: Home's Activity card showed invented likes, comments and shares. The header already has a bell with a sample count.
- Decision (owner): remove the card from Home for now, and record the bell and Laravel's built-in `notifications` table as the way to show this. The Notifications page, the built-in notifications and building them together with public pages were Claude's recommendation.
- Reasoning: A like or comment is news to be read and opened, which needs read and unread; a card has neither. Laravel's notifications give both ready-made. The other way, querying `likes` and `comments` with a "last read at" column, is smaller but less flexible.
- Consequences: Until others can like or comment, such a page would be empty, and the owner's own actions should not notify them. An unlike does not remove a sent notification by itself. Shares are not recorded anywhere.

## Decision: The Projects page holds every coding project, with no limit

- Status: Decided, not built
- Date: 2026-12-14
- Context: "Projects" has been a static header item. Experiences are capped, and Blog posts and Library works already have pages.
- Decision (owner): the Projects page shows every done or ongoing coding and web project (websites, apps, SEO, frontend design and the like), with no limit; no blogs or Library works. It has add, edit, delete, status changes, like, comment and share, and feeds Home's "running projects" card.
- Reasoning: Experiences hold only a limited selection; the Projects page is to show all of the owner's project work in an organized way.
- Consequences: A list with no limit will need filtering and probably paging. The "Projects" experience type overlaps with this page, and how they relate is not decided. Who besides the owner may like and comment follows the existing likes and comments decision.

## Decision: The experience limit goes down from 15 to 10

- Status: Built 2026-12-15 (server and screens)
- Date: 2026-12-14
- Context: The limit was 15.
- Decision (owner): at most 10 experiences. This replaces the earlier limit of 15.
- Reasoning: Not stated.
- Consequences: The number is written in `Experience::MAX_PER_USER` and `resources/js/data/constants.js`, which must change together. The owner's account held six seeded entries, so nothing should need removing (not re-checked). Done on 2026-12-15 in both places; the 409 message and every wording on the Experience pages read the constants. The owner's six entries are under the limit. A user already above 10 (none exists) would keep their entries but could add no more.

## Decision: Projects have three statuses, four types and one featured project

- Status: List page built 2026-12-15, frontend only
- Date: 2026-12-15
- Context: The Projects page had no fields, statuses or layout.
- Decision (owner): statuses In progress, Live / Shipped and Archived; types Website, App, SEO and Design; one featured project shown large, the others as full-width rows with the screenshot on the left; a detail page per project. The list is built first with sample projects in memory.
- Reasoning: Not stated beyond the choices. Claude recommended sample data so the screen can be compared with its design.
- Form rules (2026-12-15, proposed by Claude, accepted with the plan): title 80, brief 300, 8 technologies, explanation 20,000 characters; an end date is required for Live / Shipped and Archived and absent while In progress.
- Consequences: Home's sample card uses other statuses and will follow these when connected. The featured mark needs a database rule allowing one per user. The samples must be removed when the backend is connected.

## Decision: Projects are one table, with the featured mark as a nullable boolean

- Status: Built and in use 2026-12-15
- Date: 2026-12-15
- Context: The Projects screens keep samples in memory; the backend needs a table.
- Decision (owner approved the 16 columns): one `projects` table owned by a user, `tags` as jsonb, and `is_featured` that is `true` or null, unique with `user_id`. Likes and comments use the shared tables.
- Reasoning: Null values do not clash in a unique index, so the database itself allows only one featured project per user, without changing another table.
- Consequences: Code must store null, never `false`, and clear the old featured project before marking a new one. Allowed values and limits are checked in Laravel. Deleting a row does not delete its screenshot file.

## Decision: Project screenshots use the blog cover service

- Status: Built 2026-12-15 (controller only; no routes yet)
- Date: 2026-12-15
- Context: A project's screenshot needs the same handling as a blog cover.
- Decision (Claude, in the approved plan): reuse `PostCoverService` unchanged; both kinds of file live under `covers/{user}/`.
- Reasoning: A second, near-identical service would add code to read and keep in step.
- Consequences: The class name says "post" while it serves both; renaming it, or giving projects their own folder, is a later choice.

## Decision: The Projects pages are connected end to end, with 10 seeded projects and no seeded reactions

- Status: Built 2026-12-15; the three pages checked by the owner in the browser (fine)
- Date: 2026-12-15
- Context: The three Projects screens ran on in-memory samples while the table, API and likes and comments support existed.
- Decision (owner): connect all three screens, including likes and comments, and seed the 10 sample projects into the real account. Claude chose to seed no likes or comments and to delete the samples file.
- Reasoning: The owner wanted to try the real flow with content. Invented likes and comments would pass for other people's reactions, and the owner removed such samples from the Blog and Library.
- Consequences: Like and comment counts start at zero. The seeded projects are removed only on request. Comments reuse `stores/comments.js`, and the list's comment count is refreshed whenever the list is opened.

## Decision: "Newest first" on the Projects list means the day a project was added

- Status: Built 2026-12-15; the owner checked the Projects pages afterwards (fine)
- Date: 2026-12-15
- Context: The list first sorted by start date. The owner added a project ("Test", started 2025-12-12) and expected it first, but three 2026 projects ranked above it.
- Decision (owner, from three options): Newest and Oldest first sort by when a project was added, as the Library does. Title A to Z is unchanged.
- Reasoning: A project just added is the one the owner looks for. The start date stays on every project and page.
- Consequences: The list's order differs from the server's (`User::projects()` still orders by start date); the screen sorts for itself, using the id, which only grows. Ordering by start date would need a new sort option.

## Decision: Home lists only running projects, in a card with more detail

- Status: Redesigned 2026-12-15 on sample data, then connected to the real projects the same day
- Date: 2026-12-15
- Context: The card listed every sample project (planned, in review, on hold) as a two-line row with a status chip.
- Decision (owner): list only running projects and show enough about each to be useful. Claude defined "running" as status In progress (the Projects page has no other active status) and chose the contents: screenshot, name, type, time running, brief, technologies, reactions and live link.
- Reasoning: Finished and archived work is on the Projects page; the status chip would be the same on every row.
- Consequences: The sample data has the real projects' shape, so connecting is a change of source and a filter. A row's name opens the project only after connecting (sample ids are not real). Home's other statuses (Planning, In review, On hold) no longer appear anywhere.

## Decision: The Profile's Running and Completed tiles count real projects

- Status: Built 2026-12-15 (not yet checked by the owner in a browser)
- Date: 2026-12-15
- Context: The Profile's Stats tiles showed 00 "until leads and projects exist". Projects now exist.
- Decision (owner chose from three options when connecting Home's card): Running counts projects In progress and Completed counts projects Live / Shipped; archived projects are in neither. Clients and Connections stay 00.
- Reasoning: The mapping follows the three statuses and what the tile notes say ("Active projects", "Delivered projects"). Clients would need the leads counted, which was not asked for.
- Consequences: The tiles are counted in the browser from the same projects the Projects page loads. Archived work disappears from both tiles; a separate tile would be needed to show it.

## Decision: A list page is kept alive while the owner is in its section

- Status: Built 2026-12-16 (not yet checked by the owner in a browser)
- Date: 2026-12-16
- Context: Opening a record from a list and coming back (Cancel, Save, a backlink) rebuilt the list: the Clients page lost its selected record, and after a Save its filters; the other lists lost their filters, search, sort and "Load more".
- Decision (owner): every list should come back exactly as it was left, for those three ways of returning. Claude chose to keep the list component alive (Vue's `KeepAlive`) while the current page belongs to its section, to remember the list's address and scroll in the router, and to forget them when the owner leaves the section.
- Reasoning: Keeping the component keeps all its state with no per-page saving code, and covers filters, selections and everything added later. Saving each page's filters by hand would need new code in six places and miss new state.
- Consequences: A list is reloaded when shown again, so changes made on a record's page appear at once. Scrolling boxes inside a list are restored by a helper, best effort. The same behaviour applies when the owner uses the header link from a page of the section. A new list in a section must be added to `KEPT_LISTS`.


## Decision: Record pages open at once with a skeleton, and the record is checked after it loads

- Status: Built 2026-12-16 (not yet checked by the owner in a browser)
- Date: 2026-12-16
- Context: Detail and edit pages were held back by the router until their list had loaded, so the old page stayed on screen and a loading skeleton could never show.
- Decision (owner): these pages render at once with a skeleton. Claude put the check in one wrapper (`router/recordGate.js`) around each real view instead of changing the twelve views.
- Reasoning: The views assume their record exists when they are created (forms copy it into their fields). A wrapper keeps that true, keeps the same outcomes (unknown id or unloadable list goes back to the list, so an edit form never saves a new record by mistake) and needs no change in the views.
- Consequences: The list is asked again each time a record page opens; what is stored shows meanwhile with no skeleton. A new record page is added with `gated(...)` in `router/index.js`. A page that loads only on a direct visit now shows its skeleton in the same place the old wait happened.

## Decision: A page's skeleton covers everything between the header and the footer

- Status: Built 2026-12-16 (not yet checked by the owner in a browser)
- Date: 2026-12-16
- Context: The first version put skeletons only under each page's title card, so the strip, title card, counts, filters and stat tiles showed at once (with zeros or placeholders on Home and Profile).
- Decision (owner): the skeleton covers the whole main area, every component, top to bottom; the header and footer never show one. Claude made each view swap its whole root between a page skeleton and the real page, only on a store's first load.
- Reasoning: One root at a time keeps `KeepAlive` working and needs no per-card loading states; first-load only means a kept list returns instantly.
- Consequences: A page skeleton must mirror its page's layout (a new page needs its own); real titles and buttons are not shown while loading. The add-new forms for project, post, work and lead, Browse and the sign-in screens have no data to wait for and show at once.

## Decision: A skeleton shows on a page's first load only

- Status: Built 2026-12-16 (the owner asked why Clients and Library showed none; not yet checked again in a browser)
- Date: 2026-12-16
- Context: Stores keep their data for the whole browser session and `App.vue` and Home load some of it early (the profile at sign-in, the leads on Home), so a page opened later often has its data already.
- Decision: Claude made the skeleton appear only while a page's stores have nothing stored and are still loading (`composables/useFirstLoad.js`), and not on every visit. The owner was offered "on every visit" and has not chosen it. Pages whose data comes from several stores wait for all of them (Home: leads and projects; Profile: profile, experiences and projects; record pages with comments: the list and the thread).
- Reasoning: Lists are kept alive so they return exactly as they were left (see "A list page is kept alive"); a skeleton on every return would undo that.
- Consequences: A reload of the tab shows the skeleton on the page you are on; moving between pages whose data is stored shows no skeleton. If the owner wants it on every visit, `useFirstLoad` is the one place to change, and kept lists would flash a skeleton on return.

## Decision: Notifications are a panel under the bell, not a page

- Status: Built 2026-12-16
- Date: 2026-12-16
- Context: A full page had been planned. Only a few notification types can exist at launch.
- Decision (owner): a dropdown panel with one tile per notification (a heading and a line). Claude recommended it.
- Reasoning: A page would be mostly empty, and a panel can be read without leaving the current page.
- Consequences: No history view. A "See all" page can be added if the panel gets cramped.

## Decision: A like notifies through Laravel's database channel, including the owner's own for now

- Status: Built 2026-12-16 (not yet checked by the owner in a browser)
- Date: 2026-12-16
- Context: Only the owner can like anything until there are public pages.
- Decision (owner): their own likes notify them for now, so the flow can be seen; the sample tiles of the unbuilt types are hidden. Claude chose to store one row per like, group them when listing, and remove the row on unlike.
- Reasoning: One row per like fits visitors later without a change of shape.
- Consequences: This sets aside, for now, the earlier note that the owner's own actions should not notify them; it must apply again with public pages. A title is kept as it was when liked. Likes made before this have no notification.

## Decision: Time-based notifications come from scheduled commands, with one shared expiry rule

- Status: Built 2026-12-18 (checked by Claude in a rolled-back transaction; not yet seen by the owner in a browser)
- Date: 2026-12-18
- Context: Follow-up reminders and expired daily tasks are caused by time, not by a click.
- Decision (owner chose between a scheduled command and checking when the bell loads): scheduled commands, `followups:remind` every 15 minutes and `tasks:expire` at 00:05 India time, with `schedule:work` added to the dev processes. Claude moved the expiry rule into `Support/DailyTaskExpiry` so the command and the task list share it, and made the reminder skip follow-ups that already have a notification.
- Reasoning: Writing from a read request would mix the two and only fire when the app is opened; the scheduler is Laravel's own way and works with the app closed.
- Consequences: The scheduler must run wherever the app runs (cron `schedule:run` in production). The first run notifies every follow-up already overdue, once each. Shares and client messages stay hidden until shares are recorded and client accounts exist.

## Decision: The bell refreshes on its own, and like and comment tiles open the thing

- Status: Built 2026-12-18 (not yet seen by the owner in a browser)
- Date: 2026-12-18
- Context: The badge only appeared after the bell was clicked (the list was read on page change and on opening). The owner also wanted a comment tile to say which post it was on and tiles to open the thing.
- Decision (owner): the badge appears when the event happens; like and comment tiles name the thing ("Post: Title") and link to its detail page; other types later. Claude chose refresh-after-change plus a 30-second poll over a push channel.
- Reasoning: Refreshing after the app's own writes is instant for the owner's actions; polling covers the scheduler; no websocket server is needed for one user.
- Consequences: One extra small request every 30 seconds while the tab is visible. Real-time push can replace the poll if visitors need it.

## Decision: The bell panel has a New and a Marked Read state, designed in Stitch first

- Status: Built 2026-12-19 (backend tested; the panel not yet seen by the owner in a browser)
- Date: 2026-12-19
- Context: Opening the bell marked every notification read at once, so nothing was ever "new" on screen. The owner asked for new notifications to be highlighted, with New and Marked Read buttons at the bottom of the panel. A first panel built from that request was rejected as a design; the owner then had a Stitch state board made from a master prompt Claude wrote (`designs/stitch_lancersky_notification_panel_ui.zip`) and asked for a rebuild using every state on it.
- Decision (owner): a notification becomes read by a click on its tile, a per-tile "Mark as Read" button or "Mark all Read" (opening the bell marks nothing). Marked Read shows the last 6 months, newest first, 10 at a time, loaded when the list is scrolled (no button). Frontend only was asked for, except one small backend field: each entry carries its time (`at`, and `overdue` on follow-ups) so tiles can show "18m ago" and Marked Read can show Today / Yesterday / date headings. The Offline state is live (from the browser). Share and Client Message tiles are not built. Read notifications older than 6 months are left in the table (no pruning; nothing is deleted without the owner's say-so). A permanent PHP test file for the backend was chosen over a throwaway check.
- Reasoning: Read and unread are what makes a notification panel useful, and marking by id keeps one grouped tile ("3 new likes") one action. Grouping before slicing means a tile is never split across two pages. The server decides "overdue" in India's date, so the page does not guess. The design was settled in Stitch before more code, because the first build was rejected.
- Consequences: The read tab loads every read row of the last 6 months and slices them in PHP, fine for one user; real paging would be needed if that grew. The New tab holds at most 100 unread rows. Deleting a work, post or project now also removes its comment notifications (a gap found by the tests; before, they left tiles that opened a missing page). With public pages, the owner's own likes and comments must stop notifying them (already listed in `TASKS.md`).

