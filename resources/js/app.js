import { createApp, h } from 'vue'
import { createInertiaApp, Link, router } from '@inertiajs/vue3'
import { InertiaProgress } from '@inertiajs/progress'
import { api, setToken } from './modules/api'
import '@vueform/multiselect/themes/default.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '../css/app.css'
import '../css/light.css'
import './bootstrap'
InertiaProgress.init({ showSpinner: false })

createInertiaApp({
  progress: { color: '#2563eb' },
  resolve: async name => {
  const pages = import.meta.glob('./Pages/**/*.vue')
  return await pages[`./Pages/${name}.vue`]()
},
  setup ({ el, App, props, plugin }) {
    const vueApp = createApp({ render: () => h(App, props) })
    vueApp.use(plugin)
    vueApp.component('Link', Link)
    vueApp.config.globalProperties.$api = api
    vueApp.config.globalProperties.$setToken = setToken
    vueApp.mount(el)
  },
})

// When page loads, restore token from localStorage
const token = localStorage.getItem('auth_token')
if (token) setToken(token)