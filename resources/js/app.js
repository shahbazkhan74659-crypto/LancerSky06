import { createPinia } from 'pinia'
import { createApp } from 'vue'

import App from '@/App.vue'
import { createAppRouter } from '@/router'
import { useAuthStore } from '@/stores/auth'

const pinia = createPinia()
const app = createApp(App).use(pinia)
const auth = useAuthStore(pinia)

// Ask the server who is signed in BEFORE showing anything, so a signed-in
// visitor never sees the sign-in screen flash by.
await auth.checkSession()

app.use(createAppRouter()).mount('#app')

// The session may end while the page is open (expired, or signed out in another
// tab): check when the visitor comes back to the tab.
document.addEventListener('visibilitychange', () => {
  if (document.visibilityState === 'visible' && auth.isSignedIn) auth.checkSession()
})
