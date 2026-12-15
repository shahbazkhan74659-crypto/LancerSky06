// Two addresses: /login (every sign-in screen) and / (Home). Laravel locks every
// page except /login; this guard keeps the Vue app in step with it.
import { createRouter, createWebHistory } from 'vue-router'

import { setScreen } from '@/composables/useAuthScreen'
import { forgetOtherLists, listRedirect, listScroll, rememberList } from '@/router/listMemory'
import AppLayout from '@/layouts/AppLayout.vue'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { LIMITS } from '@/data/constants'
import { useAuthStore } from '@/stores/auth'
import { useExperiencesStore } from '@/stores/experiences'
import { useLeadsStore } from '@/stores/leads'
import { useLibraryStore } from '@/stores/library'
import { usePostsStore } from '@/stores/posts'
import { useProjectsStore } from '@/stores/projects'
import { useServicesStore } from '@/stores/services'
import BlogView from '@/views/BlogView.vue'
import BrowseView from '@/views/BrowseView.vue'
import ExperienceDetailView from '@/views/ExperienceDetailView.vue'
import ExperienceFormView from '@/views/ExperienceFormView.vue'
import ExperienceView from '@/views/ExperienceView.vue'
import { experienceId } from '@/utils/experienceAddress'
import HomeView from '@/views/HomeView.vue'
import LeadDetailView from '@/views/LeadDetailView.vue'
import LeadFormView from '@/views/LeadFormView.vue'
import LeadsView from '@/views/LeadsView.vue'
import LibraryView from '@/views/LibraryView.vue'
import PostFormView from '@/views/PostFormView.vue'
import PostView from '@/views/PostView.vue'
import ProjectFormView from '@/views/ProjectFormView.vue'
import ProjectsView from '@/views/ProjectsView.vue'
import ProjectView from '@/views/ProjectView.vue'
import ProfileEditView from '@/views/ProfileEditView.vue'
import ProfileView from '@/views/ProfileView.vue'
import ServiceDetailView from '@/views/ServiceDetailView.vue'
import ServiceFormView from '@/views/ServiceFormView.vue'
import ServicesView from '@/views/ServicesView.vue'
import WorkFormView from '@/views/WorkFormView.vue'
import WorkView from '@/views/WorkView.vue'

// An address without a known id goes back to the list. When the list cannot be loaded the page
// itself says so.
async function knownExperience(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const id = experienceId(to.params.slug)
  if (id === null) return { name: 'experience' }
  const store = useExperiencesStore()
  await store.load()
  return store.status === 'error' || store.find(id) ? true : { name: 'experience' }
}

// At the limit there is nothing to add: the list explains why. When the list cannot be loaded
// the page opens, and the server still refuses an eleventh entry on Save.
async function roomForAnother() {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = useExperiencesStore()
  await store.load()
  return store.status === 'error' || store.items.length < LIMITS.experiencesMax
    ? true
    : { name: 'experience' }
}

// A service address with an unknown id goes back to the list, and so does one opened while the
// services cannot be loaded (the list then says so and offers to try again; an edit form that
// could not find its service would otherwise save a new one).
async function knownService(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = useServicesStore()
  await store.load()
  return store.status === 'ready' && store.byId(to.params.id) ? true : { name: 'services' }
}

// A lead address with an unknown id goes back to the register, and so does one opened while the
// leads cannot be loaded (the register then says so and offers to try again).
async function knownLead(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = useLeadsStore()
  await store.load()
  return store.status === 'ready' && store.byId(to.params.id) ? true : { name: 'leads' }
}

// A post address with an unknown id goes back to the list, and so does one opened while the
// posts cannot be loaded (the list then says so and offers to try again).
async function knownPost(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = usePostsStore()
  await store.load()
  return store.status === 'ready' && store.byId(to.params.id) ? true : { name: 'blog' }
}

// A work address with an unknown id goes back to the Library, and so does one opened while the
// works cannot be loaded (the Library then says so and offers to try again).
async function knownWork(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = useLibraryStore()
  await store.load()
  return store.status === 'ready' && store.byId(to.params.id) ? true : { name: 'library' }
}

// A project address with an unknown id goes back to the list, and so does one opened while the
// projects cannot be loaded (the list then says so and offers to try again).
async function knownProject(to) {
  if (!useAuthStore().isSignedIn) return true // the lock below handles it
  const store = useProjectsStore()
  await store.load()
  return store.status === 'ready' && store.byId(to.params.id) ? true : { name: 'projects' }
}

export const routes = [
  { path: '/login', name: 'login', component: AuthLayout },
  {
    // Signed-in pages are children of the shell. meta.nav is the nav item to highlight.
    path: '/',
    component: AppLayout,
    children: [
      { path: '', name: 'home', component: HomeView, meta: { nav: 'home', label: 'Home' } },
      { path: 'browse', name: 'browse', component: BrowseView, meta: { nav: 'browse', label: 'Browse' } },
      { path: 'projects', name: 'projects', component: ProjectsView, meta: { nav: 'projects', label: 'Projects' } },
      { path: 'projects/new', name: 'project-new', component: ProjectFormView, meta: { nav: 'projects', label: 'New project' } },
      {
        path: 'projects/:id/edit',
        name: 'project-edit',
        component: ProjectFormView,
        props: true,
        beforeEnter: knownProject,
        meta: { nav: 'projects', label: 'Edit project' },
      },
      {
        path: 'projects/:id',
        name: 'project',
        component: ProjectView,
        props: true,
        beforeEnter: knownProject,
        meta: { nav: 'projects', label: 'Project' },
      },
      { path: 'library', name: 'library', component: LibraryView, meta: { nav: 'library', label: 'Library' } },
      { path: 'library/new', name: 'work-new', component: WorkFormView, meta: { nav: 'library', label: 'New work' } },
      {
        path: 'library/:id',
        name: 'work',
        component: WorkView,
        props: true,
        beforeEnter: knownWork,
        meta: { nav: 'library', label: 'Work' },
      },
      {
        path: 'library/:id/edit',
        name: 'work-edit',
        component: WorkFormView,
        props: true,
        beforeEnter: knownWork,
        meta: { nav: 'library', label: 'Edit work' },
      },
      { path: 'blog', name: 'blog', component: BlogView, meta: { nav: 'blog', label: 'Blog' } },
      { path: 'blog/new', name: 'post-new', component: PostFormView, meta: { nav: 'blog', label: 'New post' } },
      {
        path: 'blog/:id',
        name: 'post',
        component: PostView,
        props: true,
        beforeEnter: knownPost,
        meta: { nav: 'blog', label: 'Post' },
      },
      {
        path: 'blog/:id/edit',
        name: 'post-edit',
        component: PostFormView,
        props: true,
        beforeEnter: knownPost,
        meta: { nav: 'blog', label: 'Edit post' },
      },
      { path: 'leads', name: 'leads', component: LeadsView, meta: { nav: 'leads', label: 'Clients' } },
      { path: 'leads/new', name: 'lead-new', component: LeadFormView, meta: { nav: 'leads', label: 'New lead' } },
      {
        path: 'leads/:id',
        name: 'lead',
        component: LeadDetailView,
        props: true,
        beforeEnter: knownLead,
        meta: { nav: 'leads', label: 'Case file' },
      },
      {
        path: 'leads/:id/edit',
        name: 'lead-edit',
        component: LeadFormView,
        props: true,
        beforeEnter: knownLead,
        meta: { nav: 'leads', label: 'Edit lead' },
      },
      { path: 'services', name: 'services', component: ServicesView, meta: { nav: 'services', label: 'Services' } },
      { path: 'services/new', name: 'service-new', component: ServiceFormView, meta: { nav: 'services', label: 'New service' } },
      {
        // An unknown id goes back to the list.
        path: 'services/:id',
        name: 'service-detail',
        component: ServiceDetailView,
        props: true,
        beforeEnter: knownService,
        meta: { nav: 'services', label: 'Service' },
      },
      {
        path: 'services/:id/edit',
        name: 'service-edit',
        component: ServiceFormView,
        props: true,
        beforeEnter: knownService,
        meta: { nav: 'services', label: 'Edit service' },
      },
      // Profile is in the account menu, not the navigation, so no nav item is highlighted.
      { path: 'profile', name: 'profile', component: ProfileView, meta: { nav: 'profile', label: 'Profile' } },
      {
        path: 'profile/edit',
        name: 'profile-edit',
        component: ProfileEditView,
        meta: { nav: 'profile', label: 'Edit profile' },
      },
      { path: 'experience', name: 'experience', component: ExperienceView, meta: { nav: 'experience', label: 'Experience' } },
      {
        path: 'experience/new',
        name: 'experience-new',
        component: ExperienceFormView,
        beforeEnter: roomForAnother,
        meta: { nav: 'experience', label: 'New entry' },
      },
      {
        // :slug is the id and the title, e.g. 12-billing-console.
        path: 'experience/:slug',
        name: 'experience-detail',
        component: ExperienceDetailView,
        props: true,
        beforeEnter: knownExperience,
        meta: { nav: 'experience', label: 'Entry' },
      },
      {
        path: 'experience/:slug/edit',
        name: 'experience-edit',
        component: ExperienceFormView,
        props: true,
        beforeEnter: knownExperience,
        meta: { nav: 'experience', label: 'Edit entry' },
      },
    ],
  },
  { path: '/:pathMatch(.*)*', redirect: { name: 'home' } },
]

export function createAppRouter(history = createWebHistory()) {
  const router = createRouter({
    history,
    routes,
    // A new page opens at the top; going back (the browser button, or Cancel and Save on
    // Edit profile) returns a page to where it was left.
    scrollBehavior(to, from, savedPosition) {
      if (savedPosition) return savedPosition
      // Back to a list from one of its own pages (also after a Save): where it was left.
      const listAt = listScroll(to, from)
      if (listAt !== null) return { top: listAt, left: 0 }
      if (to.hash) return false // the page scrolls to its own anchor
      if (to.name === 'leads' && from.name === 'leads') return false // a filter changed
      return { top: 0, left: 0 }
    },
  })

  // Locked by default: every route except 'login' needs a signed-in user.
  router.beforeEach((to, from) => {
    rememberList(from, to)
    const auth = useAuthStore()
    if (to.name !== 'login' && !auth.isSignedIn) return { name: 'login' }
    if (to.name === 'login' && auth.isSignedIn) return { name: 'home' }
    // A bare address for a list (a Save replaces the page with it) gets the filters it had.
    return listRedirect(to, from) ?? true
  })

  router.afterEach((to) => {
    forgetOtherLists(to)
    if (to.name === 'home') {
      setScreen('sign-in') // the next visit to /login starts at the beginning
      document.title = 'Home · LancerSky'
    }
    if (to.name === 'browse') document.title = 'Browse · LancerSky'
    if (to.name === 'projects') document.title = 'Projects · LancerSky'
    if (to.name === 'project') document.title = 'Project · LancerSky'
    if (to.name === 'project-new') document.title = 'Add project · LancerSky'
    if (to.name === 'project-edit') document.title = 'Edit project · LancerSky'
    if (to.name === 'blog') document.title = 'Blog · LancerSky'
    if (to.name === 'library') document.title = 'Library · LancerSky'
    if (to.name === 'work') document.title = 'Work · LancerSky'
    if (to.name === 'work-new') document.title = 'Add work · LancerSky'
    if (to.name === 'work-edit') document.title = 'Edit work · LancerSky'
    if (to.name === 'post') document.title = 'Post · LancerSky'
    if (to.name === 'post-new') document.title = 'Write post · LancerSky'
    if (to.name === 'post-edit') document.title = 'Edit post · LancerSky'
    if (to.name === 'leads') document.title = 'Clients · LancerSky'
    if (to.name === 'lead-new') document.title = 'Add lead · LancerSky'
    if (to.name === 'lead') document.title = 'Case file · LancerSky'
    if (to.name === 'lead-edit') document.title = 'Edit lead · LancerSky'
    if (to.name === 'services') document.title = 'Services · LancerSky'
    if (to.name === 'service-detail') document.title = 'Service detail · LancerSky'
    if (to.name === 'service-new') document.title = 'Add service · LancerSky'
    if (to.name === 'service-edit') document.title = 'Edit service · LancerSky'
    if (to.name === 'profile') document.title = 'Profile · LancerSky'
    if (to.name === 'profile-edit') document.title = 'Edit profile · LancerSky'
    if (to.name === 'experience') document.title = 'Experience · LancerSky'
    if (to.name === 'experience-new') document.title = 'Add experience · LancerSky'
    if (to.name === 'experience-edit') document.title = 'Edit experience · LancerSky'
    if (to.name === 'experience-detail') document.title = 'Experience detail · LancerSky'
  })

  return router
}
