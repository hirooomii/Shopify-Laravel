import { createRouter, createWebHistory } from 'vue-router'
import AuthPage from './pages/AuthPage.vue'
import Dashboard from './pages/Dashboard.vue'

const routes = [
    { path: '/',          component: AuthPage },
    { path: '/dashboard', component: Dashboard },
]

export default createRouter({
    history: createWebHistory(),
    routes,
})