// Six made-up experiences, one for each layout. Frontend only: there is no experiences table yet.
// Each entry has exactly the shape of the Add / Edit form, so the list, the detail page and the
// edit form all read the same data. Images are only a name and a size; nothing is stored.
// Links use the reserved ".example" ending, so they can never open a real site.

const ledgerJob = {
  type: 'job',
  title: 'Frontend Developer',
  company: 'Silvassa Textiles Ltd',
  link: 'https://silvassatextiles.example',
  location: 'Silvassa',
  start: '2023-01-09',
  end: '2025-03-28',
  description:
    'Owned the Vue.js billing console for a textile maker: GST invoices, challans and stock screens used every day by dispatch clerks.',
  about:
    'Joining Silvassa Textiles Ltd straight after my internship gave me two full years inside a working manufacturing business where software failures immediately stall physical dispatch trucks. Every interface decision had to serve operators working under shift deadlines on standard office monitors.\n\nOver 27 months, I helped migrate three separate tally-era workflows into a unified Vue.js frontend backed by clean REST endpoints. That experience shaped how I structure dense data tables, keyboard shortcuts and predictable ledger layouts in my freelance work today.',
  job: {
    speciality: 'ERP & GST Billing',
    employmentType: 'Full-time',
    responsibilities: [
      {
        id: 's1',
        role: 'Billing console',
        text: 'Architected and maintained the internal Vue.js billing console used daily by 14 dispatch clerks across Silvassa and Vapi mills.',
      },
      {
        id: 's2',
        role: 'Invoicing',
        text: 'Built GST-compliant tax invoice previews, credit-note workflows and batch challan printing templates with zero rounding drift.',
      },
      {
        id: 's3',
        role: 'Integrations',
        text: 'Integrated REST APIs for yarn lot inventory, loom-floor production logs and automated transporter LR tracking.',
      },
      {
        id: 's4',
        role: 'Data quality',
        text: 'Reduced keyboard-entry errors on high-volume order forms by adding inline HSN validation and tabular shortcut navigation.',
      },
      {
        id: 's5',
        role: 'Mentor',
        text: 'Mentored two junior frontend hires on component reuse, Pinia state patterns and quarterly release QA checklists.',
      },
    ],
    focus:
      'High-density financial tables, keyboard-first ERP forms and reliable GST billing interfaces.',
    skills: [
      'Vue.js 3',
      'Pinia',
      'Tailwind CSS',
      'TypeScript',
      'REST APIs',
      'GST invoicing',
      'Vite',
      'Laravel Blade',
    ],
    achievements: [
      {
        id: 's1',
        label: 'Billing speed',
        value: '42%',
        note: 'Faster end-of-day GST invoice generation after replacing legacy spreadsheets.',
      },
      {
        id: 's2',
        label: 'Modules shipped',
        value: '18',
        note: 'Production billing, challan and inventory screens delivered over 9 quarters.',
      },
      {
        id: 's3',
        label: 'Dispatch accuracy',
        value: '99.4%',
        note: 'Tax and HSN code validation pass rate across 30+ regional textile depots.',
      },
    ],
    milestones: [
      {
        id: 's1',
        title: 'Joined as Junior Frontend Developer',
        date: '2023-01-09',
        note: 'Onboarded to the ERP team in Silvassa and began auditing legacy dispatch forms.',
      },
      {
        id: 's2',
        title: 'First production release',
        date: '2023-06-19',
        note: 'Shipped v1.0 of the Vue.js GST dispatch billing module across 3 regional textile units.',
      },
      {
        id: 's3',
        title: 'Promoted to Frontend Developer',
        date: '2024-04-01',
        note: 'Took full ownership of the billing and ledger UI and mentored two junior hires.',
      },
      {
        id: 's4',
        title: 'Completed tenure and handover',
        date: '2025-03-28',
        note: 'Delivered component documentation and moved to independent freelance work.',
      },
    ],
  },
}

const designInternship = {
  type: 'internship',
  title: 'UI/UX Design Intern',
  company: 'DNH Commerce Hub',
  link: 'https://dnhcommerce.example',
  location: 'Vapi',
  start: '2022-05-02',
  end: '2022-10-31',
  description:
    'Six months of field research and interface design for local wholesalers: wireframes, a trader directory and a reusable component kit.',
  about:
    'My six months at DNH Commerce Hub in Vapi were my first exposure to real-world product constraints. Instead of designing for idealized dashboards, I sat with local wholesalers and watched how they actually scan supplier lists, check phone numbers and verify GST details.\n\nWorking with the design team taught me to strip away decorative chrome and focus on legible hierarchy, clear empty states and component documentation that developers can implement without guesswork.',
  internship: {
    mode: 'On-site',
    department: 'Design team',
    work: [
      {
        id: 's1',
        text: 'Shadowed the design lead during field interviews with 18 small shop owners in Vapi GIDC and Daman to map wholesale order habits.',
      },
      {
        id: 's2',
        text: 'Converted paper-based trader directory listings into structured Figma wireframes with clear GST, phone and WhatsApp contact blocks.',
      },
      {
        id: 's3',
        text: 'Audited mobile readability and contrast on low-brightness Android phones used by warehouse supervisors.',
      },
      {
        id: 's4',
        text: 'Documented a reusable 24-component UI sticker sheet with spacing rules, button states and bilingual label length limits.',
      },
      {
        id: 's5',
        text: 'Presented weekly usability findings to the engineering pair and verified final HTML and CSS builds before staging sign-off.',
      },
    ],
    certificate: { name: 'dnh-internship-cert.png', size: 1468006 },
    projects: [
      {
        id: 's1',
        name: 'Vapi Trade Directory',
        category: 'Directory UI',
        description: 'Searchable B2B supplier cards with verified GST status and industrial zone filters.',
        tools: ['Figma', 'HTML / CSS'],
        url: 'https://dnhcommerce.example/directory',
      },
      {
        id: 's2',
        name: 'Merchant KYC Intake',
        category: 'Onboarding flow',
        description: 'Three-step shop verification flow designed for quick mobile completion by store owners.',
        tools: ['Figma', 'Whimsical'],
        url: '',
      },
      {
        id: 's3',
        name: 'Hub Component Kit',
        category: 'Design system',
        description: '24-component tokenised kit covering tables, filter bars and print-ready receipt cards.',
        tools: ['Figma tokens', 'Tailwind CSS'],
        url: '',
      },
    ],
  },
}

const directoryProject = {
  type: 'projects',
  title: 'Local Business Directory Engine',
  company: '',
  link: 'https://github.example/sample/directory-engine',
  location: 'Silvassa',
  start: '2025-06-02',
  end: '',
  description:
    'A personal search engine for local industrial businesses, with private bookmarks, no ads and pages that stay fast on budget connections.',
  about:
    'I started building the Local Business Directory Engine in June 2025 as the core data backbone for my own freelance prospecting across Dadra & Nagar Haveli and southern Gujarat. Every design decision puts speed, clean typography and verifiable business contact records first.\n\nCurrently at v0.4, the engine powers regional indexing, private bookmarking and structured experience logs, with map-based lead clustering planned for the next milestone.',
  projects: {
    subtitle: 'Personal Open-Source Build',
    status: 'In progress',
    team: 'Solo',
    platform: 'Web',
    version: 'v0.4',
    problem:
      'Freelancers and B2B buyers in industrial towns like Silvassa, Vapi and Daman rely on fragmented WhatsApp forwards and outdated spreadsheets to find local businesses. National directories bury regional workshops under paid ads and need heavy scripts that stall on budget connections.',
    screenshot: { name: 'directory-engine-v04.png', size: 421888 },
    frontend: ['Vue.js', 'Tailwind CSS'],
    backend: ['Laravel', 'PHP'],
    database: ['PostgreSQL'],
    features: [
      {
        id: 's1',
        title: 'Instant town and GIDC index',
        note: 'Full-text PostgreSQL search across industrial estates, PIN codes and trade categories.',
      },
      {
        id: 's2',
        title: 'Business-only contact records',
        note: 'Stores public office numbers, GSTIN references and work emails, with no personal data.',
      },
      {
        id: 's3',
        title: 'Private lead bookmarks',
        note: 'Save target firms into follow-up lists with status flags and outreach notes.',
      },
      {
        id: 's4',
        title: 'Zero-ad ledger layout',
        note: 'Alphabetical and relevance-sorted results with no sponsored placements or popups.',
      },
      {
        id: 's5',
        title: 'CSV and JSON backup',
        note: 'One-click local archive of saved directory entries for offline fieldwork.',
      },
      {
        id: 's6',
        title: 'Lightweight pages',
        note: 'Fast server-rendered Laravel views with small, focused Vue.js parts.',
      },
    ],
  },
}

const guildIdentity = {
  type: 'freelance',
  kind: 'logo',
  title: 'Brand Identity & Thumbnail Design',
  company: 'Naroli Artisans Guild',
  link: 'https://naroliartisans.example',
  location: 'Naroli',
  start: '2024-02-12',
  end: '2024-04-15',
  description:
    'A geometric emblem, thumbnail templates and catalogue covers for a craft guild, legible on kraft boxes and low-cost phone screens.',
  about:
    'Naroli Artisans Guild needed an identity that worked equally well on stamped kraft-paper shipping boxes and compressed WhatsApp status thumbnails. Keeping the mark geometric and single-colour ensured local screen printers could reproduce it cleanly without colour drift.\n\nDelivering the thumbnail pack as editable templates allowed the guild coordinator to publish weekly artisan stories independently after handover, without needing ongoing design retainers.',
  freelance: {
    serviceType: { logo: 'Logo and thumbnail design' },
    revisions: '2 rounds',
    brief:
      'We need a crisp emblem for our 28 bamboo and handloom craft families in Naroli, plus repeatable video and catalogue thumbnails that stay legible on WhatsApp forwards and low-cost mobile screens.',
    deliverables: [
      {
        id: 's1',
        title: 'Primary guild wordmark and stamp',
        note: 'Monochrome and two-tone vector marks for packaging ink stamps and woven labels.',
      },
      {
        id: 's2',
        title: 'YouTube and Reels thumbnail system',
        note: '12 reusable 16:9 templates for artisan story episodes and exhibition announcements.',
      },
      {
        id: 's3',
        title: 'WhatsApp catalogue cover cards',
        note: 'Square product category headers with high-contrast price and SKU callouts.',
      },
      {
        id: 's4',
        title: 'Print-ready style sheet',
        note: 'Colour codes, minimum print sizes and clear-space rules for local print shops.',
      },
    ],
    gallery: [
      {
        id: 's1',
        image: { name: 'guild-logo-grid.png', size: 318464 },
        caption: 'Guild geometric stamp and wordmark',
      },
      {
        id: 's2',
        image: { name: 'guild-thumbnails.png', size: 702464 },
        caption: 'Episode 01–06 thumbnail layouts',
      },
      {
        id: 's3',
        image: { name: 'guild-catalogue.png', size: 512000 },
        caption: 'WhatsApp category and wholesale price tiles',
      },
      {
        id: 's4',
        image: { name: 'guild-print-spec.png', size: 266240 },
        caption: 'Single-ink stamp and kraft box guidelines',
      },
    ],
    services: [
      'Logo design',
      'Thumbnail system',
      'Catalogue graphics',
      'Print guidelines',
      'Packaging stamp',
    ],
    outcome:
      'The guild launched its unified craft catalogue across 3 regional exhibitions, lifting wholesale enquiry clicks by 38% in the first quarter.',
  },
}

const resortWebsite = {
  type: 'freelance',
  kind: 'website',
  title: 'Frontend & Website Building',
  company: 'Daman Coastal Resorts & Villas',
  link: 'https://damancoastal.example',
  location: 'Daman',
  start: '2024-07-08',
  end: '2024-09-16',
  description:
    'Replaced a slow template site with a fast six-page resort website, with a room tariff table and direct WhatsApp booking enquiries.',
  about:
    'Most weekend visitors browsing Daman resorts are on highway 4G connections while travelling from Surat or Mumbai. Replacing a bloated theme with a lean static build and a focused Vue.js room filter solved the bounce rate problem.\n\nThe front desk team now receives structured WhatsApp booking messages with check-in dates, guest count and room type already filled in, cutting back-and-forth phone calls in half.',
  freelance: {
    serviceType: { website: 'Full website creation' },
    revisions: '2 rounds',
    brief:
      'Our old template site takes 8 seconds to open on mobile data and guests keep calling to ask room tariffs. Build a fast, clean multi-page website with clear room availability and direct WhatsApp booking enquiry.',
    deliverables: [
      {
        id: 's1',
        title: 'Responsive 6-page site',
        note: 'Home, Rooms, Dining, Beach access, Gallery and Contact in semantic HTML.',
      },
      {
        id: 's2',
        title: 'Room and tariff matrix',
        note: 'Filterable Vue.js room cards comparing weekday and weekend rates.',
      },
      {
        id: 's3',
        title: 'WhatsApp booking drawer',
        note: 'Validated date-range form that pre-fills a structured guest enquiry.',
      },
      {
        id: 's4',
        title: 'Media and cutover',
        note: 'Converted 42 resort photos to responsive WebP and migrated DNS.',
      },
    ],
    screenshot: { name: 'damancoastal-v2-desktop.png', size: 599040 },
    liveUrl: 'https://damancoastal.example/rooms',
    stack: ['Vue.js', 'Tailwind CSS', 'HTML5', 'WebP media', 'Cloudflare'],
    websiteMetrics: [
      { id: 's1', label: 'Mobile load', value: '1.1s', note: '' },
      { id: 's2', label: 'Enquiries', value: '+46%', note: '' },
    ],
    outcome:
      'Cut mobile page load time from 8.2s to 1.1s and increased direct room enquiries by 46% over peak weekend traffic.',
  },
}

const supplierSeo = {
  type: 'freelance',
  kind: 'seo',
  title: 'Local SEO & Small Client Projects',
  company: 'Vapi Industrial Suppliers (4 Firms)',
  link: 'https://vapisuppliers.example',
  location: 'Vapi',
  start: '2024-10-14',
  end: '2025-01-06',
  description:
    'Technical SEO and single-page spec sites for four Vapi GIDC suppliers, so factories searching for their products could find and call them.',
  about:
    'Small manufacturing suppliers rarely need complex web applications. They need accurate spec sheets, fast-loading pages and clean local search signals so procurement managers can find their phone number in seconds.\n\nBundling technical SEO fixes with focused single-page micro-sites gave all four clients measurable organic lead flow within 90 days without recurring ad budgets.',
  freelance: {
    serviceType: { seo: 'SEO and micro-sites' },
    revisions: '1 round',
    brief:
      'Four small packaging and hardware suppliers in Vapi GIDC needed to show up when regional factories search for corrugated boxes, valves and industrial tapes, without spending on paid search ads.',
    seoMetrics: [
      {
        id: 's1',
        label: 'Top-3 local rankings',
        value: '14',
        note: 'Industrial product keywords ranking in the map pack and organic top 3.',
      },
      {
        id: 's2',
        label: 'Organic B2B calls',
        value: '31/mo',
        note: 'Qualified regional factory enquiries per month with no paid ad spend.',
      },
      {
        id: 's3',
        label: 'Client micro-sites',
        value: '04',
        note: 'Fast single-page supplier spec sites shipped for Vapi GIDC firms.',
      },
    ],
    clients: [
      {
        id: 's1',
        name: 'Surat Packaging Co.',
        description: 'Corrugated box spec page and local schema',
        result: 'Rank #2',
      },
      {
        id: 's2',
        name: 'Vapi Valve Works',
        description: 'Brass valve catalogue and business listing citations',
        result: 'Rank #1',
      },
      {
        id: 's3',
        name: 'GIDC Drum Depot',
        description: 'Chemical drum micro-site and crawl cleanup',
        result: 'Rank #3',
      },
      {
        id: 's4',
        name: 'Daman Tape Traders',
        description: 'Packaging tape enquiry page and search indexing',
        result: 'Rank #2',
      },
    ],
    seoDeliverables: [
      { id: 's1', text: 'Technical crawl audit, canonicals and XML sitemaps' },
      { id: 's2', text: '4 fast single-page supplier spec micro-sites' },
      { id: 's3', text: 'LocalBusiness and Product JSON-LD schema markup' },
      { id: 's4', text: 'Business profile details and search console reports' },
    ],
    seoTags: ['Technical SEO', 'JSON-LD schema', 'Micro-sites', 'Search Console'],
    outcome:
      'Ranked 14 industrial product keywords in the top 3 local results across Vapi and Silvassa, driving 31 qualified B2B calls per month.',
  },
}

const slugify = (title) =>
  title
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '')

/** Newest start date first. The slug is the name used in the entry's address. */
export const experienceSamples = [
  ledgerJob,
  designInternship,
  directoryProject,
  guildIdentity,
  resortWebsite,
  supplierSeo,
]
  .map((entry) => ({ ...entry, slug: slugify(entry.title) }))
  .sort((a, b) => b.start.localeCompare(a.start))
