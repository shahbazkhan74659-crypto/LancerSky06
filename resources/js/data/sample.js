// SAMPLE DATA, NOT REAL. Nothing here comes from the server or the database.
// Every made-up value the shell and Home show is in this file; replace it as the
// real features (projects, notifications) are built. The profile, the leads and the blog posts are real (see
// stores/profile.js and stores/leads.js); so is the signed-in email (auth store).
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

/** Invented comments, shown on the featured blog post and Library work only. No real people. */
export const sampleComments = [
  {
    id: 's-1',
    name: 'Anita Rao',
    daysAgo: 1,
    body: 'The before and after numbers make the point very clearly.',
    replies: [{ id: 's-1r', mine: true, daysAgo: 0, body: 'Thanks Anita. I will add the next month\'s figures too.' }],
  },
  { id: 's-2', name: 'Dev Mehta', daysAgo: 3, body: 'Could you share how long the setup took?', replies: [] },
  { id: 's-3', name: 'Meera Nair', daysAgo: 6, body: 'Simple and practical. I am trying this for my shop.', replies: [] },
  { id: 's-4', name: 'Nikhil Shah', daysAgo: 7, body: 'Very useful, thank you for writing this.', replies: [] },
  { id: 's-5', name: 'Kavya Menon', daysAgo: 7, body: 'Clear and to the point.', replies: [] },
  { id: 's-6', name: 'Vikram Joshi', daysAgo: 8, body: 'How many orders can one phone handle in a day?', replies: [] },
  { id: 's-7', name: 'Farhan Ali', daysAgo: 8, body: 'I did not know this could be done without a paid app.', replies: [] },
  { id: 's-8', name: 'Pooja Desai', daysAgo: 9, body: 'Does it work for a shop that sells clothes too?', replies: [] },
  { id: 's-9', name: 'Sameer Khan', daysAgo: 9, body: 'We tried something similar and it saved us a lot of time.', replies: [] },
  { id: 's-10', name: 'Rohit Verma', daysAgo: 10, body: 'What did the owner think after the first week?', replies: [] },
  { id: 's-11', name: 'Neha Kulkarni', daysAgo: 10, body: 'The part about the menu layout helped me most.', replies: [] },
  { id: 's-12', name: 'Priya Iyer', daysAgo: 11, body: 'Can you write a follow-up about payments?', replies: [] },
  { id: 's-13', name: 'Imran Sheikh', daysAgo: 11, body: 'Saved this to read again later.', replies: [] },
  { id: 's-14', name: 'Ritu Sharma', daysAgo: 12, body: 'How does this work when the internet is slow?', replies: [] },
  { id: 's-15', name: 'Sneha Patil', daysAgo: 12, body: 'The screenshots would be a nice addition.', replies: [] },
  { id: 's-16', name: 'Arjun Rao', daysAgo: 13, body: 'Would love to see the numbers after three months.', replies: [] },
  { id: 's-17', name: 'Nikhil Shah', daysAgo: 13, body: 'My cousin runs a small eatery. Sending this over.', replies: [] },
  { id: 's-18', name: 'Kavya Menon', daysAgo: 14, body: 'I like that no commission is involved.', replies: [] },
  { id: 's-19', name: 'Vikram Joshi', daysAgo: 14, body: 'The steps are easy to follow.', replies: [] },
  { id: 's-20', name: 'Farhan Ali', daysAgo: 15, body: 'Good to see a local example for once.', replies: [] },
  { id: 's-21', name: 'Pooja Desai', daysAgo: 15, body: 'Very useful, thank you for writing this.', replies: [] },
  { id: 's-22', name: 'Sameer Khan', daysAgo: 16, body: 'Clear and to the point.', replies: [] },
  { id: 's-23', name: 'Rohit Verma', daysAgo: 16, body: 'How many orders can one phone handle in a day?', replies: [] },
  { id: 's-24', name: 'Neha Kulkarni', daysAgo: 17, body: 'I did not know this could be done without a paid app.', replies: [] },
  { id: 's-25', name: 'Priya Iyer', daysAgo: 17, body: 'Does it work for a shop that sells clothes too?', replies: [] },
  { id: 's-26', name: 'Imran Sheikh', daysAgo: 18, body: 'We tried something similar and it saved us a lot of time.', replies: [] },
  { id: 's-27', name: 'Ritu Sharma', daysAgo: 18, body: 'What did the owner think after the first week?', replies: [] },
  { id: 's-28', name: 'Sneha Patil', daysAgo: 19, body: 'The part about the menu layout helped me most.', replies: [] },
  { id: 's-29', name: 'Arjun Rao', daysAgo: 19, body: 'Can you write a follow-up about payments?', replies: [] },
  { id: 's-30', name: 'Nikhil Shah', daysAgo: 20, body: 'Saved this to read again later.', replies: [] },
  { id: 's-31', name: 'Kavya Menon', daysAgo: 20, body: 'How does this work when the internet is slow?', replies: [] },
  { id: 's-32', name: 'Vikram Joshi', daysAgo: 21, body: 'The screenshots would be a nice addition.', replies: [] },
  { id: 's-33', name: 'Farhan Ali', daysAgo: 21, body: 'Would love to see the numbers after three months.', replies: [] },
  { id: 's-34', name: 'Pooja Desai', daysAgo: 22, body: 'My cousin runs a small eatery. Sending this over.', replies: [] },
  { id: 's-35', name: 'Sameer Khan', daysAgo: 22, body: 'I like that no commission is involved.', replies: [] },
  { id: 's-36', name: 'Rohit Verma', daysAgo: 23, body: 'The steps are easy to follow.', replies: [] },
  { id: 's-37', name: 'Neha Kulkarni', daysAgo: 23, body: 'Good to see a local example for once.', replies: [] },
  { id: 's-38', name: 'Priya Iyer', daysAgo: 24, body: 'Very useful, thank you for writing this.', replies: [] },
  { id: 's-39', name: 'Imran Sheikh', daysAgo: 24, body: 'Clear and to the point.', replies: [] },
  { id: 's-40', name: 'Ritu Sharma', daysAgo: 25, body: 'How many orders can one phone handle in a day?', replies: [] },
  { id: 's-41', name: 'Sneha Patil', daysAgo: 25, body: 'I did not know this could be done without a paid app.', replies: [] },
  { id: 's-42', name: 'Arjun Rao', daysAgo: 26, body: 'Does it work for a shop that sells clothes too?', replies: [] },
  { id: 's-43', name: 'Nikhil Shah', daysAgo: 26, body: 'We tried something similar and it saved us a lot of time.', replies: [] },
  { id: 's-44', name: 'Kavya Menon', daysAgo: 27, body: 'What did the owner think after the first week?', replies: [] },
  { id: 's-45', name: 'Vikram Joshi', daysAgo: 27, body: 'The part about the menu layout helped me most.', replies: [] },
  { id: 's-46', name: 'Farhan Ali', daysAgo: 28, body: 'Can you write a follow-up about payments?', replies: [] },
  { id: 's-47', name: 'Pooja Desai', daysAgo: 28, body: 'Saved this to read again later.', replies: [] },
  { id: 's-48', name: 'Sameer Khan', daysAgo: 29, body: 'How does this work when the internet is slow?', replies: [] },
  { id: 's-49', name: 'Rohit Verma', daysAgo: 29, body: 'The screenshots would be a nice addition.', replies: [] },
  { id: 's-50', name: 'Neha Kulkarni', daysAgo: 30, body: 'Would love to see the numbers after three months.', replies: [] },
  { id: 's-51', name: 'Priya Iyer', daysAgo: 30, body: 'My cousin runs a small eatery. Sending this over.', replies: [] },
  { id: 's-52', name: 'Imran Sheikh', daysAgo: 31, body: 'I like that no commission is involved.', replies: [] },
  { id: 's-53', name: 'Ritu Sharma', daysAgo: 31, body: 'The steps are easy to follow.', replies: [] },
]
