// The fixed choices of the experience feature, shared by the form, the list and the detail page.

export const TYPES = [
  { value: 'job', label: 'Job', icon: 'work' },
  { value: 'freelance', label: 'Freelance', icon: 'handshake' },
  { value: 'internship', label: 'Internship', icon: 'school' },
  { value: 'projects', label: 'Projects', icon: 'terminal' },
]

/** The three Freelance layouts. */
export const KINDS = [
  { value: 'logo', label: 'Logo, Thumbnail & Video' },
  { value: 'website', label: 'Frontend & Website' },
  { value: 'seo', label: 'Client Projects & SEO' },
]

/** The Service type choices of each Freelance layout. */
export const FREELANCE_SERVICES = {
  logo: [
    'Logo design',
    'Thumbnail design',
    'Video editing',
    'Logo and thumbnail design',
    'Logo design and video editing',
    'Thumbnail design and video editing',
    'Logo, thumbnail and video editing (all)',
    'Other',
  ],
  website: [
    'Frontend design',
    'Full website creation',
    'Frontend design and full website creation (all)',
    'Other',
  ],
  seo: [
    'SEO',
    "Client's small project",
    'Micro-sites',
    "SEO and client's small project",
    'SEO and micro-sites',
    "Client's small project and micro-sites",
    "SEO, client's small project and micro-sites (all)",
    'Other',
  ],
}

export const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Contract']
export const MODES = ['On-site', 'Remote', 'Hybrid']
export const PROJECT_STATUSES = ['In progress', 'Live / Shipped', 'Archived']
