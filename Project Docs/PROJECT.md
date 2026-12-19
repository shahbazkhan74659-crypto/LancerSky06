# Project

## App Name

LancerSky

## Overview

A free, responsive web app for Indian freelancers to find, save, track and contact potential clients (leads). v1.0 has freelancer accounts only. Later versions add client accounts, chat, workspace, payments, languages and regions. Built with Vue.js, Laravel (PHP) and PostgreSQL.

## Plan Change: Private Use First (owner, 2026-11-27)

Before the commercial launch, the owner will run LancerSky as a **private app for their own freelance work for the next year** (to about November 2027). The goal stays the same; the path is longer. Where the sections below conflict with this one, this one applies during the private year; they remain the plan for the commercial launch.

**What the owner wants to use it for:**

- Dealing and interacting with clients, and managing all freelance work.
- Publishing work and projects regularly.
- Posting blogs, including explanations of new technologies.
- **Personal leads:** save, list and manage businesses the owner finds and intends to approach. A lead-finding system is mostly not needed.
- **Map:** a Google map adapted to the owner's needs, for example highlighting shops, restaurants and hotels.

**Map until the owner has a payment card (owner, 2026-12-02, see `DECISIONS.md`):** the owner has no card yet, and Google's map in an app needs a billing account. Until a card exists, **all map work is done in the Google Maps app itself, not inside LancerSky**, and the Browse page stays static (no data and a map placeholder, no backend). Every other feature (saving leads, managing clients and the rest) goes ahead, with small differences so that nothing depends on a map inside the app. Once there is a card, a Google map inside LancerSky is the plan (see "Map" above and the decision "Google map for personal leads"); the Browse page will then get its backend.

**Constraints on the map and lead data (checked 2026-11-27, see `DECISIONS.md`):** Google's businesses may be shown live on a Google map but not saved as the app's own leads. Saved lead details must be the owner's own (obtained from the business or observed first-hand); a Google place ID may be stored.

**Not needed during the private year (proposed, not yet confirmed):** slots, lead submissions, moderation, reports, seeding 200 to 500 leads and the private beta.

**Open questions:**

1. Should published blogs and projects be visible without login? (Every page is currently locked.)
2. Will clients ever log in during this year, or is client interaction only recorded by the owner?
3. Which comes first, the lead list or publishing?
4. ~~Should sign-in be limited to the owner?~~ Answered 2026-11-27: there is no sign-up; only the owner's account exists.

## Problem

Indian freelancers have no simple local tool for finding clients. Global platforms (Upwork, Fiverr) are priced in USD, charge high fees, and do not fit Indian payment and compliance needs (UPI, GST, TDS). Freelancers also have no easy way to track whom they contacted, and several freelancers pitching the same small business annoys the business and lowers everyone's chances.

## Why India-Focused

- INR pricing, UPI payments and GST/TDS-friendly invoicing (later versions).
- Regional languages and regions (later versions).
- Global platforms (Upwork, Fiverr) are USD-priced, high-fee, and not built around Indian payment and compliance needs.

## Purpose

Prove that freelancers come back to find and manage clients (v1.0), then grow version by version into a full freelancer-client platform. Also a hands-on way for the owner to learn PHP and Laravel while building a real product.

## Goals

- Give freelancers a free lead-discovery tool plus a lightweight CRM (save, status, notes).
- Keep lead quality high and protect businesses from spam through a slot system.
- Start in a small region (DNH area) with curated leads and grow from there.
- Learn PHP and Laravel while building, step by step.

## Non-Goals

Not in v1.0:

- Client accounts, in-app chat, workspace, projects, milestones (the Projects list under Header Sections is separate; its version is not confirmed)
- Payments, wallet or any money transaction, escrow, GST invoices
- Multiple languages (English only)
- Native mobile apps (responsive web only)
- Waitlist or queue for full leads
- SMS or phone OTP

## Target Users

- **v1.0:** freelancers in India (developers, designers, writers, SEO, marketers, video editors and so on), starting in the DNH area.
- **Later:** Indian businesses and website owners who hire freelancers.

## Core Features (v1.0)

- **Account:** sign-in by email and password; a 6-digit emailed code resets a forgotten password; "Remember me" keeps a sign-in for 30 days (added 2026-12-01). There is no sign-up during the private year (changed 2026-11-27; whether the commercial launch reopens it is not decided). Profile: name, skills, city/state, portfolio link, short bio, and an optional profile image (jpg, jpeg or png, at most 2 MB; visible only to its owner for now; it can be replaced or removed on Edit profile). (The Beginner/Intermediate/Expert level was removed on 2026-11-26 in favour of experiences.)
- **Experiences:** a freelancer can add up to **10** (lowered from 15 on 2026-12-15, on the server and on the screens). Since 2026-12-04 (owner) an experience is one of four types, **Job, Freelance, Internship or Projects**, each with its own form and detail layout; Freelance has three layouts (Logo, Thumbnail and Video; Frontend and Website; Client projects and SEO). Required: a title, a short description (200 characters, shown on the list), a start date and the company or client (not for personal projects); everything else is optional. "About" takes 2,000 characters. Lists of tags with no limit on the form are capped at 30. Pictures (certificate, screenshots, gallery; jpg or png, at most 2 MB) are visible only to their owner for now; making them public later is open. The profile page is to show 3, with a "See all" button. (Replaces the earlier plan of one name and description, one proof-of-work link and one certificate.) Which fields each type has is in `ARCHITECTURE.md`.
- **Lead discovery:** browse, search and filter leads by category, city/state, type of need (for example "no website", "needs logo", "needs SEO") and date added.
- **Lead sources:** both curated by the admin and submitted by freelancers (submitted leads wait for admin approval; duplicates are detected).
- **My Leads (mini CRM):** save leads; status `New`, `Contacted`, `Replied`, `In Talks`, `Won`, `Lost`, `Not Interested`; private notes; dashboard filtered by status.
- **Slots (contact limit):**
  - Each lead has **3 slots**; a freelancer can hold **5 active slots**.
  - Slots are **booked manually** with a "Book Slot" button. Saving a lead does not use a slot.
  - **Contact details (phone, WhatsApp, email) are hidden and locked until the freelancer books a slot.** Lead cards show "X of 3 slots left" and the message "Book a slot before you contact."
  - **Full means full:** no waitlist. A full lead can still be viewed and saved.
  - A slot is released on `Won`, `Lost` or `Not Interested`, manually, or automatically **14 days after it was booked**. The 14 days are flat: status or notes updates do not extend them.
  - What a freelancer sees on a lead: (1) "X of 3 slots left" on every lead card and detail page; (2) no slot booked and slots available: contact buttons locked, with the message "Book a slot before you contact." and a Book Slot button; (3) no slot booked and lead full: contact details hidden, the lead shows "Slots full", and it can still be saved; (4) slot booked by this freelancer: WhatsApp, call and email details and message templates unlocked, then the freelancer updates the status. Booking also adds the lead to My Leads with status `New`.
  - Trade-off, accepted for v1.0: freelancers cannot see contact details before committing one of their 5 slots.
- **Contacting:** after booking, the freelancer contacts the lead outside the app (WhatsApp, call, email, website) and may copy message templates.
- **Quality and safety:** report a lead (wrong, outdated, spam, remove request); removal path for any listed business.
- **Admin panel:** add, edit and remove leads; approve or reject submitted leads; review reports; basic stats.

## Header Sections (meanings given by the owner, 2026-11-26)

Of these, Services is built (see Current Status) and the Library is built end to end; Projects has its pages (2026-12-15). Notifications is a panel under the header bell, not a page (2026-12-16). Groups and Wallet have no page. **Header order (owner, 2026-12-13): Home, Clients, Services, Experience, Projects, Library, Blog.** Experience moved there from the account menu, Browse moved into that menu, and "Saved" was added to it. Saved does nothing yet. The Groups label was removed from the navigation on 2026-11-27 (owner); its row below remains as the later-version idea.

| Section | Meaning | Version |
|---|---|---|
| Projects | A freelancer's lists of completed and ongoing projects (removed from the navigation 2026-12-04, put back on 2026-12-13 and built end to end on 2026-12-15; "Projects" is also one of the experience types). Meaning extended 2026-12-14: see "Projects Page" | Not confirmed |
| Services | Services a freelancer prepares once and reuses when contacting clients | Not confirmed |
| Saved (account menu, added 2026-12-13) | Not given yet; static | Not confirmed |
| Library (meaning given 2026-12-11) | The images, logos, thumbnails, videos and other work the owner creates or edits as a freelancer, both for clients and as personal edits. The screens built on 2026-12-13 hold logos, thumbnails and videos; a separate image type was left out (owner) | Not confirmed |
| Groups | Several freelancers uniting to complete one project; a placeholder for now | v3.0 |
| Notifications (bell icon) | Any notification from the client side, the system or the system admin | Not confirmed (client-side ones need client accounts). Shown in a panel under the bell (2026-12-16) through Laravel's built-in notifications. The panel has a New tab (highlighted tiles, each markable as read, plus "Mark all as read") and a Marked Read tab (last 6 months, newest first, 10 at a time on scroll), designed in Stitch and built 2026-12-19, with loading, empty, error and offline states in both themes. Built: likes, comments (both the owner's own, for now), follow-up reminders and expired daily tasks. Planned: shares and client messages |
| Wallet (icon removed) | An internal money store with a commission; dropped from v1.0 on 2026-11-26 (see `DECISIONS.md`) | Not in v1.0 |

The navigation built on 2026-12-01 also has Blog and Library (Library was called Planner until the owner renamed it on 2026-12-09; the Blog was built on 2026-12-12 and 2026-12-13, and the Library (list, detail, add and edit) was built and connected on 2026-12-13; Library's meaning is in the table above). A Browse page was built on 2026-12-02 (frontend only, map placeholder; its sample data was removed the same day, so it shows "no data" messages): a searchable, filterable directory of local businesses with a map area. It is copied from the earlier design; the owner has not yet said what Browse means for the product. **It stays static (no backend) until the owner has a payment card for Google Maps** (see "Map until the owner has a payment card"). The meaning of Clients has not been given yet. (The owner renamed the "Leads" label to "Clients" on 2026-11-27.) A Clients page (the leads and clients register at `/leads`) was built on 2026-12-11 and connected to the database the same day.

## Projects Page (owner, 2026-12-14; built end to end 2026-12-15)

- **Shows coding and web work only:** websites, apps, SEO projects, frontend design and the like. Blog posts and Library works have their own pages and are not shown here.
- **Every project the owner has done or is doing,** with **no limit** on the number, shown in a very organized and clean way.
- **Mechanism:** add, edit, delete, status changes, like, comment and share.
- **Home:** the "running projects" card is connected to these projects (it is sample data today).
- **Statuses (owner, 2026-12-15):** In progress, Live / Shipped, Archived. **Types:** Website, App, SEO, Design. **One featured project**, the rest as full-width rows; a project has its own detail page.
- **Built (2026-12-15): the list, detail and add/edit screens, end to end, checked by the owner in the browser (fine).** Projects are saved in the database with a private screenshot; likes and comments (the owner's) work on them. The owner's account holds 10 invented projects seeded for development (removable on request). Home's running projects card lists only the running (in progress) projects, from the database since 2026-12-15, and the Profile's Running and Completed tiles are counted from them. "Newest first" and "Oldest first" on the list go by when a project was added (owner, 2026-12-15), not by its start date.
- **Still open:** how this relates to the "Projects" experience type, and the other statuses on Home's sample card.

**Experience limit (owner, 2026-12-14):** lowered from 15 to **10**, built 2026-12-15 (server and screens). The owner's account holds 6, so nothing had to be removed. The profile's limit of 15 skills is a different limit and did not change.

## Current Status

As of 2026-12-13. The app is being **restarted from scratch** in `C:\LancerSky`; the idea, goals and scope are unchanged.

- **Authentication: done (2026-12-01).** Sign-in with "Remember me", password reset by emailed code, sign-out, no sign-up, and every other page locked. The five screens at `/login` are connected to the backend, have light and dark themes, and fit desktop windows without scrolling. A phone layout for them is deferred.
- **App shell, Home, Browse and the Profile pages: built (2026-12-01 to 2026-12-03).** **The profile is real and complete end to end:** Edit profile saves it with a photo to the `profiles` table, and Profile, the header, the account menu and Home show it. Home's lead sections show the real leads (since 2026-12-11) and its other content is still sample data; Browse has no data and a map placeholder.
- **Experiences: built end to end (2026-12-04).** All four types (Job, Internship, Projects, and Freelance with three layouts) can be added, edited, viewed and deleted, with private pictures, stored in the database. The owner had checked the screens before the backend; **the owner's review of the connected screens is pending;** Claude's browser test on a throwaway copy found no functional bugs and four small issues to fix (see `TASKS.md`). The owner's account holds six invented entries with random photos, seeded for testing (removable on request). **Showing 3 on Profile is built (2026-12-09):** the owner ticks up to 3 experiences in Edit profile section 04 and Profile shows them as cards, or a centred "No primary experience selected yet." with no button when none is chosen (the choice is stored in `experiences.profile_position`, migrated on `lancersky06`; not yet checked by the owner in a browser). The Stats tiles Running and Completed are counted from the projects (2026-12-15); Clients and Connections show 00. **Navigation (2026-12-09):** the top backlink and the Cancel buttons on the experience, service and edit-profile pages go back to the page the owner came from, not to a fixed page.
- **Services (2026-12-09):** the list, detail and add/edit screens are connected to the server (model, handlers, six `api/services` routes, checked by hand on a throwaway database; the screens checked by the owner in the browser, 2026-12-09: fine). The owner's account holds the 3 sample services (seeded 2026-12-09, removable on request); the PHP and JS tests for Services were written and pass (2026-12-09).
- **Clients (2026-12-11): built end to end**, reachable from Home's lead buttons too; 12 invented leads are seeded in the owner's account for development. **The backend was tested on 2026-12-12** (permanent tests and a real HTTP run; one server error found and fixed; the screens have not been tested together with it in a browser). Leads are saved in the database; Home's lead sections and the Services composer use them; not yet checked by the owner in a browser. The register at `/leads` has a table with a side card, a board, filters and a follow-up pop-up; leads can be added and edited, and each has a case file page (notes, follow-up, stage, delete).
- **Blog (screens 2026-12-12, backend 2026-12-13): built end to end.** The list (`/blog`), writing and editing (`/blog/new`, `/blog/<id>/edit`) and reading (`/blog/<id>`), from Stitch designs in the app's own theme. Posts are saved in the database with an optional private cover image; drafts and published posts are visible only to the owner. It holds nine invented posts seeded for development on 2026-12-13 (removable on request). Desktop only; checked by the owner in the browser (2026-12-13). The backend was tested the same day and two bugs were fixed.
- **Library (2026-12-13): built end to end.** A list (up to 3 featured works the owner picks, filters, search), one add and edit page (category, type, title, tagline, one file: image up to 10 MB, MP4 up to 100 MB) and a detail page with Share. Works are saved in the database and their files kept privately; the Library started empty, and the owner's account now holds 20 seeded sample works for development (10 drawn logos, 10 stock photos, no videos; remove before showing the Library to anyone). Likes and comments are saved (see below). Only the owner can see it, so a shared link opens only for them. Not yet checked by the owner in a browser.
- **Home's top cards (2026-12-13):** the calendar card takes the date and a running time from the server, in India time; the welcome card shows the profile's town, state and work type and a follow-up count; Quick actions opens the forms for a lead, an experience, a Library work and a blog post. Follow-ups and deadlines on Home still use the device's date.
- **Likes and comments (owner, 2026-12-13): built end to end for the owner.** On blog posts and Library works: like and unlike, comment, reply and delete, saved in the database. People must never need an account: the tables already allow a visitor identified by their browser, with a typed name and the owner's approval, but everything stays behind login until the app is fully built. Not yet checked by the owner in a browser.
- **Daily tasks (owner, 2026-12-13): built end to end.** Each day's tasks are written that day, are valid until midnight in India and are then deleted; the Home card saves them and shows a message about expired ones. The owner found it fine.
- **Home's lead totals (owner, 2026-12-13):** Opportunities (leads not won, lost or marked not interested), Won and Lost, from the saved leads. They replaced Saved, Contacted and Won.
- **Notification bell (2026-12-16 to 2026-12-19):** a panel under the header bell through Laravel's notifications. Types built: like, comment, follow-up reminder (scheduled) and expired daily tasks (scheduled); tiles for likes and comments open the thing. Since 2026-12-19 it has New and Marked Read tabs (read by a tile click, a check button or "Mark all as read"), rebuilt from a Stitch design, with a permanent backend test file (11 tests). Not yet checked by the owner in a browser; not committed.
- **Working today:** Home, Clients (saved in the database), Blog (saved in the database), Library (saved in the database), Browse (no data), Profile (with its 3 chosen experiences), Edit profile, Experiences, Services (list, detail and form, saved in the database) and Log out.
- **Also exists:** the Laravel 13, Vite, Vue 3 and Tailwind CSS 4 base. It runs locally on PostgreSQL and sends real email through Gmail SMTP. It is not hosted.
- **Not started:** every other product feature in this file.

Details are in `ARCHITECTURE.md` and `TASKS.md`.

## Constraints

- **Stack:** Vue.js 3 frontend; Laravel (PHP) backend as the main system; PostgreSQL database; Supabase used minimally (hosted Postgres only, other features only if clearly needed); Nginx only if needed.
- **Email:** password reset codes through SendGrid in production and SMTP in development.
- **Sessions:** server-side sessions (httpOnly cookie), so the frontend and API should share a parent domain.
- **Starting region:** DNH (Dadra and Nagar Haveli), Naroli, Bhilad, Khanvel and surrounding areas.
- **Starting categories:** Restaurants and Hotels, and Local Services.
- **Privacy:** store business contact information only; follow India's DPDP Act; provide a removal path; do not scrape sources whose terms forbid it.
- **Cost:** v1.0 is free; keep infrastructure on free or low tiers. Check SendGrid's current pricing before launch.
- Follows the rules in `Project Docs/CLAUDE.md`.

## Scope

The private-year plan above comes first (its details are still being agreed). The commercial v1.0 is as listed under Core Features. Later versions are directional only, not committed, and can change with user feedback; each adds one major capability:

| Version | Theme | Summary |
|---|---|---|
| v1.0 | Freelancer Lead Finder | Freelancer-only accounts. Find, save, mark and contact clients. Free. |
| v1.1 | Trust and quality | Lead verification, freelancer profile verification, better reporting |
| v2.0 | Client accounts | Businesses create accounts and post their own requirements |
| v3.0 | Chat | In-app messaging between clients and freelancers; freelancer Groups |
| v4.0 | Workspace and payments | Projects, milestones, files, UPI/escrow payments, GST invoices |
| v5.0+ | Languages and regions | Hindi and regional languages, region-wise discovery, mobile apps |

## Risks and Rules

- **Privacy and legal (India's DPDP Act):** business contact information only, no private individuals' personal data; a clear privacy policy and terms of service; a removal/opt-out path for any listed business; no scraping of sources whose terms forbid it.
- **Spam and abuse:** the slot limits above; rate limiting on signups, lead submissions and reports.
- **Cold start:** the app is only useful with leads on day one. Seed about 200 to 500 quality curated leads before launch and recruit a private beta of 20 to 30 freelancers personally.
- **Cost:** v1.0 is free on free or low infrastructure tiers (Supabase free tier for Postgres, small VPS or shared hosting). SendGrid's free plan has changed before, so verify pricing before launch, budget a small monthly cost, and keep the mail driver swappable (for example Amazon SES or Brevo). Plan monetization (premium freelancer features, lead packs or a client-side fee) before v2.0.

## Success Criteria

- Number of registered freelancers.
- Weekly active freelancers and freelancers who come back. The goal is to prove freelancers return to find and manage clients, which justifies building the client side in v2.0.
- Number of approved leads (curated and submitted).
- Leads saved, slots booked and contact actions per freelancer per week.
- Self-reported `Won` leads.
- Low lead report rate.
- The owner understands the code and can explain how it works.
- The docs match the real state of the project.

## Open Items

- Domain name (check `lancersky.in` and `lancersky.com`).
- A payment card for a Google Maps billing account (the owner has none yet); until then the map is used in the Google Maps app and Browse stays static.
- Hosting plan, and whether Nginx is needed (deferred by the owner).
- Seed leads: who adds and moderates them, and how many per week (aim for 200 to 500 before launch).
- Versions for Projects, Services and Notifications; the meaning of Browse and Clients.
