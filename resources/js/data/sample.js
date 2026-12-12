// SAMPLE DATA, NOT REAL. Nothing here comes from the server or the database.
// Every made-up value the shell, Home and Blog show is in this file; replace it as the
// real features (projects, notifications, posts) are built. The profile and the leads are real (see
// stores/profile.js and stores/leads.js); so is the signed-in email (auth store).
import deskArt from '@/assets/art/blog/desk.svg'
import fabricArt from '@/assets/art/blog/fabric.svg'
import homestayArt from '@/assets/art/blog/homestay.svg'
import invoiceArt from '@/assets/art/blog/invoice.svg'
import orderingArt from '@/assets/art/blog/ordering.svg'
import pharmacyArt from '@/assets/art/blog/pharmacy.svg'
import speedArt from '@/assets/art/blog/speed.svg'
import { addDays, toISODate } from '@/utils/dates'

export const sampleUnreadNotifications = 6

/** Every running project: client work (owner 'client') and the owner's own ('mine'). */
export const sampleProjects = [
  { id: 'p-1', name: 'Sainath Restaurant website', type: 'Client website', status: 'In progress', owner: 'client' },
  { id: 'p-2', name: 'GreenEarth brand pack', type: 'Logo & branding', status: 'In progress', owner: 'client' },
  { id: 'p-3', name: 'Vanguard product catalogue', type: 'Client web app', status: 'Planning', owner: 'client' },
  { id: 'p-4', name: 'LancerSky', type: 'Personal web app', status: 'In progress', owner: 'mine' },
  { id: 'p-5', name: 'Technology explainers', type: 'Personal blog', status: 'In review', owner: 'mine' },
  { id: 'p-6', name: 'Portfolio website', type: 'Personal portfolio', status: 'On hold', owner: 'mine' },
  { id: 'p-7', name: 'Homestay booking page', type: 'Client website', status: 'In review', owner: 'client' },
  { id: 'p-8', name: 'Local business map', type: 'Personal tool', status: 'Planning', owner: 'mine' },
]

/** Today's task note (sample). */
export const sampleTasks = [
  { id: 't-1', text: 'Send the revised menu layout to Sainath Restaurant', done: true },
  { id: 't-2', text: 'Call GreenEarth about the logo options', done: false },
  { id: 't-3', text: 'Write the outline for the next blog post', done: false },
  { id: 't-4', text: 'Fix the follow-up date on the Vanguard lead', done: true },
  { id: 't-5', text: 'Review the portfolio page copy', done: false },
]

/** Anonymous reactions to published work (sample): counts and new likes only. */
export const sampleActivity = {
  counts: { likes: 18, comments: 4, shares: 6 },
  likes: [
    { id: 'a-1', title: 'Technology explainers', count: 3, ago: '12m ago' },
    { id: 'a-2', title: 'Sainath Restaurant website', count: 1, ago: '2h ago' },
    { id: 'a-3', title: 'Portfolio website', count: 2, ago: '5h ago' },
    { id: 'a-4', title: 'Technology explainers', count: 5, ago: '1d ago' },
    { id: 'a-5', title: 'GreenEarth brand pack', count: 1, ago: '1d ago' },
    { id: 'a-6', title: 'LancerSky', count: 4, ago: '2d ago' },
    { id: 'a-7', title: 'Homestay booking page', count: 2, ago: '3d ago' },
    { id: 'a-8', title: 'Portfolio website', count: 1, ago: '4d ago' },
  ],
}

/** The clients being worked with right now (three at a time). Progress is 0 to 100. */
export const sampleClients = [
  {
    id: 'c-sainath',
    name: 'Shree Sainath Restaurant',
    category: 'Food & Hospitality',
    city: 'Naroli',
    area: 'Naroli Cross Road',
    service: 'Website & menu',
    requirement: 'A simple website with an online menu and a QR code for each table.',
    progress: 70,
    deadline: addDays(toISODate(), 9),
  },
  {
    id: 'c-greenearth',
    name: 'GreenEarth Agro Logistics',
    category: 'Logistics',
    city: 'Bhilad',
    area: 'Bhilad Border Depot',
    service: 'Brand & logo',
    requirement: 'A new logo and brand pack, then a fleet tracking screen mock-up.',
    progress: 40,
    deadline: addDays(toISODate(), 21),
  },
  {
    id: 'c-vanguard',
    name: 'Vanguard Precision Tools',
    category: 'Manufacturing',
    city: 'Silvassa',
    area: 'Silvassa Industrial Estate',
    service: 'Product catalogue',
    requirement: 'An online product catalogue that buyers can search and download.',
    progress: 15,
    deadline: addDays(toISODate(), 38),
  },
]

/** Businesses that could be saved as leads. */
export const sampleDirectory = [
  {
    id: 'd-sainath',
    name: 'Shree Sainath Restaurant',
    category: 'Food & Hospitality',
    city: 'Naroli',
    area: 'Naroli Cross Road',
    lat: 20.2985,
    lng: 72.9552,
    needs: ['No website', 'Maps listing'],
    need: 'No website or menu online.',
  },
  {
    id: 'd-greenearth',
    name: 'GreenEarth Agro Logistics',
    category: 'Logistics',
    city: 'Bhilad',
    area: 'Bhilad Border Depot',
    lat: 20.2842,
    lng: 72.9004,
    needs: ['Needs a logo'],
    need: 'Brand identity is outdated.',
  },
  {
    id: 'd-homestay',
    name: 'Khanvel Valley Homestay',
    category: 'Tourism',
    city: 'Khanvel',
    area: 'Khanvel Eco Route',
    lat: 20.1836,
    lng: 73.0402,
    needs: ['Social media', 'Needs SEO'],
    need: 'Weak social presence and search ranking.',
  },
  {
    id: 'd-udyog',
    name: 'Dan Udyog Fast Foods',
    category: 'Food & Hospitality',
    city: 'Silvassa',
    area: 'Silvassa Industrial Estate',
    lat: 20.2697,
    lng: 73.0211,
    needs: ['E-commerce / billing'],
    need: 'Needs an online lunch pre-order menu.',
  },
  {
    id: 'd-vanguard',
    name: 'Vanguard Polymer Extrusions',
    category: 'Manufacturing',
    city: 'Naroli',
    area: 'Naroli GIDC Gate 4',
    lat: 20.3068,
    lng: 72.9461,
    needs: ['No website', 'Needs a logo'],
    need: 'No website; export catalogue needs a redesign.',
  },
  {
    id: 'd-dudhni',
    name: 'Dudhni Lake Watersports',
    category: 'Tourism',
    city: 'Dudhni',
    area: 'Dudhni Jetty',
    lat: 20.1015,
    lng: 73.1017,
    needs: ['Maps listing', 'E-commerce / billing'],
    need: 'No online booking and an unclaimed map listing.',
  },
  {
    id: 'd-masat',
    name: 'Masat Packaging Works',
    category: 'Manufacturing',
    city: 'Masat',
    area: 'Masat Industrial Estate',
    lat: 20.2561,
    lng: 72.9889,
    needs: ['No website', 'Needs SEO'],
    need: 'Buyers cannot find a product list online.',
  },
  {
    id: 'd-orchards',
    name: 'Dadra Garden Orchards',
    category: 'Retail',
    city: 'Dadra',
    area: 'Dadra Town Road',
    lat: 20.3197,
    lng: 72.9663,
    needs: ['Social media', 'Needs a logo'],
    need: 'Seasonal produce with no consistent branding.',
  },
  {
    id: 'd-rakholi',
    name: 'Rakholi Hardware Mart',
    category: 'Retail',
    city: 'Rakholi',
    area: 'Rakholi Crossroad',
    lat: 20.2304,
    lng: 73.0188,
    needs: ['Maps listing'],
    need: 'Map pin shows an old phone number.',
  },
]

/** The service propositions of the Services page (frontend only until the backend exists). */
export const sampleServices = () => [
  {
    id: 'svc-menu',
    title: 'Single-Page WhatsApp Menu & QR Ordering',
    summary: 'QR menu with WhatsApp ordering for local restaurants and highway dhabas.',
    tags: ['Food & Hospitality', 'WhatsApp', 'Static web', 'QR code'],
    problem:
      'Restaurants around Naroli and Silvassa reprint laminated menus whenever prices change. Paper menus wear out, and English-only descriptions are hard for many customers.',
    solution:
      'A fast one-page menu that sends orders to WhatsApp, with table QR stickers and a Gujarati/Hindi toggle. No server to maintain.',
    hook: 'Stop reprinting menus: go live with a bilingual WhatsApp menu in 48 hours.',
    pitch:
      'Namaste [Client Name],\n\nI noticed [Business Name] in [City/Area]. I build simple digital menus: your customers scan a QR code at the table and send their order straight to your WhatsApp, with no app to download and no monthly commission.\n\nCan I drop by for 5 minutes this week to show you on your phone?\n\nBest regards,\n[Your Name]',
    description:
      'A one-page digital menu that your customers open by scanning a QR code at the table. They pick their dishes and the order lands straight on your WhatsApp, in Gujarati, Hindi or English. Prices change in minutes, with no reprinting and no app to download.',
    points: ['Goes live in 48 hours', 'Gujarati, Hindi and English toggle', 'Orders arrive straight on WhatsApp', 'Table QR stickers included', 'No server or monthly fee to maintain'],
    uses: 14,
  },
  {
    id: 'svc-seo',
    title: 'Local SEO & Google Business Profile',
    summary: 'Fix map listings and help nearby customers find the business first.',
    tags: ['Retail', 'Local search', 'Maps'],
    problem:
      'Shops lose walk-in customers because their map pins show old phone numbers, "temporarily closed" flags or no reviews.',
    solution:
      'Profile verification help, local keywords, a counter review stand and ready-made WhatsApp review requests.',
    hook: 'Help local customers find you on the map before they drive to Vapi.',
    pitch:
      'Hello [Client Name],\n\nI searched for [Business Name] in [City/Area] and found the map listing could be doing much more for you. I can verify it, correct the details and help you collect reviews.\n\nMay I send you a short free check of your listing?\n\nRegards,\n[Your Name]',
    description:
      'Many shops lose walk-in customers because their map pin shows an old number, a closed flag or no reviews. We verify and correct the Google Business Profile, add the keywords nearby customers search for, and set up an easy way to collect reviews.',
    points: ['Profile verification and correction', 'Local keywords for your town', 'Counter stand to collect reviews', 'Ready-made WhatsApp review requests', 'Short monthly check of your listing'],
    uses: 22,
  },
  {
    id: 'svc-catalogue',
    title: 'B2B Product Catalogue & GST Quotations',
    summary: 'A light online catalogue that produces pro-forma GST quotations.',
    tags: ['Manufacturing', 'Catalogue', 'Laravel'],
    problem:
      'Manufacturers email heavy PDF price lists. Buyers cannot search them, so orders stall and GST details go missing.',
    solution:
      'A searchable online line sheet with instant pro-forma PDF quotations, HSN codes and a share-to-WhatsApp button.',
    hook: 'Turn your Excel price sheet into enquiries buyers can send in one tap.',
    pitch:
      'Hello [Client Name],\n\n[Business Name] could share its product range as a fast, searchable web catalogue instead of a large PDF, with quotations generated in seconds.\n\nWould you have 10 minutes for a quick preview?\n\nRegards,\n[Your Name]',
    description:
      'A searchable online catalogue that replaces the heavy PDF price list you email to buyers. Buyers find a product in seconds, and a GST pro-forma quotation is made in one tap. The product range can be shared on WhatsApp with a single link.',
    points: ['Searchable product line sheet', 'Instant pro-forma GST quotation PDF', 'HSN codes on every product', 'Share to WhatsApp in one tap', 'Update prices from an Excel sheet'],
    uses: 9,
  },
]

/** Blog posts, newest first. `section` is a POST_SECTIONS id; `cover` is '' for none. */
const postCards = [
  { id: 1, date: addDays(toISODate(), -2), status: 'published', section: 'case', minutes: 6, cover: orderingArt,
    title: 'Zero-Commission WhatsApp Ordering for Rural Restaurants',
    excerpt: 'A lightweight WhatsApp menu and kitchen-ticket workflow for family-run eateries, with no aggregator fees.',
    tags: ['WhatsApp', 'Performance'] },
  { id: 2, date: addDays(toISODate(), -10), status: 'published', section: 'tech', minutes: 8, cover: invoiceArt,
    title: 'Offline-First GST Invoicing with PostgreSQL Sync',
    excerpt: 'Keeping billing running at a timber yard when the rural fibre connection drops for hours.',
    tags: ['PostgreSQL', 'GST'] },
  { id: 3, date: addDays(toISODate(), -18), status: 'published', section: 'case', minutes: 5, cover: fabricArt,
    title: 'Sub-Second Fabric Catalogue for Naroli Weavers',
    excerpt: 'Replacing heavy PDF forwards on WhatsApp with a small, searchable swatch index.',
    tags: ['Performance', 'WhatsApp'] },
  { id: 4, date: addDays(toISODate(), -24), status: 'draft', section: 'ops', minutes: 4, cover: '',
    title: 'Quarterly GST Filing Checklist for Solo Consultants',
    excerpt: 'Reconciling UPI retainers, TDS certificates and GSTR-1 exports in under an hour.',
    tags: ['GST'] },
  { id: 5, date: addDays(toISODate(), -33), status: 'published', section: 'case', minutes: 7, cover: homestayArt,
    title: 'Direct Room Booking for Khanvel Homestays',
    excerpt: 'Helping three riverside cottages reach weekend travellers without booking-site commissions.',
    tags: ['PostgreSQL'] },
  { id: 6, date: addDays(toISODate(), -41), status: 'draft', section: 'tech', minutes: 5, cover: pharmacyArt,
    title: 'Batch Expiry Alerts for Medical Stores',
    excerpt: 'A morning WhatsApp digest that flags stock close to expiry, weeks ahead.',
    tags: ['WhatsApp', 'PostgreSQL'] },
  { id: 7, date: addDays(toISODate(), -52), status: 'published', section: 'ops', minutes: 6, cover: deskArt,
    title: 'Structuring Fixed-Scope Retainers for Local Businesses',
    excerpt: 'Why milestone billing over UPI cut down late payments.',
    tags: ['GST'] },
  { id: 8, date: addDays(toISODate(), -63), status: 'published', section: 'tech', minutes: 9, cover: speedArt,
    title: 'What Makes a Page Load on a Weak Signal',
    excerpt: 'The few changes that mattered most for visitors on slow mobile data.',
    tags: ['Performance'] },
  { id: 9, date: addDays(toISODate(), -80), status: 'published', section: 'ops', minutes: 3, cover: '',
    title: 'A Client Onboarding Checklist That Fits on One Page',
    excerpt: 'The questions to ask before the first line of work, so the scope stays clear.',
    tags: ['Onboarding'] },
]

const FIRST_BODY = `A family-run eatery took orders by phone and lost some of them in the dinner rush. A delivery
platform would have taken a large commission on every order.

## Where orders went missing

Two evenings beside the counter showed the same three causes.

- Orders written on loose slips that never reached the kitchen.
- Table numbers misheard over the noise.
- A phone left unanswered while the owner was serving.

> If it needs a new device, the staff will stop using it.

## A menu that orders on WhatsApp

A small menu page opens from a QR code on the table. It builds the order as a ready message.

\`\`\`js orderLink.js
export function orderLink(phone, table, items) {
  const lines = items.map((item) => item.qty + ' x ' + item.name)
  const text = ['Table ' + table, ...lines].join('\\n')
  return 'https://wa.me/' + phone + '?text=' + encodeURIComponent(text)
}
\`\`\`

## What changed

| Task | Before | After |
| --- | --- | --- |
| Taking an order | 3 minutes | 40 seconds |
| Commission | 22% or more | None |
| New hardware | Tablet | None |
`

/** The posts with the fields the editor adds. */
export const samplePosts = postCards.map((post, index) => ({
  subtitle: '',
  metric: '',
  ...post,
  ...(index === 0
    ? {
        subtitle: 'How a roadside kitchen keeps its full margin with a static menu and WhatsApp.',
        metric: 'No commission per order',
        body: FIRST_BODY,
      }
    : { body: `## Overview\n\n${post.excerpt}` }),
}))
