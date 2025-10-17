// main.ts

// Global styles
import './assets/main.css'
import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'
import 'jsvectormap/dist/jsvectormap.css'
import 'flatpickr/dist/flatpickr.css'

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { createPinia } from 'pinia'
import VueApexCharts from 'vue3-apexcharts'

// Layouts


const app = createApp(App)

// Register global components


// Plugins
app.use(router)
app.use(createPinia())
app.use(VueApexCharts)

app.mount('#app')
