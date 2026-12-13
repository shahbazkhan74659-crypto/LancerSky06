// Only built pages have a `to`. Add it here when a page is built.
export const NAV_ITEMS = [
  { id: 'home', label: 'Home', icon: 'home', to: { name: 'home' } },
  { id: 'browse', label: 'Browse', icon: 'travel_explore', to: { name: 'browse' } },
  { id: 'services', label: 'Services', icon: 'storefront', to: { name: 'services' } },
  { id: 'leads', label: 'Clients', icon: 'folder_shared', to: { name: 'leads' } },
  { id: 'blog', label: 'Blog', icon: 'article', to: { name: 'blog' } },
  { id: 'library', label: 'Library', icon: 'menu_book', to: { name: 'library' } },
]

export const ACCOUNT_ITEMS = [
  { label: 'Profile', icon: 'account_box', to: { name: 'profile' } },
  { label: 'Experience', icon: 'history_edu', to: { name: 'experience' } },
  { label: 'Settings', icon: 'tune' },
]
