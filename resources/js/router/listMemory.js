// How a list page was left, so it can be shown the same way when the owner comes back to it by
// Cancel, Save or a backlink. The page itself is kept alive by AppLayout while the owner is
// anywhere in its section (see KEPT_LISTS); this remembers what the router has to put back: the
// address (a Clients list keeps its filters and view in it) and how far the page was scrolled.

/** The list of each section, by the section's name (`meta.nav`), and the component that shows it. */
export const KEPT_LISTS = {
  leads: 'LeadsView',
  services: 'ServicesView',
  experience: 'ExperienceView',
  library: 'LibraryView',
  blog: 'BlogView',
  projects: 'ProjectsView',
}

// A list's route is named like its section: 'leads', 'services', and so on.
const isList = (name) => typeof name === 'string' && name in KEPT_LISTS

const left = {} // { leads: { fullPath, scrollY } }

/** Called before every move: note how a list was left when going to another page. */
export function rememberList(from, to) {
  if (isList(from.name) && to.name !== from.name) {
    left[from.name] = { fullPath: from.fullPath, scrollY: window.scrollY }
  }
}

/**
 * Where to go instead when coming back to a list from a page of its own section with a bare
 * address (a Save replaces the page with `/leads`): the address the list was left at. Otherwise
 * none.
 */
export function listRedirect(to, from) {
  const memory = left[to.name]
  const coming = isList(to.name) && from.meta?.nav === to.name && from.name !== to.name
  if (!coming || !memory || Object.keys(to.query).length) return null
  return memory.fullPath === to.fullPath ? null : memory.fullPath
}

/** The scroll position to restore on returning to a list from a page of its own section. */
export function listScroll(to, from) {
  const coming = isList(to.name) && from.meta?.nav === to.name && from.name !== to.name
  return coming ? (left[to.name]?.scrollY ?? null) : null
}

/** Leaving a section forgets its list: opening it again later starts fresh. */
export function forgetOtherLists(to) {
  for (const name of Object.keys(left)) {
    if (to.meta?.nav !== name) delete left[name]
  }
}
