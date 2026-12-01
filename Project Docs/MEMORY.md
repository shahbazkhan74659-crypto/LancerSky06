# Memory

Running log of progress, learning and what comes next. Newest day first. Facts only; detail lives in the other docs files.

## 2026-12-01

### Where things stand (current)

- **Restart:** LancerSky is being rebuilt from scratch in `C:\LancerSky`. The idea, goals and scope are unchanged (`PROJECT.md`).
- **Built:** Laravel 13.44.1 on PHP 8.5.12 with Vite 8, Vue 3 and Tailwind CSS 4; authentication end to end (backend and the five screens at `/login`); a placeholder Home at `/`.
- **Database:** PostgreSQL `lancersky06`: 7 migrations run, one user (the owner). `lancersky06_test`: 4 leftover test users (a@ to d@example.com). The mail values in `.env` are filled. The old SQLite file is unused.
- **Git:** branch `main`, remote `shahbazkhan74659-crypto/LancerSky06`. All work, including the latest docs update, was committed and pushed on 2026-12-01 at the owner's request.
- **Tests:** at the last run, 74 PHP tests, 11 frontend tests, the style check and the production build passed. Earlier the same day, 40 checks in headless Chrome against the real backend (`lancersky06_test`, mail to the log) passed.
- **Not yet confirmed:** the owner has not reported trying the new screens; no reset code has been requested on `lancersky06` since they were built.
- **Next:** the owner tries the screens, then chooses the next feature (`TASKS.md`).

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

### Learning

- Questions given with the screens (PHP and Laravel), not yet answered: what the remember cookie holds and why a reset changes `remember_token`; why API routes in `web.php` need CSRF. Challenge: why `Auth::attempt` must not receive `remember` among the credentials.
- Questions given (PHP and Laravel), not yet answered: why regenerate the session after `Auth::attempt`; why `hash_hmac` and `hash_equals` for the code; what `lockForUpdate()` prevents. Challenge: why `verify` is not wrapped in an outer transaction in the controller.

### Open

- The older signed-in pages design in `ARCHITECTURE.md` differs from `C:\LancerSky_Frontend`; which one to follow is not decided.
- Designs are still in `C:\FreelanceApp` (`SDesign/`, `LancerSky_AppDesign/`); not copied.
- Laravel Boost, which the root `AGENTS.md` and `CLAUDE.md` ask for, is not installed.
- The root `CLAUDE.md` is Laravel's default and does not point to `Project Docs/CLAUDE.md`.
- The product questions in `PROJECT.md` are unanswered.
