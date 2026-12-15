export const LIMITS = {
  passwordMin: 10,
  passwordMax: 72,
  otpLength: 6,
  otpMinutes: 10,
  resendSeconds: 60,
  skillsMax: 15,
  primarySkills: 3,
  experiencesMax: 15,
  experiencesOnProfile: 3,
  bio: 100000,
  description: 1000,
  fileBytes: 2 * 1024 * 1024,
  experienceTitle: 100,
  // The short text on an experience list card.
  experienceSummary: 200,
  experienceAbout: 2000,
  serviceTitle: 80,
  serviceSummary: 140,
  serviceTags: 8,
  pitch: 1000,
  projectBody: 2400,
  excerpt: 160,
}

/** The seven lead stages, in pipeline order. `tone` maps to a BaseChip tone. */
export const LEAD_STAGES = [
  { id: 'new', label: 'New', tone: 'primary', hint: 'Untouched' },
  { id: 'contacted', label: 'Contacted', tone: 'violet', hint: 'Outreach sent' },
  { id: 'replied', label: 'Replied', tone: 'teal', hint: 'Interest confirmed' },
  { id: 'talks', label: 'In Talks', tone: 'accent', hint: 'Negotiation' },
  { id: 'won', label: 'Won', tone: 'success', hint: 'Client' },
  { id: 'lost', label: 'Lost', tone: 'danger', hint: 'Archived' },
  { id: 'not-interested', label: 'Not Interested', tone: 'neutral', hint: 'Closed' },
]
export const CLOSED_STAGES = ['lost', 'not-interested']
export const stageById = (id) => LEAD_STAGES.find((stage) => stage.id === id) ?? LEAD_STAGES[0]

export const TERRITORY = 'Dadra and Nagar Haveli'

/** The categories of a blog post. */
export const POST_SECTIONS = { case: 'Case Study', tech: 'Technical', ops: 'Freelance Operations' }

/** Filters on the Browse page. */
export const CATEGORIES = [
  'Food & Hospitality',
  'Manufacturing',
  'Logistics',
  'Textiles',
  'Tourism',
  'Retail',
  'Local Services',
]

export const CITIES = [
  'Silvassa',
  'Naroli',
  'Khanvel',
  'Dadra',
  'Bhilad',
  'Masat',
  'Rakholi',
  'Dudhni',
]

export const NEEDS = [
  'No website',
  'Needs a logo',
  'Needs SEO',
  'Social media',
  'E-commerce / billing',
  'Maps listing',
]

/** What a freelancer can say about their availability; `tone` maps to a BaseChip tone. */
export const AVAILABILITY = [
  {
    id: 'available',
    label: 'Available',
    note: 'Accepting new projects.',
    tone: 'success',
    badge: 'Available for new projects',
  },
  {
    id: 'busy',
    label: 'Busy',
    note: 'Taking selected work only.',
    tone: 'accent',
    badge: 'Busy: limited capacity',
  },
  {
    id: 'unavailable',
    label: 'Not available',
    note: 'Committed to current work.',
    tone: 'danger',
    badge: 'Not available',
  },
]

/** Badge colour for each status a running project can have. */
export const PROJECT_STATUSES = {
  'In progress': 'primary',
  'In review': 'violet',
  'On hold': 'danger',
  Planning: 'neutral',
}

/** The kinds of work in the Library. */
/** The Projects page: what kind of coding or web work, and where it stands. */
export const WEB_PROJECT_TYPES = { website: 'Website', app: 'App', seo: 'SEO', design: 'Design' }
export const WEB_PROJECT_STATUSES = {
  progress: 'In progress',
  live: 'Live / Shipped',
  archived: 'Archived',
}

/** The chip colour and icon of each project status. */
export const STATUS_LOOK = {
  progress: { tone: 'accent', icon: 'autorenew' },
  live: { tone: 'success', icon: 'check_circle' },
  archived: { tone: 'neutral', icon: 'inventory_2' },
}

/** What a project on the Projects page may hold. */
export const PROJECT_PAGE_LIMITS = { title: 80, summary: 300, tags: 8, body: 20000 }

export const WORK_TYPES = {
  logo: 'Logo',
  thumbnail: 'Thumbnail',
  video: 'Video',
}
