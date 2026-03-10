import { createRouter, createWebHistory } from 'vue-router'
import Login from '../components/Auth/Login.vue'
import Register from '../components/Auth/Register.vue'
import Dashboard from '../components/Dashboard/Dashboard.vue'
import UserList from '../components/User/UserList.vue'
import UserForm from '../components/User/UserForm.vue'
import UserProfile from '../components/User/UserProfile.vue'
import ProductList from '../components/Product/ProductList.vue'
import ProductForm from '../components/Product/ProductForm.vue'
import Home from '../components/Home.vue'
import NotFound from '../components/NotFound.vue'
import { useAuthStore } from '../stores/auth'
import SmartCounter from '../components/Examples/SmartCounter.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Home',
      component: Home
    },
    {
      path: '/login',
      name: 'Login',
      component: Login,
      meta: { requiresGuest: true }
    },
    {
      path: '/register',
      name: 'Register',
      component: Register,
      meta: { requiresGuest: true }
    },
    {
      path: '/dashboard',
      name: 'Dashboard',
      component: Dashboard,
      meta: { requiresAuth: true }
    },
    {
      path: '/users',
      name: 'UserList',
      component: UserList,
      meta: { requiresAuth: true }
    },
    {
      path: '/users/create',
      name: 'UserCreate',
      component: UserForm,
      meta: { requiresAuth: true }
    },
    {
      path: '/users/:id/edit',
      name: 'UserEdit',
      component: UserForm,
      meta: { requiresAuth: true }
    },
    {
      path: '/products',
      name: 'ProductList',
      component: ProductList,
      meta: { requiresAuth: true }
    },
    {
      path: '/products/create',
      name: 'ProductCreate',
      component: ProductForm,
      meta: { requiresAuth: true }
    },
    {
      path: '/products/:id/edit',
      name: 'ProductEdit',
      component: ProductForm,
      meta: { requiresAuth: true }
    },
    {
      path: '/users/:id',
      name: 'UserProfile',
      component: UserProfile,
      props: true,
    },
    {
      path: '/examples',
      name: 'ExampleComponent',
      component: () => import('@/components/Examples/ExamplePage.vue')
    }, {
      path: '/smart-counter',
      name: 'SmartCounter',
      component: SmartCounter
    }, {
      path: '/setup-ref-example',
      name: 'SetupRefExample',
      component: () => import('@/components/Examples/SetupRefExample.vue')
    }, {
      path: '/custom-directives',
      name: 'CustomDirectives',
      component: () => import('@/components/Examples/CustomDirectives.vue')
    }, {
      path: '/event-emit',
      name: 'EventEmit',
      component: () => import('@/components/Examples/EventEmit/EventEmit.vue')
    }, {
      path: '/provide-inject',
      name: 'ProvideInject',
      component: () => import('@/components/Examples/ProvideInject/ProvideInject.vue')
    }, {
      path: '/state-management',
      name: 'StateManagement',
      component: () => import('@/components/Examples/StateManagement/StateManagement.vue')
    }, {
      path: '/api-get-data',
      name: 'ApiGetData',
      component: () => import('@/components/Examples/ApiGetData.vue')
    },
    // Fallback route for 404 - must be at the end
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: NotFound,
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