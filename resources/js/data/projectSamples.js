// Invented projects for the Projects pages, used until they are connected to the server.
// The screenshots are simple drawings made here.
import { addDays, toISODate } from '@/utils/dates'

/** A drawn web page in one colour: a browser bar, a headline and three blocks. */
function screenshot(colour, paper = '#f6f4ee') {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360">
<rect width="640" height="360" fill="${paper}"/>
<rect width="640" height="34" fill="#0b1622"/>
<g fill="#ffffff" opacity="0.5"><rect x="14" y="12" width="10" height="10"/><rect x="32" y="12" width="10" height="10"/><rect x="50" y="12" width="10" height="10"/></g>
<rect x="32" y="60" width="576" height="130" fill="${colour}"/>
<g fill="#ffffff"><rect x="58" y="92" width="270" height="20"/><rect x="58" y="124" width="190" height="10" opacity="0.7"/><rect x="58" y="148" width="92" height="22"/></g>
<g fill="${colour}" opacity="0.28"><rect x="32" y="212" width="178" height="116"/><rect x="231" y="212" width="178" height="116"/><rect x="430" y="212" width="178" height="116"/></g>
</svg>`
  return `data:image/svg+xml,${encodeURIComponent(svg)}`
}

/** A short explanation, for the projects without a written one. */
const write = (overview, built, result) => `## Overview

${overview}

## What I built

${built}

## Result

${result}`

const BISTRO = `## Overview

Saffron & Stone is an independent 48-seat restaurant that needed its seasonal menu, takeaway orders and table bookings under one fast website. Before this, diners moved between an old PDF menu, a slow delivery portal and a separate booking widget.

## The problem

Ordering platforms took a large cut of every takeaway order and kept the customers' details. The kitchen also changes dishes weekly, so a PDF menu was out of date within days.

- Guests with allergies had to phone, because the menu did not mark allergens.
- Friday tables were sometimes booked twice.
- Ordering on a phone took five screens before payment.

> We wanted guests to feel they were reading our printed menu, and to finish booking before the light turns green.

## What I built

A Next.js application with PostgreSQL and Stripe Checkout. Every dish has dietary marks and an availability switch that changes the site at once.

### Menu filters

Guests filter by gluten-free, dairy-free or vegetarian without reloading. A sold-out dish stays visible with a quiet label.

### Table booking

A slot is locked for a moment while the guest confirms, so two people cannot take the same table.

## How it works

A booking is checked and saved in one transaction:

\`\`\`typescript
export async function reserve(slotId: string, party: number) {
  return db.$transaction(async (tx) => {
    const slot = await tx.slot.findUniqueOrThrow({ where: { id: slotId } })
    if (slot.seats < party) throw new Error('SLOT_FULL')
    return tx.slot.update({ where: { id: slotId }, data: { seats: { decrement: party } } })
  })
}
\`\`\`

## Result

Within three months most takeaway orders came directly through the website.

| Measure | Before | After |
| --- | --- | --- |
| Menu load time on a phone | 4.6 s | 0.7 s |
| Direct takeaway orders | 22% | 74% |
| Tables booked twice a month | 3 to 5 | 0 |`

const BODIES = {
  1: BISTRO,
  2: write('A booking app for a group of rural homestays.', 'Live cabin availability, messages between host and guest, and scheduled payouts.', 'Still in progress: payouts are being tested.'),
  3: write('Local search work for four dental clinics.', 'Structured data, citation cleanup and a service page for each neighbourhood.', 'All four clinics now appear for searches in their own area.'),
  4: write('A new portfolio site for an industrial design studio.', 'Grid-based case studies, spec sheets and prototype galleries.', 'The studio now adds a case study without a developer.'),
  5: write('A portal for a freight forwarder and its clients.', 'Shipment tracking and customs document uploads with container milestones.', 'Still in progress: the milestone feed is being connected.'),
  6: write('A coffee subscription storefront.', 'A grind selector, a roast-date calendar and one-click delivery skipping.', 'Subscribers manage deliveries themselves instead of emailing.'),
  7: write('A local search campaign for a plumbing co-op.', 'A search audit, citation cleanup and twelve service-area pages.', 'Archived after the co-op was acquired.'),
  9: write('A community site about trail conditions.', 'Elevation profiles, closure notices and offline route downloads.', 'Archived; volunteers keep their own copy.'),
  10: write('Appointment booking for a physiotherapy clinic.', 'Reminders, rescheduling and a day view for the front desk.', 'Missed appointments fell after reminders were switched on.'),
}

const comment = (id, name, daysAgo, body, replies = []) => ({
  id,
  name,
  body,
  mine: !name,
  date: addDays(toISODate(), -daysAgo),
  replies,
})

/** The sample comments of one project, newest first; a comment without a name is the owner's. */
export function projectComments(id) {
  const threads = {
    1: [
      comment(101, 'Tariq Khoury', 2, 'Clean solution for the booking. Do abandoned checkouts release the seats?', [
        comment(102, '', 1, 'Yes, a hold ends after eight minutes and the seats go back.'),
      ]),
      comment(103, 'Anika Rao', 5, 'Keeping sold-out dishes visible is a smart touch for regulars.'),
    ],
    2: [comment(201, 'Anika Rao', 3, 'The availability calendar is very clear.')],
    4: [comment(401, 'Tariq Khoury', 9, 'The case study grid reads really well.')],
  }
  return threads[id] ?? []
}

const project = (id, values) => ({
  id,
  ended: '',
  liveUrl: '',
  sourceUrl: '',
  cover: '',
  likes: 0,
  liked: false,
  featured: false,
  ...values,
  body: BODIES[id] ?? '',
})

export const projectSamples = () => [
  project(1, {
    title: 'Saffron & Stone Bistro',
    type: 'website',
    status: 'live',
    summary:
      'Restaurant website with a seasonal online menu, allergen filters and direct table booking, built to replace commission-charging ordering apps.',
    tags: ['Next.js', 'TypeScript', 'Tailwind CSS', 'Stripe', 'PostgreSQL'],
    started: '2025-03-10',
    ended: '2025-11-21',
    cover: screenshot('#b4462b'),
    liveUrl: 'https://example.com',
    sourceUrl: 'https://example.com',
    likes: 42,
    featured: true,
  }),
  project(2, {
    title: 'Pinecone Homestay',
    type: 'app',
    status: 'progress',
    summary:
      'Homestay booking app with instant cabin availability, host and guest messaging, and scheduled payouts for rural hosts.',
    tags: ['Vue', 'Laravel', 'PostgreSQL', 'Mapbox'],
    started: '2026-01-12',
    cover: screenshot('#1f6f50'),
    liveUrl: 'https://example.com',
    likes: 18,
  }),
  project(3, {
    title: 'Brightleaf Dental SEO',
    type: 'seo',
    status: 'live',
    summary:
      'Local SEO across four neighbourhood clinics: structured data, citation cleanup and service pages for each area.',
    tags: ['Technical SEO', 'Schema.org', 'GA4', 'Search Console'],
    started: '2025-08-04',
    ended: '2026-02-18',
    cover: screenshot('#1d6fa5'),
    liveUrl: 'https://example.com',
    likes: 27,
  }),
  project(4, {
    title: 'Kestrel Studio Portfolio',
    type: 'design',
    status: 'live',
    summary:
      'Portfolio redesign for an industrial design studio with grid-based case studies, spec sheets and prototype galleries.',
    tags: ['Figma', 'Astro', 'CSS Grid', 'Vite'],
    started: '2025-05-19',
    ended: '2025-10-02',
    cover: screenshot('#6a3fa0'),
    liveUrl: 'https://example.com',
    likes: 34,
  }),
  project(5, {
    title: 'Harborline Freight Portal',
    type: 'app',
    status: 'progress',
    summary:
      'Shipment tracker and customs document upload portal for a regional freight forwarder, with live container milestones.',
    tags: ['Vue', 'TypeScript', 'Redis', 'Docker'],
    started: '2026-02-09',
    cover: screenshot('#0f6b78'),
    likes: 11,
  }),
  project(6, {
    title: 'Verve Roasters Storefront',
    type: 'website',
    status: 'live',
    summary:
      'Coffee subscription storefront with a grind selector, a roast-date calendar and one-click delivery skipping.',
    tags: ['Shopify', 'Liquid', 'Alpine.js', 'Tailwind CSS'],
    started: '2025-02-03',
    ended: '2025-07-15',
    cover: screenshot('#7a4a22'),
    liveUrl: 'https://example.com',
    likes: 29,
  }),
  project(7, {
    title: 'Northside Plumbing Local Pack',
    type: 'seo',
    status: 'archived',
    summary:
      'Local search audit, citation cleanup and twelve service-area landing pages for a residential plumbing co-op.',
    tags: ['Local SEO', 'WordPress', 'Yoast'],
    started: '2024-09-02',
    ended: '2025-01-24',
    cover: screenshot('#4c5a6b'),
    likes: 8,
  }),
  project(8, {
    title: 'Finch Accounting UI',
    type: 'design',
    status: 'progress',
    summary:
      'Component library, invoice builder screens and keyboard-first ledger tables for a small bookkeeping tool.',
    tags: ['Figma', 'Design tokens', 'Storybook'],
    started: '2026-03-16',
    likes: 6,
  }),
  project(9, {
    title: 'Meadowbrook Trail Guide',
    type: 'website',
    status: 'archived',
    summary:
      'Community trail conditions site with elevation profiles, seasonal closure notices and offline route downloads.',
    tags: ['Eleventy', 'Leaflet', 'GeoJSON'],
    started: '2024-04-08',
    ended: '2024-11-29',
    cover: screenshot('#3f6b2f'),
    sourceUrl: 'https://example.com',
    likes: 15,
  }),
  project(10, {
    title: 'Lumen Clinic Booking',
    type: 'app',
    status: 'live',
    summary:
      'Appointment booking for a physiotherapy clinic with reminders, rescheduling and a day view for the front desk.',
    tags: ['React', 'Node.js', 'PostgreSQL'],
    started: '2024-06-10',
    ended: '2024-12-06',
    cover: screenshot('#8a2f57'),
    liveUrl: 'https://example.com',
    likes: 21,
  }),
]
