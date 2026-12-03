// Two addresses: /login (every sign-in screen) and / (Home). Laravel locks every
// page except /login; this guard keeps the Vue app in step with it.
import { createRouter, createWebHistory } from 'vue-router'

import { setScreen } from '@/composables/useAuthScreen'
import { sampleEditSlug, sampleExperiences } from '@/data/sample'
import AppLayout from '@/layouts/AppLayout.vue'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { useAuthStore } from '@/stores/auth'
import BrowseView from '@/views/BrowseView.vue'
import ExperienceDetailView from '@/views/ExperienceDetailView.vue'
import ExperienceFormView from '@/views/ExperienceFormView.vue'
import ExperienceView from '@/views/ExperienceView.vue'
import HomeView from '@/views/HomeView.vue'
import ProfileEditView from '@/views/ProfileEditView.vue'
import ProfileView from '@/views/ProfileView.vue'

export const routes = [
  { path: '/login', name: 'login', component: AuthLayout },
  {
    // Signed-in pages are children of the shell. meta.nav is the nav item to highlight.
    path: '/',
    component: AppLayout,
    children: [
      { path: '', name: 'home', component: HomeView, meta: { nav: 'home' } },
      { path: 'browse', name: 'browse', component: BrowseView, meta: { nav: 'browse' } },
      // Profile is in the account menu, not the navigation, so no nav item is highlighted.
      { path: 'profile', name: 'profile', component: ProfileView, meta: { nav: 'profile' } },
      {
        path: 'profile/edit',
        name: 'profile-edit',
        component: ProfileEditView,
        meta: { nav: 'profile' },
      },
      { path: 'experience', name: 'experience', component: ExperienceView, meta: { nav: 'profile' } },
      {
        path: 'experience/new',
        name: 'experience-new',
        component: ExperienceFormView,
        meta: { nav: 'profile' },
      },
      {
        // One fixed sample address until experiences are stored.
        path: `experience/${sampleEditSlug}/edit`,
        name: 'experience-edit',
        component: ExperienceFormView,
        props: { id: 'exp-ledger' },
        meta: { nav: 'profile' },
      },
      {
        // One page per sample entry; an unknown name goes back to the list.
        path: 'experience/:slug',
        name: 'experience-detail',
        component: ExperienceDetailView,
        props: true,
        beforeEnter: (to) =>
          sampleExperiences.some((entry) => entry.slug === to.params.slug) || { name: 'experience' },
        meta: { nav: 'profile' },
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
      if (to.hash) return false // the page scrolls to its own anchor
      return { top: 0, left: 0 }
    },
  })

  // Locked by default: every route except 'login' needs a signed-in user.
  router.beforeEach((to) => {
    const auth = useAuthStore()
    if (to.name !== 'login' && !auth.isSignedIn) return { name: 'login' }
    if (to.name === 'login' && auth.isSignedIn) return { name: 'home' }
    return true
  })

  router.afterEach((to) => {
    if (to.name === 'home') {
      setScreen('sign-in') // the next visit to /login starts at the beginning
      document.title = 'Home · LancerSky'
    }
    if (to.name === 'browse') document.title = 'Browse · LancerSky'
    if (to.name === 'profile') document.title = 'Profile · LancerSky'
    if (to.name === 'profile-edit') document.title = 'Edit profile · LancerSky'
    if (to.name === 'experience') document.title = 'Experience · LancerSky'
    if (to.name === 'experience-new') document.title = 'Add experience · LancerSky'
    if (to.name === 'experience-edit') document.title = 'Edit experience · LancerSky'
    if (to.name === 'experience-detail') document.title = 'Experience detail · LancerSky'
  })

  return router
}
