// SAMPLE DATA, NOT REAL. Nothing here comes from the server or the database.
// Every made-up value the shell and Home show is in this file; replace it as the
// real features (leads, notifications) are built. The profile is real (see stores/profile.js);
// so is the signed-in email (auth store).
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

/** Follow-up dates are counted from `today`, so the sample never goes stale. */
export function sampleLeads(today = toISODate()) {
  const day = (offset) => addDays(today, offset)

  return [
    {
      id: 'lead-sainath',
      code: 'LD-001',
      directoryId: 'd-sainath',
      name: 'Shree Sainath Restaurant',
      category: 'Food & Hospitality',
      city: 'Naroli',
      contact: 'Dinesh Purohit',
      status: 'new',
      priority: true,
      followUp: day(0),
      followUpNote: 'Visit in person after the lunch rush and show the QR menu demo.',
    },
    {
      id: 'lead-textiles',
      code: 'LD-002',
      directoryId: null,
      name: 'Silvassa Textiles Ltd',
      category: 'Textiles',
      city: 'Silvassa',
      contact: 'Sunil Singhania',
      status: 'won',
      priority: false,
      followUp: day(4),
      followUpNote: 'Collect feedback on the milestone 4 staging release.',
    },
    {
      id: 'lead-greenearth',
      code: 'LD-003',
      directoryId: 'd-greenearth',
      name: 'GreenEarth Agro Logistics',
      category: 'Logistics',
      city: 'Bhilad',
      contact: 'Karan Mahajan',
      status: 'talks',
      priority: false,
      followUp: day(1),
      followUpNote: 'Call about the fleet tracking screens and pricing.',
    },
    {
      id: 'lead-homestay',
      code: 'LD-004',
      directoryId: 'd-homestay',
      name: 'Khanvel Valley Homestay',
      category: 'Tourism',
      city: 'Khanvel',
      contact: 'Devendra Solanki',
      status: 'replied',
      priority: false,
      followUp: day(3),
      followUpNote: 'Review the sample booking page together.',
    },
    {
      id: 'lead-vanguard',
      code: 'LD-005',
      directoryId: 'd-vanguard',
      name: 'Vanguard Polymer Extrusions',
      category: 'Manufacturing',
      city: 'Naroli',
      contact: 'Pooja Chhabra',
      status: 'contacted',
      priority: false,
      followUp: day(5),
      followUpNote: 'Follow up on the catalogue redesign proposal.',
    },
    {
      id: 'lead-udyog',
      code: 'LD-006',
      directoryId: 'd-udyog',
      name: 'Dan Udyog Fast Foods',
      category: 'Food & Hospitality',
      city: 'Silvassa',
      contact: 'Irfan Vohra',
      status: 'contacted',
      priority: false,
      followUp: day(-3),
      followUpNote: 'Quotation for the billing setup is with the owner. Call to confirm.',
    },
    {
      id: 'lead-resort',
      code: 'LD-007',
      directoryId: null,
      name: 'Khanvel Eco Resort',
      category: 'Tourism',
      city: 'Khanvel',
      contact: 'Anandita Verma',
      status: 'won',
      priority: false,
      followUp: day(8),
      followUpNote: '',
    },
    {
      id: 'lead-artisans',
      code: 'LD-008',
      directoryId: null,
      name: 'Naroli Artisans Guild',
      category: 'Retail',
      city: 'Naroli',
      contact: 'Meena Gamit',
      status: 'won',
      priority: false,
      followUp: null,
      followUpNote: '',
    },
    {
      id: 'lead-coldstore',
      code: 'LD-009',
      directoryId: null,
      name: 'Silvassa Cold Storage',
      category: 'Logistics',
      city: 'Silvassa',
      contact: 'Harshad Desai',
      status: 'contacted',
      priority: false,
      followUp: day(6),
      followUpNote: '',
    },
    {
      id: 'lead-motors',
      code: 'LD-010',
      directoryId: null,
      name: 'Sai Motors Workshop',
      category: 'Local Services',
      city: 'Silvassa',
      contact: 'Mahesh Patil',
      status: 'replied',
      priority: false,
      followUp: day(2),
      followUpNote: 'Send photos of the review stand before visiting.',
    },
    {
      id: 'lead-alok',
      code: 'LD-011',
      directoryId: null,
      name: 'Alok Electro Cables',
      category: 'Manufacturing',
      city: 'Bhilad',
      contact: 'Alok Sharma',
      status: 'lost',
      priority: false,
      followUp: null,
      followUpNote: '',
    },
    {
      id: 'lead-quarry',
      code: 'LD-012',
      directoryId: null,
      name: 'Madhuban Stone Quarry',
      category: 'Manufacturing',
      city: 'Khanvel',
      contact: '',
      status: 'not-interested',
      priority: false,
      followUp: null,
      followUpNote: '',
    },
  ]
}

/**
 * The one sample edit address, /experience/<this>/edit: the first entry's title as a name.
 * The backend will give every entry its own.
 */
export const sampleEditSlug = 'e-commerce-ledger-payment-gateway'

/** The long explanation on the first entry's detail page (sample). Plain text, no limit. */
const sampleLedgerDetails = [
  'Overview\nSilvassa Textiles Ltd kept stock, wholesale bills and payments in separate registers. The goal was one system the office could use every day without training.',
  'What I built\nAn inventory list with batch quantities, a wholesale checkout that prints a bill, and UPI payment collection. Each payment is matched to its bill automatically, and anything unmatched is listed for the accountant.',
  'How it was done\nThe work was delivered in stages: stock first, then billing, then payments. Each stage ran beside the old registers until the figures agreed.',
  'Result\nThe office could see what was in stock and which bills were unpaid from one screen.',
].join('\n\n')

/** Work records on the Experience page (sample), newest first. */
export const sampleExperiences = [
  [
    'exp-ledger',
    'E-Commerce Ledger & Payment Gateway',
    'Silvassa Textiles Ltd',
    'Jan 2024 – Mar 2025',
    'Commerce',
    'Silvassa',
    'Built a custom inventory and checkout system for a local manufacturer, covering wholesale billing, UPI payments and automatic reconciliation across Gujarat and Maharashtra.',
  ],
  [
    'exp-directory',
    'Local Business Directory & SEO Engine',
    'DNH Commerce Hub',
    '2023 – 2024',
    'Directory',
    'Vapi',
    'Engineered a search-friendly directory for more than 400 local merchants, with location-based indexing, WhatsApp enquiry links and catalogue publishing.',
  ],
  [
    'exp-resort',
    'Hospitality Reservation & Room Portal',
    'Khanvel Valley Resort',
    '2023',
    'Direct booking',
    'Khanvel',
    'Redesigned the booking portal with commission-free reservations, weekend pricing, instant UPI payments and a front-desk dashboard.',
  ],
  [
    'exp-dispatch',
    'Agro Supply Chain Dispatch Tracker',
    'GreenEarth Agro Logistics',
    '2022 – 2023',
    'Dispatch system',
    'Bhilad',
    'Internal fleet log and SMS dispatch updates for agricultural haulage, recording vehicle weights and transit timesheets.',
  ],
  [
    'exp-menu',
    'Multi-Language Restaurant Menu System',
    'Shree Sainath Hospitality',
    '2022',
    'POS app',
    'Naroli',
    'QR menu and ordering with Gujarati and Hindi, kitchen order slips and a daily cash summary export.',
  ],
  [
    'exp-brand',
    'Brand Identity & Digital Toolkit',
    'Naroli Artisans Guild',
    '2021 – 2022',
    'Brand & system',
    'Naroli',
    'Brand guidelines, design system and catalogue site presenting Warli artisan products to buyers in Mumbai, Surat and export fairs.',
  ],
].map(([id, title, org, period, tag, location, description], index) => ({
  id,
  // The name used in the entry's address.
  slug: title
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, ''),
  // Only the first entry has a sample certificate, so the others show the empty state.
  certificate: index === 0 ? { name: 'sample-certificate.jpg', size: 1468006 } : null,
  // Only the first entry has a sample explanation, so the others show the empty state.
  details: index === 0 ? sampleLedgerDetails : '',
  title,
  org,
  period,
  tag,
  location,
  description,
  proofUrl: 'https://example.com/project-proof',
}))
