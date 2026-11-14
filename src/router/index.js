import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/about',
    name: 'about',
    component: () => import(/* webpackChunkName: "about" */ '../views/AboutView.vue')
  },
  {
    path: '/employee',
    name: 'employee',
    component: () => import(/* webpackChunkName: "about" */ '../views/Employee.vue')
  },
  {
    path: '/add_employee',
    name: 'add_employee',
    component: () => import(/* webpackChunkName: "about" */ '../views/Add_Employee.vue')
  },
  {
    path: '/contact',
    name: 'contact',
    component: () => import(/* webpackChunkName: "about" */ '../views/contact.vue')
  },
  {
    path: '/employee_crud',
    name: 'employee_crud',
    component: () => import(/* webpackChunkName: "about" */ '../views/Employee_crud.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/product',
    name: 'product',
    component: () => import(/* webpackChunkName: "about" */ '../views/Product.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/show_product',
    name: 'show_product',
    component: () => import(/* webpackChunkName: "about" */ '../views/Show_Product.vue')
  },
  {
    path: "/book_type",
    name: "book_type",
    component: () => import("../views/book_type.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: '/assets',
    name: 'assets',
    component: () => import(/* webpackChunkName: "about" */ '../views/Asset.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/login',
    name: 'login',
    component: () => import(/* webpackChunkName: "about" */ '../views/Login.vue')
  },
  {
    path: '/author',
    name: 'author',
    component: () => import(/* webpackChunkName: "about" */ '../views/Author.vue')
  }
  
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

// ตรวจสอบสิทธิ์ก่อนเปลี่ยนหน้า
router.beforeEach((to, from, next) => {

  // ตรวจสอบสถานะ Login จาก localStorage
  const isLoggedIn = localStorage.getItem('adminLogin') === 'true'

  // ถ้าหน้านั้นต้อง Login แต่ยังไม่ได้ Login
  if (to.meta.requiresAuth && !isLoggedIn) {
    next('/login')
  }

  // ถ้า Login แล้ว ไม่ต้องกลับไปหน้า Login
  else if (to.path === '/login' && isLoggedIn) {
    next('/')
  }

  // กรณีอื่น ๆ อนุญาตให้เข้าหน้าได้
  else {
    next()
  }
})

export default router
