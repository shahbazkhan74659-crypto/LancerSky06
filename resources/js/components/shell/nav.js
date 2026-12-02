// Only built pages have a `to`. Add it here when a page is built.
export const NAV_ITEMS = [
  { id: 'home', label: 'Home', icon: 'home', to: { name: 'home' } },
  { id: 'browse', label: 'Browse', icon: 'travel_explore', to: { name: 'browse' } },
  { id: 'projects', label: 'Projects', icon: 'folder_open' },
  { id: 'services', label: 'Services', icon: 'storefront' },
  { id: 'leads', label: 'Clients', icon: 'folder_shared' },
  { id: 'blog', label: 'Blog', icon: 'article' },
  { id: 'planner', label: 'Planner', icon: 'calendar_month' },
]

export const ACCOUNT_ITEMS = [
  { label: 'Profile', icon: 'account_box', to: { name: 'profile' } },
  { label: 'Experience', icon: 'history_edu' },
  { label: 'My leads', icon: 'folder_shared' },
  { label: 'Settings', icon: 'tune' },
]
