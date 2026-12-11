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

/** What the Clients page shows about each sample lead, by id. `age` is days since it changed. */
const LEAD_DETAILS = {
  'lead-sainath': {
    role: 'Proprietor',
    phone: '+91 98251 00000',
    needs: ['No website', 'Maps listing', 'E-commerce / billing'],
    value: 18500,
    notes: [{ text: 'Met the owner and handed over a card. Agreed to a demo this afternoon.' }],
    age: 0,
  },
  'lead-textiles': {
    role: 'Operations Head',
    phone: '+91 98252 11111',
    needs: ['E-commerce / billing'],
    value: 340000,
    age: 60,
  },
  'lead-greenearth': {
    role: 'Logistics Director',
    phone: '+91 98253 22222',
    needs: ['Needs a logo', 'E-commerce / billing'],
    value: 195000,
    age: 34,
  },
  'lead-homestay': {
    role: 'Owner',
    phone: '+91 98254 33333',
    needs: ['Social media', 'Needs SEO'],
    value: 120000,
    age: 21,
  },
  'lead-vanguard': {
    role: 'Marketing Lead',
    phone: '+91 98255 44444',
    needs: ['No website', 'Needs a logo'],
    value: 60000,
    age: 15,
  },
  'lead-udyog': {
    role: 'Owner',
    phone: '+91 98256 55555',
    needs: ['E-commerce / billing'],
    value: 25000,
    age: 12,
  },
  'lead-resort': {
    role: 'General Manager',
    phone: '+91 98257 66666',
    needs: ['Needs a logo', 'E-commerce / billing'],
    value: 150000,
    description: 'Resort rebrand with a property management integration.',
    age: 48,
  },
  'lead-artisans': {
    role: 'Coordinator',
    phone: '+91 98258 77777',
    needs: ['Needs a logo'],
    value: 85000,
    description: 'Craft cooperative that needed a brand kit and catalogue site.',
    age: 120,
  },
  'lead-coldstore': { phone: '+91 98259 88888', needs: ['No website'], value: 45000, age: 9 },
  'lead-motors': { phone: '+91 98250 99999', needs: ['Maps listing'], value: 12000, age: 8 },
  'lead-alok': {
    phone: '+91 98260 12121',
    needs: ['Needs SEO'],
    value: 30000,
    description: 'Chose an in-house option.',
    age: 40,
  },
  'lead-quarry': {
    phone: '+91 98261 34343',
    needs: ['No website'],
    value: 0,
    description: 'No digital work planned.',
    age: 30,
  },
}

/** Follow-up dates are counted from `today`, so the sample never goes stale. */
export function sampleLeads(today = toISODate()) {
  const day = (offset) => addDays(today, offset)

  const leads = [
    {
      id: 'lead-sainath',
      code: 'LD-001',
      directoryId: 'd-sainath',
      name: 'Shree Sainath Restaurant',
      category: 'Food & Hospitality',
      city: 'Naroli',
      contact: 'Dinesh Purohit',
      whatsapp: '98250 00111',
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
      whatsapp: '98250 00222',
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

  return leads.map((lead) => {
    const { age, ...details } = LEAD_DETAILS[lead.id]
    return {
      role: '',
      description: '',
      notes: [],
      ...lead,
      ...details,
      updatedAt: `${day(-age)}T10:30:00`,
    }
  })
}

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
