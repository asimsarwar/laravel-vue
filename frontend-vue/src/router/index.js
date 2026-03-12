import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import SmartCounter from '../components/Examples/SmartCounter.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Home',
      component: () => import('../components/Home.vue')
    },
    {
      path: '/login',
      name: 'Login',
      component: () => import('../components/Auth/Login.vue'),
      meta: { requiresGuest: true }
    },
    {
      path: '/register',
      name: 'Register',
      component: () => import('../components/Auth/Register.vue'),
      meta: { requiresGuest: true }
    },
    {
      path: '/dashboard',
      name: 'Dashboard',
      component: () => import('../components/Dashboard/Dashboard.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/users',
      name: 'UserList',
      component: () => import('../components/User/UserList.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/users/create',
      name: 'UserCreate',
      component: () => import('../components/User/UserForm.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/users/:id/edit',
      name: 'UserEdit',
      component: () => import('../components/User/UserForm.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/products',
      name: 'ProductList',
      component: () => import('../components/Product/ProductList.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/products/create',
      name: 'ProductCreate',
      component: () => import('../components/Product/ProductForm.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/products/:id/edit',
      name: 'ProductEdit',
      component: () => import('../components/Product/ProductForm.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/users/:id',
      name: 'UserProfile',
      component: () => import('../components/User/UserProfile.vue'),
      props: true,
    },
    {
      path: '/examples',
      name: 'ExampleComponent',
      component: () => import('@/components/Examples/ExamplePage.vue')
    },
    {
      path: '/smart-counter',
      name: 'SmartCounter',
      component: SmartCounter
    },
    {
      path: '/setup-ref-example',
      name: 'SetupRefExample',
      component: () => import('@/components/Examples/SetupRefExample.vue')
    },
    {
      path: '/custom-directives',
      name: 'CustomDirectives',
      component: () => import('@/components/Examples/CustomDirectives.vue')
    },
    {
      path: '/event-emit',
      name: 'EventEmit',
      component: () => import('@/components/Examples/EventEmit/EventEmit.vue')
    },
    {
      path: '/provide-inject',
      name: 'ProvideInject',
      component: () => import('@/components/Examples/ProvideInject/ProvideInject.vue')
    },
    {
      path: '/state-management',
      name: 'StateManagement',
      component: () => import('@/components/Examples/StateManagement/StateManagement.vue')
    },
    {
      path: '/api-get-data',
      name: 'ApiGetData',
      component: () => import('@/components/Examples/ApiGetData.vue')
    },
    {
      path: '/plus-minus-multi-divide',
      name: 'ApiPostData',
      component: () => import('@/components/Examples/PlusMinusMultiDivide.vue')
    },
    // Fallback route for 404 - must be at the end
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('../components/NotFound.vue'),
    },
  ]
})

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router