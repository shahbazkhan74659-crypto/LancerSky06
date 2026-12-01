# Current Tasks

## Active

**State on 2026-12-01:** restart from scratch. Authentication is built end to end (backend and screens); Home is a placeholder. The screen work is committed and pushed.

- [x] Mail values filled in `.env` by the owner; a real reset email and its code tested (2026-12-01).
- [x] Create the `lancersky06` database, run the migrations and repeat the HTTP check on PostgreSQL (2026-12-01).
- [ ] Owner's say-so needed before dropping the test database `lancersky06_test`.
- [ ] Owner: sign in once and run one real forgot-password round on the new screens.
- [ ] Owner's say-so needed before removing the old test accounts a@, b@, c@ and d@example.com from `lancersky06_test`.
- [x] Stale `public/hot` file deleted (2026-12-01, approved with the plan).
- [x] Commit and push the authentication work and `Project Docs/` (2026-12-01, owner asked).
- [x] Owner account created in `lancersky06` with a password (2026-12-01).
- [ ] Owner: answer the three open questions in `PROJECT.md` (public posts, client logins, lead list or publishing first).

## Next

**Private year (see `PROJECT.md`). Order proposed by Claude, not yet confirmed:**

- [x] 1. Limit sign-in to the owner: password sign-in, no sign-up, reset by emailed code (built 2026-12-01).
- [ ] 2. Personal leads: add, edit, list, filter, status, notes, follow-up date.
- [ ] 3. Google map with the owner's own markers.
- [ ] 4. Hosting and backups, for daily use.
- [ ] 5. Clients, projects and work tracking.
- [ ] 6. Blog and portfolio publishing.

The lead, slot, moderation, seeding, beta and launch tasks further down belong to the commercial launch; deferring them is proposed, not yet confirmed.

**Foundation and screens to rebuild (design in `ARCHITECTURE.md` and `DECISIONS.md`):**

- [x] PostgreSQL connection (`PG_USERNAME`, `PG_PASSWORD`) (2026-12-01).
- [x] Authentication backend: password sign-in, no sign-up, reset by emailed code (2026-12-01).
- [x] Lock every page behind login (2026-12-01).
- [ ] Decide which future pages are public (Terms, Privacy, business removal request) before building them.
- [x] Sign-in and forgot-password screens, desktop and phone, connected to the backend (2026-12-01).
- [ ] App shell: header, avatar menu, phone bottom bar, footer.
- [ ] Light/dark theme switch, dark by default.
- [ ] Home dashboard.
- [ ] Profile backend: profile, experiences (at most 15, private certificates) and profile image.
- [ ] Profile page, desktop and phone.

**Profile, later:**

- [ ] Replace or hide the made-up "Available for new projects" / "Full-time & Contract" badge and the Profile stats before real use.
- [ ] Forms and actions behind "Edit profile", "Edit experience", the photo pencil and Share.
- [ ] The separate Experience page that "See all" opens.
- [ ] Profile image upload and replace controls.
- [ ] Images or video as proof of work.
- [ ] Delete certificate files and profile images when an account is deleted (needed once account deletion exists).
- [ ] Hosting must provide PHP `gd` and `exif` and allow a 256M memory limit for image uploads.
- [ ] Owner to decide on known Experiences weak spots to avoid this time: broken or padded images accepted; text cut at a NUL character; unclear messages for files over 2 MB; no rate limit on the experience endpoints; the 15 limit enforced only in Laravel.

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
- [ ] App shell: nested routes, a real notification badge, real nav links, real destinations for Experience, My Leads and Settings.
- [ ] Vue app beyond the auth screens: dashboard, lead feed, lead detail, My Leads.
- [ ] Lead submission, moderation, reports and the admin panel.
- [ ] Seed curated leads (aim for 200 to 500 for the DNH area).
- [ ] Private beta with 20 to 30 freelancers; fix issues.
- [ ] Public launch. Before it: privacy policy, terms of service, a removal path for listed businesses, and a check of SendGrid pricing.
- [ ] Finalize branding (domain and logo).

## Blocked

- Hosting and Nginx: deferred by the owner. Needed before deployment, not before development.
- Domain name: not chosen (check `lancersky.in` and `lancersky.com`).

## Completed

- 2026-12-01: sign-in screens from `LancerSky_Frontend` connected at `/login`; "Remember me"; only `/login` public; committed and pushed.
- 2026-12-01: authentication backend ported without the profile and connected to PostgreSQL `lancersky06`; 69 tests pass, 31 HTTP checks pass on SQLite and PostgreSQL; owner account created; committed and pushed.
- 2026-12-01: new Laravel 13 project with Vite and Vue 3; pushed to GitHub (restart).
