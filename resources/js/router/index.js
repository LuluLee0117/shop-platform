import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

// 前台頁面組件
import Home from '@/views/Home.vue';
import Products from '@/views/Products.vue';
import ProductDetail from '@/views/ProductDetail.vue';
import Categories from '@/views/Categories.vue';
import CategoryProducts from '@/views/CategoryProducts.vue';
import Cart from '@/views/Cart.vue';
import Checkout from '@/views/Checkout.vue';
import Orders from '@/views/Orders.vue';
import OrderDetail from '@/views/OrderDetail.vue';
import Login from '@/views/Login.vue';
import Register from '@/views/Register.vue';

// 後台頁面組件
import AdminLayout from '@/views/admin/AdminLayout.vue';
import AdminLogin from '@/views/admin/AdminLogin.vue';
import AdminDashboard from '@/views/admin/Dashboard.vue';
import AdminProducts from '@/views/admin/Products.vue';
import AdminCategories from '@/views/admin/Categories.vue';
import AdminOrders from '@/views/admin/Orders.vue';
import AdminSlides from '@/views/admin/Slides.vue';
import AdminUsers from '@/views/admin/Users.vue';
import AdminSettings from '@/views/admin/Settings.vue';

const routes = [
  {
    path: '/',
    name: 'home',
    component: Home,
  },
  {
    path: '/products',
    name: 'products',
    component: Products,
  },
  {
    path: '/products/:slug',
    name: 'product-detail',
    component: ProductDetail,
  },
  {
    path: '/categories',
    name: 'categories',
    component: Categories,
  },
  {
    path: '/categories/:slug',
    name: 'category-products',
    component: CategoryProducts,
  },
  {
    path: '/cart',
    name: 'cart',
    component: Cart,
  },
  {
    path: '/checkout',
    name: 'checkout',
    component: Checkout,
    meta: { requiresAuth: true },
  },
  {
    path: '/orders',
    name: 'orders',
    component: Orders,
    meta: { requiresAuth: true },
  },
  {
    path: '/orders/:orderNumber',
    name: 'order-detail',
    component: OrderDetail,
    meta: { requiresAuth: true },
  },
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { guest: true },
  },
  {
    path: '/register',
    name: 'register',
    component: Register,
    meta: { guest: true },
  },
  // 後台登入頁面
  {
    path: '/admin/login',
    name: 'admin-login',
    component: AdminLogin,
    meta: { guest: true },
  },
  // 後台管理頁面
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAdmin: true },
    children: [
      {
        path: '',
        name: 'admin-dashboard',
        component: AdminDashboard,
      },
      {
        path: 'products',
        name: 'admin-products',
        component: AdminProducts,
      },
      {
        path: 'categories',
        name: 'admin-categories',
        component: AdminCategories,
      },
      {
        path: 'orders',
        name: 'admin-orders',
        component: AdminOrders,
      },
      {
        path: 'slides',
        name: 'admin-slides',
        component: AdminSlides,
      },
      {
        path: 'users',
        name: 'admin-users',
        component: AdminUsers,
      },
      {
        path: 'settings',
        name: 'admin-settings',
        component: AdminSettings,
      },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    } else {
      return { top: 0 };
    }
  },
});

// 導航守衛
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();

  // 需要管理員權限
  if (to.meta.requiresAdmin) {
    if (!authStore.isLoggedIn) {
      next({ name: 'admin-login' });
    } else if (authStore.user?.role !== 'admin' && authStore.user?.role !== 'manager') {
      next({ name: 'home' });
    } else {
      next();
    }
  }
  // 需要登入
  else if (to.meta.requiresAuth && !authStore.isLoggedIn) {
    next({ name: 'login', query: { redirect: to.fullPath } });
  } 
  // 訪客頁面（已登入則跳轉）
  else if (to.meta.guest && authStore.isLoggedIn) {
    next({ name: 'home' });
  } 
  else {
    next();
  }
});

export default router;
