// Only built pages have a `to`. Add it here when a page is built.
export const NAV_ITEMS = [
  { id: 'home', label: 'Home', icon: 'home', to: { name: 'home' } },
  { id: 'leads', label: 'Clients', icon: 'folder_shared', to: { name: 'leads' } },
  { id: 'services', label: 'Services', icon: 'storefront', to: { name: 'services' } },
  { id: 'experience', label: 'Experience', icon: 'history_edu', to: { name: 'experience' } },
  { id: 'projects', label: 'Projects', icon: 'work', to: { name: 'projects' } },
  { id: 'library', label: 'Library', icon: 'menu_book', to: { name: 'library' } },
  { id: 'blog', label: 'Blog', icon: 'article', to: { name: 'blog' } },
]

export const ACCOUNT_ITEMS = [
  { label: 'Profile', icon: 'account_box', to: { name: 'profile' } },
  { label: 'Browse', icon: 'travel_explore', to: { name: 'browse' } },
  { label: 'Saved', icon: 'bookmark_added' },
  { label: 'Settings', icon: 'tune' },
]
