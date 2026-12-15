// Two addresses: /login (every sign-in screen) and / (Home). Laravel locks every
// page except /login; this guard keeps the Vue app in step with it.
import { createRouter, createWebHistory } from 'vue-router'

import { setScreen } from '@/composables/useAuthScreen'
import { forgetOtherLists, listRedirect, listScroll, rememberList } from '@/router/listMemory'
import AppLayout from '@/layouts/AppLayout.vue'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { LIMITS } from '@/data/constants'
import { gated } from '@/router/recordGate'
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

// An experience address that has no id at all goes back to the list. Whether the id belongs to a
// real entry is checked once the page is open and the entries have loaded (see ./recordGate.js).
function validExperienceAddress(to) {
  return experienceId(to.params.slug) === null ? { name: 'experience' } : true
}

// Pages about one record open at once with a skeleton and check the record when it has loaded.
const byIdIn = (store) => (props, records) => !!records.byId(props.id)
const page = (View, store, fallback, skeleton, label, strip = false, thread = null) =>
  gated(View, { store, may: byIdIn(store), fallback, skeleton, label, strip, thread })

const ProjectPage = page(ProjectView, useProjectsStore, 'projects', 'detail', 'Loading your project…', false, (props) => `project-${props.id}`)
const ProjectEditPage = page(ProjectFormView, useProjectsStore, 'projects', 'form', 'Loading your project…')
const WorkPage = page(WorkView, useLibraryStore, 'library', 'detail', 'Loading your work…', true, (props) => `work-${props.id}`)
const WorkEditPage = page(WorkFormView, useLibraryStore, 'library', 'form', 'Loading your work…', true)
const PostPage = page(PostView, usePostsStore, 'blog', 'detail', 'Loading your post…', false, (props) => `post-${props.id}`)
const PostEditPage = page(PostFormView, usePostsStore, 'blog', 'form', 'Loading your post…')
const LeadPage = page(LeadDetailView, useLeadsStore, 'leads', 'detail', 'Loading your lead…', true)
const LeadEditPage = page(LeadFormView, useLeadsStore, 'leads', 'form', 'Loading your lead…', true)
const ServicePage = page(ServiceDetailView, useServicesStore, 'services', 'detail', 'Loading your service…', true)
const ServiceEditPage = page(ServiceFormView, useServicesStore, 'services', 'form', 'Loading your service…', true)

// Experiences open even when the list could not be loaded (the page then says so); at the limit
// there is nothing to add, so the new-entry page goes back to the list.
const knownEntry = (props, records) => !!records.find(experienceId(props.slug))
const ExperiencePage = gated(ExperienceDetailView, {
  store: useExperiencesStore, may: knownEntry, fallback: 'experience', skeleton: 'detail',
  label: 'Loading your entry…', strip: true, openOnError: true,
})
const ExperienceEditPage = gated(ExperienceFormView, {
  store: useExperiencesStore, may: knownEntry, fallback: 'experience', skeleton: 'form',
  label: 'Loading your entry…', strip: true, openOnError: true,
})
const ExperienceNewPage = gated(ExperienceFormView, {
  store: useExperiencesStore,
  may: (_, records) => records.items.length < LIMITS.experiencesMax,
  fallback: 'experience', skeleton: 'form', label: 'Loading…', strip: true, openOnError: true,
})

const routes = [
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
        component: ProjectEditPage,
        props: true,
        meta: { nav: 'projects', label: 'Edit project' },
      },
      {
        path: 'projects/:id',
        name: 'project',
        component: ProjectPage,
        props: true,
        meta: { nav: 'projects', label: 'Project' },
      },
      { path: 'library', name: 'library', component: LibraryView, meta: { nav: 'library', label: 'Library' } },
      { path: 'library/new', name: 'work-new', component: WorkFormView, meta: { nav: 'library', label: 'New work' } },
      {
        path: 'library/:id',
        name: 'work',
        component: WorkPage,
        props: true,
        meta: { nav: 'library', label: 'Work' },
      },
      {
        path: 'library/:id/edit',
        name: 'work-edit',
        component: WorkEditPage,
        props: true,
        meta: { nav: 'library', label: 'Edit work' },
      },
      { path: 'blog', name: 'blog', component: BlogView, meta: { nav: 'blog', label: 'Blog' } },
      { path: 'blog/new', name: 'post-new', component: PostFormView, meta: { nav: 'blog', label: 'New post' } },
      {
        path: 'blog/:id',
        name: 'post',
        component: PostPage,
        props: true,
        meta: { nav: 'blog', label: 'Post' },
      },
      {
        path: 'blog/:id/edit',
        name: 'post-edit',
        component: PostEditPage,
        props: true,
        meta: { nav: 'blog', label: 'Edit post' },
      },
      { path: 'leads', name: 'leads', component: LeadsView, meta: { nav: 'leads', label: 'Clients' } },
      { path: 'leads/new', name: 'lead-new', component: LeadFormView, meta: { nav: 'leads', label: 'New lead' } },
      {
        path: 'leads/:id',
        name: 'lead',
        component: LeadPage,
        props: true,
        meta: { nav: 'leads', label: 'Case file' },
      },
      {
        path: 'leads/:id/edit',
        name: 'lead-edit',
        component: LeadEditPage,
        props: true,
        meta: { nav: 'leads', label: 'Edit lead' },
      },
      { path: 'services', name: 'services', component: ServicesView, meta: { nav: 'services', label: 'Services' } },
      { path: 'services/new', name: 'service-new', component: ServiceFormView, meta: { nav: 'services', label: 'New service' } },
      {
        // An unknown id goes back to the list.
        path: 'services/:id',
        name: 'service-detail',
        component: ServicePage,
        props: true,
        meta: { nav: 'services', label: 'Service' },
      },
      {
        path: 'services/:id/edit',
        name: 'service-edit',
        component: ServiceEditPage,
        props: true,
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
        component: ExperienceNewPage,
        meta: { nav: 'experience', label: 'New entry' },
      },
      {
        // :slug is the id and the title, e.g. 12-billing-console.
        path: 'experience/:slug',
        name: 'experience-detail',
        component: ExperiencePage,
        props: true,
        beforeEnter: validExperienceAddress,
        meta: { nav: 'experience', label: 'Entry' },
      },
      {
        path: 'experience/:slug/edit',
        name: 'experience-edit',
        component: ExperienceEditPage,
        props: true,
        beforeEnter: validExperienceAddress,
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
