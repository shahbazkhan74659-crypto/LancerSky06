# Memory

Running log of progress, learning and what comes next. Newest day first. Facts only; detail lives in the other docs files.

## 2026-12-01

### Where things stand (current)

- **Restart:** LancerSky is being rebuilt from scratch in `C:\LancerSky`. The idea, goals and scope are unchanged (`PROJECT.md`).
- **Built:** Laravel 13.44.1 on PHP 8.5.12, with Vite 8, Vue 3 and Tailwind CSS 4 (`/` shows a starter component), and the authentication backend. No sign-in screens.
- **Database:** PostgreSQL `lancersky06` created and migrated; one user, the owner. `lancersky06_test` has no users (its 2 test users were deleted); other test rows remain. The mail values in `.env` are filled. The old SQLite file is unused.
- **Git:** branch `main`, remote `shahbazkhan74659-crypto/LancerSky06`. The authentication work and `Project Docs/` (no longer ignored) were committed and pushed on 2026-12-01 at the owner's request.
- **Tests:** 69 passed (in-memory SQLite), style check passed, 31 HTTP checks passed on SQLite and on PostgreSQL (`lancersky06_test`). A real reset email was sent through Gmail and its code accepted.
- **Next:** the first feature after sign-in has not been chosen; the sign-in screens are not built (`TASKS.md`).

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

### Learning

- Questions given (PHP and Laravel), not yet answered: why regenerate the session after `Auth::attempt`; why `hash_hmac` and `hash_equals` for the code; what `lockForUpdate()` prevents. Challenge: why `verify` is not wrapped in an outer transaction in the controller.

### Open

- `public/hot` was left behind when the Vite server was stopped.
- `vue-router` and `axios`, both in the planned design, are not installed yet.
- Designs are still in `C:\FreelanceApp` (`SDesign/`, `LancerSky_AppDesign/`); not copied.
- Laravel Boost, which the root `AGENTS.md` and `CLAUDE.md` ask for, is not installed.
- The root `CLAUDE.md` is Laravel's default and does not point to `Project Docs/CLAUDE.md`.
- The product questions in `PROJECT.md` are unanswered.
