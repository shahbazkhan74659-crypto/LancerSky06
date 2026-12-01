# Architecture

> **Status (2026-12-01): restart.** The app is being rebuilt from scratch. **Built:** the Laravel + Vite + Vue 3 + Tailwind base with a starter component, and the **authentication backend** (password sign-in, forgotten-password code, `me`, logout, login lock, `user:password`), connected to the PostgreSQL database `lancersky06` and tested on SQLite and PostgreSQL. No sign-in screens. **Everything else below is the intended design (planned), not built**, unless it says it exists. Present-tense wording describes how it should work. Reasons are in `DECISIONS.md`. Design references named `SDesign/` are in `C:\FreelanceApp\SDesign`.

## Stack

- **Backend (exists):** Laravel 13.44.1 on PHP 8.5.12, the main system, in `C:\LancerSky`.
- **Frontend (exists):** Vue 3 (`vue` ^3.5.46) with `@vitejs/plugin-vue`, Vite 8, `laravel-vite-plugin`, Tailwind CSS 4. **(planned):** `axios` and `vue-router`. No Pinia.
- **Database:** PostgreSQL, accessed only by Laravel. The database is `lancersky06`. Supabase, if used, only as the Postgres host (Storage and other extras only when a clear need appears).
- **Email:** Gmail SMTP in development; SendGrid in production **(planned, not set up)**, switched by environment config.
- **Web server (planned):** Nginx only if needed. Hosting is not decided.
- **Dev servers:** `php artisan serve` (port 8000) and `npm run dev` (Vite). A leftover `public/hot` file without a running Vite server makes the page load blank. To view the app on a phone through a tunnel, serve the built assets (not Vite); Laravel does not trust proxy headers, so HTTPS has to be signalled by the server (for ngrok, use a temporary router script outside the repository).

## Project Structure

```text
C:\LancerSky
├── Project Docs/  → this documentation system
├── app/           → only the auth classes listed under Backend exist so far; the full design: Http/Controllers (Auth/SessionController, Auth/PasswordResetController, MeController, ProfileController,
│                    ExperienceController, AvatarController), Http/Requests, Http/Resources
│                    (UserResource, ExperienceResource), Mail/OtpMail, Models (User, Profile,
│                    Experience, OtpCode), Services (OtpService, AvatarService),
│                    Services/PasswordResetVerification, Exceptions/OtpCooldownException,
│                    Console/Commands/SetUserPassword, Providers/AppServiceProvider (rate limiters)
├── database/      → migrations, factories, seeders
├── routes/        → web.php (the Vue shell and the JSON endpoints), console.php
├── resources/     → css/app.css, views/app.blade.php (Vue shell), views/mail/otp.blade.php,
│                    js/ (app.js, App.vue; planned: router.js, lib/, layouts/, components/, pages/, composables/)
├── storage/       → (planned) uploaded certificates and profile images under app/private
└── tests/         → Feature: OtpService, OtpMail, Login, PasswordReset, SetUserPassword, AppShell
                     (exist); Profile, Experience, Avatar (planned)
```

- The root `CLAUDE.md` and `AGENTS.md` are Laravel-generated bootstrap files (they ask to install Laravel Boost). They are not project rules; the rules are in `Project Docs/CLAUDE.md`.
- **Editor settings:** set `css.lint.unknownAtRules` to `ignore` in `.vscode/settings.json` for Tailwind 4's `@source`.
- **Git:** repository at `C:\LancerSky` (branch `main`), remote `origin` is `shahbazkhan74659-crypto/LancerSky06` on GitHub (HTTPS). `.env`, `vendor/`, `node_modules/` and `public/build/` are ignored; `Project Docs/` is tracked.

## Components and Boundaries

- **Vue talks only to the Laravel API.** It never reads the database directly.
- **Laravel owns** auth, OTP, sessions, profiles, experiences, uploads, rate limits, lead CRUD, search, moderation, reports, slot booking, contact locking, admin actions and scheduled jobs.
- **Single URL for sign-in:** both sign-in screens share `/`; the URL changes only on signed-in pages.
- **Server first:** a sign-in screen changes only after the server has accepted the step.
- The session cookie needs the frontend and API on the same parent domain. Vue is served by the same Laravel site.

## Frontend

**(planned)** Only `app.js` (mounts the app) and `App.vue` (a starter component) exist.

All paths are under `resources/js/`.

### Start-up, routing and API calls

- `app.js` awaits `loadSession()` (`GET /api/me`) before mounting, so a signed-in visitor never sees the sign-in screen flash. `App.vue` is a `<RouterView />`. `views/app.blade.php` is the shell; a small inline script in its head sets `data-theme` before anything is drawn.
- `router.js`: `/` (`SignInFlow`), `/home` (`HomePage`), `/profile` (`MyProfilePage`); unknown paths go to `/`. **Locked by default:** every route except sign-in needs a logged-in user, including routes added later; `/` redirects to Home when already signed in. The session is checked again (`checkSession`) when moving between signed-in pages and when the tab becomes visible again; only a 401 signs the visitor out. `HOME_PATH` is the constant for `/home`; renaming it also needs `routes/web.php`.
- `lib/http.js`: one axios instance (`withCredentials`, `Accept: application/json`; axios sends the CSRF header from the cookie) and `errorInfo(error)`, which turns any failure into `{status (0 = no answer), message, fieldErrors, retryAfter, cooldown}`.
- `composables/useAuth.js`: the only file that calls the auth API. Exports `user`, `loadSession`, `checkSession`, `signIn`, `sendResetCode`, `verifyResetCode`, `continueWithoutReset`, `resetPassword`, `logout` (always clears local state) and `errorText` (the screen message for an error). Calls return `{ok, ...}` and never throw; on 419 it fetches `/api/me` for a fresh CSRF cookie.
- `composables/useExperiences.js`: reads `GET /api/experiences`, with `loading`, `ready`, `failed` and `signedOut` states.
- `composables/useTheme.js`: the light or dark theme. Dark unless this browser has saved `light` (localStorage key `lancersky-theme`; works without storage, then until reload). The key and rule are repeated in the shell view. The device setting is not followed, and nothing is stored on the server.
- `composables/useSignIn.js`: in-memory `email` (never in the URL or storage), a one-time `notice` and `hasSwitchedScreens`.

### Sign-in screens

> A stage is shown only after the server has said yes. There is no sign-up, profile screen or stepper.

- `pages/SignInFlow.vue` shows `login` or `forgot`.
- `pages/LoginPage.vue` ("Welcome to LancerSky"): email, password, "Sign in" and "Forgot password?". Success fades out and opens Home; errors and notices use one message line.
- `pages/ForgotPasswordPage.vue`: one screen whose left side moves through stages, fading between them: **email** ("Send Verification OTP"), **code** (`OtpInput`, "Verify", resend countdown from the server, "Use a different email"; a cooldown answer also opens it), **success** (`SuccessCheck`, moves on after 1.7 s, 0.9 s under "reduce motion"), **choice** ("Go to Home" signs in; "Reset Password"), **password** (new and confirm, then screen 1 with a notice). An expired verification returns to the email stage. Success and choice are centred between the logo and the footer. "Back to sign in" is on every stage except success.
- Shared pieces: `TextField` (labelled input with icon) and `FormMessage` (the message line).
- The Terms of Service and Privacy Policy links are placeholders.
- **Layout:** `layouts/AuthLayout.vue` is a centred shell (form 5 of 12 columns, blue panel 7). With `fitScreen` (default), at 1024px and wider, it never scrolls and scales the card down to fit the window. The Stitch spec header bar is not built.
- **Same card on every screen (1024px and wider):** natural size 1100 x 583; the form column has a minimum height of 541px to hold it.
- **Phones and tablets (below 1024px):** no card and no scaling; the design is `SDesign/mobile_signin/code.html`. The blue panel is a header on top, one card (`FeatureCard`, a two-line summary) takes the place of the desktop's separate cards, the form fills the rest and the terms line sits at the bottom. The forgot-password screen uses the same arrangement. Mobile-only styles are the `max-lg:` classes and the unlayered media queries at the top of `app.css`.
  - `composables/useViewport.js`: `isMobile`, and `useKeyboard()`, which infers an open keyboard from `visualViewport`. While open, the header shrinks to the first pill and the terms are hidden; under 500px of visible height the logo, heading and subtext are hidden too.
  - Short screens: tighter gaps below 760px high, the header paragraph is hidden below 740px, below 500px (sideways) the whole screen scrolls, and otherwise the form area scrolls if it cannot fit (for example at 360 x 640).
  - The entrance uses `MOBILE_ENTRANCE` (40px, 28px diagonal, 120ms steps); the radar dot has outlined rings.
- **Components:** `BrandLogo` (logo and wordmark; `compact` for the header), `OtpInput` (six digit boxes with auto-advance, Backspace, arrows and paste; `disabled`, `error`, `focus()`), `FreeBadge`, `FeatureCard`, `ThemeSwitch`, `AppIcon` (inline SVG icons by name).
- **Effects:** left-column content fades out before a screen change (`useFadeOut`) and fades in on arrival; the old top-left badge drifts away as a fixed copy (`useGhostExit`) while the new one slides in; the blue panel's items slide in from shuffled directions (`useRandomEntrance`); screen 1's badge has a radar dot. Motion is switched off under "reduce motion".

### Signed-in pages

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

### Styles

- `resources/css/app.css` holds the neumorphic and glass classes (`@layer components`, including `profile-*` for the desktop Profile page and `profile-m-*` for the phone one), the phone sign-in media queries, the theme colours, body colours and the font, Plus Jakarta Sans (400 to 800), loaded through Laravel Vite's Bunny provider in `vite.config.js`.
- **Themes:** the top of `app.css` defines the named colours (`@theme static`: `ink`, `muted`, `brand`, `brand-fill`, `surface`, `popup`, `line`, `gloss` and others) with the light values, and the `--neu-*` shadow colours; `html[data-theme='dark']` swaps both. **New screens use these names (`text-ink`, `bg-surface`), not typed hex values**, or they will not change with the theme. The blue buttons, blue panels, phone bar and its white active pill, and their white text keep fixed colours. The OTP email has no dark version.
- **Global:** `html` and `body` never scroll, and no scrollbar is drawn anywhere; layouts scroll inside themselves.
- The Stitch screenshots and `code.html` files in `SDesign/` were the visual source; the `DESIGN.md` files there describe a style that was not used.

## Backend

**Built so far:** `Auth/SessionController`, `Auth/PasswordResetController`, `MeController`, the four auth Form Requests and `NormalizesEmail`, `UserResource` (`id`, `email`, `email_verified_at`, `created_at` only; `needs_profile` and `profile` come with the profile feature), `OtpService`, `PasswordResetVerification`, `OtpCooldownException`, `OtpMail`, `SetUserPassword`, the `User` and `OtpCode` models, rate limiters, and the login lock in `routes/web.php`. The profile, experience and avatar parts below are planned.

### Configuration

- **Database:** local PostgreSQL service on `127.0.0.1:5432`, database `lancersky06`, user `postgres`. `config/database.php` reads `PG_USERNAME` and `PG_PASSWORD` for `pgsql` (see `DECISIONS.md`).
- **`.env`:** `APP_NAME=LancerSky`; sessions, queue and cache use the database; `MAIL_MAILER=smtp` (Gmail, `smtp.gmail.com:587`, app password; the username, password and sender are still blank, so no email can be sent). It holds the secrets and stays out of git.

### Access (locked by default)

- Public: `/` (sign-in screens), login, the four password endpoints (continue and reset refuse without a verified code) and Laravel's health check `/up` (shows only that the app runs).
- Every other page address, current or future, is caught by one last route in `routes/web.php` with the `auth` middleware: signed-in users get the Vue shell, guests are redirected to `/`. Unknown `api/...` addresses are not caught (404). A new page only needs a route in `router.js`. A new API route must go inside the `auth` group.
- `AppShellTest` fails if any route without `auth` is missing from its public list.
- The private disk is not served by Laravel's `/storage` routes (`serve` is false); files come only from owner-only controller routes.
- The server requires a logged-in user; Vue Router will too **(planned)**. A profile is not required.
- Today `/` shows the starter component, as there are no sign-in screens yet.
- Files in `public/`, including the built JavaScript and CSS, can be downloaded by anyone, so they must never hold private data.

### Endpoints

All are in `routes/web.php` under the `api` prefix, so the session and CSRF middleware apply (a missing or wrong token gives 419). `bootstrap/app.php` makes logged-out `api/*` calls answer with a JSON 401. Resources are not wrapped in `{"data": ...}`.

| Endpoint | Auth | Behaviour |
|---|---|---|
| `POST /api/auth/login` | no | `email`, `password`. 200 with the user and a regenerated session; the same 422 for an unknown email, a wrong password or no password. Clears a pending verification. Limits: 5 a minute per email and IP, 20 per 15 minutes per IP. Never creates an account |
| `POST /api/auth/password/forgot` | no | `email`. **An unknown email gets 422 "No account uses this email."** Otherwise mails a code before answering (503 if it cannot, with no cooldown left behind). 429 with `retry_after` during the 60-second cooldown; limits 5 an hour per email, 20 per IP |
| `POST /api/auth/password/verify` | no | `email`, `code`. Regenerates the session, stores a 10-minute verification in it and sets `email_verified_at`; does not sign in. Bad code: 422. Limits: 10 an hour per email, 20 per 15 minutes per IP |
| `POST /api/auth/password/continue` | verification | Signs in and uses up the verification; 403 without one |
| `POST /api/auth/password/reset` | verification | `password`, `password_confirmation`. Sets the password, deletes all of that user's sessions, does not sign in; 403 without a verification. A rejected password keeps it |
| `POST /api/auth/logout` | yes | Invalidates the session, new CSRF token, 204 |
| `GET /api/me` | yes | The user: `id`, `email`, `email_verified_at`, `created_at`. With the profile feature **(planned)** it adds `needs_profile`, the profile and `avatar_url` |
| `POST /api/profile` | yes | **(planned)** Creates the own profile (201; 409 if it exists). `user_id` in the body is ignored |
| `PUT /api/profile` | yes | **(planned)** Full replacement; omitted optional fields become null; 404 without a profile |
| `POST /api/profile/avatar` | yes | **(planned)** Upload or replace (field `avatar`); 404 without a profile |
| `GET /api/profile/avatar` | yes | **(planned)** The signed-in user's own image; no user id in the URL; no delete route |
| `GET /api/experiences` | yes | **(planned)** Own, newest first |
| `POST /api/experiences` | yes | **(planned)** 201; 422; 409 at the limit of 15 (user row locked while checking) |
| `PUT /api/experiences/{id}` | yes | **(planned)** Replaces the text fields; a new `certificate` replaces the file, `remove_certificate` removes it |
| `DELETE /api/experiences/{id}` | yes | **(planned)** 204, removes the file |
| `GET /api/experiences/{id}/certificate` | yes | **(planned)** Streams the own certificate image |

Another user's experience id, or an id over 18 digits, gives 404. An update with a file works as a multipart `PUT` on PHP 8.4 or newer, or as `POST` with `_method=PUT`.

### Sign-in and password logic

- **No sign-up.** Accounts are made, and a first password set, with `php artisan user:password {email}` on the server (hidden prompt; asks before creating an account).
- Passwords: 10 to 72 characters (`User::PASSWORD_RULES`), bcrypt (12 rounds) through the `hashed` cast, hidden from responses. No remember-me. The cast applies only when saving through the `User` model.
- `PasswordResetVerification` keeps `{user_id, expires_at}` in the server session: made by verify, used once by continue or reset, cleared by a new code request or a sign-in. Ending sessions relies on the database session driver.
- `OtpService`: 6-digit code from `random_int`, stored as an HMAC-SHA256 hash keyed with the app key, 10-minute expiry, 5 attempts, 60-second resend cooldown (`OtpCooldownException` carries `retryAfter`), older unused codes invalidated on a new issue, row locked while verifying (SQLite ignores the lock; the flow has run on PostgreSQL, but simultaneous verification has not been tested).
- `OtpMail`: plain text, subject "Your {app name} password reset code", sent while the request waits; a failure is logged.

### Validation and files

**(planned)**

- **Profile** (`StoreProfileRequest`): `full_name` and `city` required, max 100; `skills` 1 to 15 strings, max 40, no duplicates ignoring case; `state` max 100; `portfolio_url` http/https, max 255; `bio` max 1000.
- **Experience** (`StoreExperienceRequest`): `name` max 100 and `description` max 1000, both required; `proof_url` http/https max 255; `certificate` jpg, jpeg or png (content and extension checked), max 2 MB. `remove_certificate` also accepts the text `true` and `false`. Update and delete lock the row, so simultaneous requests leave no unused files.
- **Profile image** (`StoreAvatarRequest`, `AvatarService`): jpg, jpeg or png, max 2 MB and 4096 x 4096 pixels. Every upload is redrawn with GD (EXIF and appended content dropped, EXIF orientation applied, PNG transparency kept, at most 1024 px on the longest side). The profile row is locked while replacing. The request raises `memory_limit` to 256M.
- **Storage:** private `local` disk, `storage/app/private/certificates/{user_id}/` and `avatars/{user_id}/`, random names. Responses give owner-only URLs, never paths. Hosting must keep these folders persistent and backed up, and provide PHP `gd` and `exif`.

## Data Model

Migrations exist for `users` (reshaped), `otp_codes`, `sessions`, cache and jobs. They have been run on `lancersky06`. The other tables are planned.

- **users:** `id`, `email` (unique), `password` (nullable), `email_verified_at`, timestamps. No `role` or name.
- **otp_codes:** `id`, `email` (indexed), `code_hash`, `expires_at`, `attempts`, `consumed_at`, `ip`, timestamps
- **sessions:** Laravel's database session table
- **profiles (planned):** `id`, `user_id` (unique, cascade on delete), `full_name`, `city`, `skills` (json), `state`, `portfolio_url`, `bio`, `avatar_path` (not fillable), timestamps. A user without a row still has to complete the profile.
- **experiences (planned):** `id`, `user_id` (indexed, cascade on delete), `name`, `description`, `proof_url`, `certificate_path`, timestamps; at most 15 per user (enforced by Laravel only)
- **leads:** `id`, `business_name`, `category`, `city`, `state`, `needs[]`, `description`, `contact_phone`, `contact_whatsapp`, `contact_email`, `website_url`, `social_url`, `source` (`curated` | `submitted`), `submitted_by` (nullable), `status` (`pending` | `approved` | `rejected` | `removed`), timestamps
- **saved_leads:** `id`, `freelancer_id`, `lead_id`, `pipeline_status` (`new` | `contacted` | `replied` | `in_talks` | `won` | `lost` | `not_interested`), `notes`, `last_contacted_at`, `created_at`; unique on (`freelancer_id`, `lead_id`)
- **lead_slots:** `id`, `lead_id`, `freelancer_id`, `booked_at`, `released_at` (nullable), `release_reason` (`won` | `lost` | `not_interested` | `manual` | `expired`); active while `released_at` is null; max 3 active per lead, max 5 active per freelancer, unique active per (`lead_id`, `freelancer_id`)
- **lead_reports:** `id`, `lead_id`, `reported_by`, `reason` (`wrong_info` | `outdated` | `spam` | `remove_request` | `other`), `details`, `resolved`, `created_at`
- **contact_log (analytics only):** `id`, `freelancer_id`, `lead_id`, `channel` (`whatsapp` | `call` | `email`), `created_at`

Admins are created manually. How an admin is told apart from a freelancer is decided when the admin panel is built (roles come in v2.0).

## Lead Rules (planned)

- **Contact-detail lock is enforced in the API:** `contact_phone`, `contact_whatsapp` and `contact_email` are left out of any response unless the requesting freelancer holds an active slot on that lead.
- **Slot booking is atomic:** a transaction with row locking, so a 4th slot on a lead or a 6th for a freelancer cannot be booked.
- **Expiry:** a daily job releases every active slot booked more than 14 days ago (reason `expired`). Status or note updates do not extend it.
- **No money handling in v1.0.** Projects, Services, Groups and Notifications have no design.

## Data Flow

**Sign-in:**

1. The user sends email and password; Laravel checks the hash and starts a server-side session (httpOnly cookie).

**Forgotten password:**

1. The user asks for a code; for a known email Laravel stores its hash and mails it.
2. The user sends the code; Laravel verifies it and remembers that in the session.
3. The user either goes to Home (signed in) or sets a new password and signs in with it.

**Profile page (planned):**

1. `GET /api/me` at app start gives the profile and image address.
2. The page requests `GET /api/experiences` and shows the newest 3.
3. The browser loads the image and certificates from owner-only routes using the session cookie.

**Lead and slot flow (planned):**

1. Vue requests the lead list; Laravel returns public fields and "slots left", without contact fields.
2. The freelancer taps Book Slot; Laravel checks the limits in a transaction, creates a `lead_slots` row and adds the lead to My Leads as `New`.
3. Later responses for that freelancer include the contact fields.
4. The freelancer contacts the lead outside the app (contact taps are logged for analytics) and updates the status; the slot is released on `Won`, `Lost`, `Not Interested`, manually or by expiry.

**Other planned flows:** discover (filter by category, city and need), save and track (status and notes), submit a lead (duplicate check, admin approval), report a lead (admin review).
