// Invented projects for the Projects page, used until it is connected to the server.
// The screenshots are simple drawings made here.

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

const project = (id, values) => ({
  id,
  ended: '',
  liveUrl: '',
  sourceUrl: '',
  cover: '',
  likes: 0,
  liked: false,
  comments: 0,
  featured: false,
  ...values,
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
    comments: 9,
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
    comments: 4,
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
    comments: 6,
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
    comments: 7,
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
    comments: 2,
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
    comments: 5,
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
    comments: 1,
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
    comments: 3,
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
    comments: 2,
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
    comments: 4,
  }),
]
