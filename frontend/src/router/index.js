import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    name: 'landing',
    component: () => import('../pages/LandingPage.vue'),
    meta: { public: true },
  },
  {
    path: '/exercises',
    name: 'exercises',
    component: () => import('../pages/ExercisesPage.vue'),
    meta: { requiresAuth: true, appShell: true },
  },
  {
    path: '/exercises/new',
    name: 'exercise-create',
    component: () => import('../pages/CreateExercisePage.vue'),
    meta: { requiresAuth: true, appShell: true },
  },
  {
    path: '/exercises/:id',
    name: 'exercise',
    component: () => import('../pages/ExercisePage.vue'),
    meta: { requiresAuth: true, appShell: true },
  },
  {
    path: '/profile',
    name: 'profile',
    component: () => import('../pages/ProfilePage.vue'),
    meta: { requiresAuth: true, appShell: true },
  },
  {
    path: '/settings',
    name: 'settings',
    component: () => import('../pages/SettingsPage.vue'),
    meta: { requiresAuth: true, appShell: true },
  },
  { path: '/login', name: 'login', component: () => import('../pages/LoginPage.vue'), meta: { public: true } },
  { path: '/register', name: 'register', component: () => import('../pages/RegisterPage.vue'), meta: { public: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const token = localStorage.getItem('token')

  if (to.meta.requiresAuth && !token) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if ((to.name === 'login' || to.name === 'register') && token) {
    return { name: 'exercises' }
  }
})

export default router
