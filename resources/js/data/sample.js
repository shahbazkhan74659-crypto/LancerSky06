// SAMPLE DATA, NOT REAL. Nothing here comes from the server or the database.
// Every made-up value the shell and Home show is in this file; replace it as the
// real features (projects, notifications) are built. The profile, the leads and the blog posts are real (see
// stores/profile.js and stores/leads.js); so is the signed-in email (auth store).
import { addDays, toISODate } from '@/utils/dates'

export const sampleUnreadNotifications = 6

/** A drawn web page in one colour (a browser bar, a headline, three blocks), as a small picture. */
function screenshot(colour) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360">
<rect width="640" height="360" fill="#f6f4ee"/><rect width="640" height="34" fill="#0b1622"/>
<rect x="32" y="60" width="576" height="130" fill="${colour}"/>
<g fill="#ffffff"><rect x="58" y="92" width="270" height="20"/><rect x="58" y="124" width="190" height="10" opacity="0.7"/><rect x="58" y="148" width="92" height="22"/></g>
<g fill="${colour}" opacity="0.28"><rect x="32" y="212" width="178" height="116"/><rect x="231" y="212" width="178" height="116"/><rect x="430" y="212" width="178" height="116"/></g>
</svg>`
  return `data:image/svg+xml,${encodeURIComponent(svg)}`
}

/**
 * The projects Home could list, in the shape of the real ones (status 'progress' means running).
 * Only the running ones are shown; the others are here so that filter can be seen at work.
 */
export const sampleProjects = [
  {
    id: 'p-1',
    title: 'Sainath Restaurant website',
    type: 'website',
    status: 'progress',
    summary: 'A simple website with an online menu and a QR code for each table.',
    tags: ['Vue', 'Laravel', 'Tailwind CSS', 'QR codes'],
    started: addDays(toISODate(), -75),
    cover: screenshot('#b4462b'),
    liveUrl: 'https://example.com',
    likes: 6,
    comments: 2,
  },
  {
    id: 'p-2',
    title: 'GreenEarth brand pack',
    type: 'design',
    status: 'progress',
    summary: 'Logo, colours and social media templates for an organic farm.',
    tags: ['Figma', 'Branding'],
    started: addDays(toISODate(), -40),
    cover: screenshot('#1f6f50'),
    liveUrl: '',
    likes: 3,
    comments: 0,
  },
  {
    id: 'p-3',
    title: 'Vanguard product catalogue',
    type: 'app',
    status: 'progress',
    summary: 'A searchable product catalogue with price lists and enquiry forms for a manufacturer.',
    tags: ['Vue', 'Laravel', 'PostgreSQL', 'Search', 'PDF export'],
    started: addDays(toISODate(), -120),
    cover: '',
    liveUrl: '',
    likes: 1,
    comments: 1,
  },
  {
    id: 'p-4',
    title: 'LancerSky',
    type: 'app',
    status: 'progress',
    summary: 'My own workspace for clients, services, projects, the blog and the library.',
    tags: ['Laravel', 'Vue', 'PostgreSQL', 'Tailwind CSS', 'Pinia'],
    started: addDays(toISODate(), -380),
    cover: screenshot('#1d6fa5'),
    liveUrl: '',
    likes: 12,
    comments: 4,
  },
  {
    id: 'p-5',
    title: 'Local SEO for Naroli clinics',
    type: 'seo',
    status: 'progress',
    summary: 'Search listings, structured data and service pages for three neighbourhood clinics.',
    tags: ['Technical SEO', 'Schema.org', 'GA4'],
    started: addDays(toISODate(), -18),
    cover: screenshot('#6a3fa0'),
    liveUrl: 'https://example.com',
    likes: 0,
    comments: 0,
  },
  {
    id: 'p-6',
    title: 'Portfolio website',
    type: 'website',
    status: 'live',
    summary: 'My personal portfolio.',
    tags: ['Astro'],
    started: addDays(toISODate(), -300),
    cover: '',
    liveUrl: 'https://example.com',
    likes: 9,
    comments: 1,
  },
  {
    id: 'p-7',
    title: 'Homestay booking page',
    type: 'website',
    status: 'archived',
    summary: 'A booking page for a homestay.',
    tags: ['Vue'],
    started: addDays(toISODate(), -500),
    cover: '',
    liveUrl: '',
    likes: 2,
    comments: 0,
  },
  {
    id: 'p-8',
    title: 'Local business map',
    type: 'app',
    status: 'live',
    summary: 'A small map of local businesses.',
    tags: ['Leaflet'],
    started: addDays(toISODate(), -200),
    cover: '',
    liveUrl: '',
    likes: 4,
    comments: 1,
  },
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
