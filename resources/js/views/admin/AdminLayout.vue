<template>
  <div class="min-h-screen bg-gray-100">
    <!-- 側邊欄 -->
    <aside 
      :class="[
        'fixed inset-y-0 left-0 z-50 w-64 bg-stone-800 transform transition-transform duration-300 lg:translate-x-0',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full'
      ]"
    >
      <!-- Logo -->
      <div class="flex items-center justify-center h-16 bg-stone-900">
        <router-link to="/admin" class="text-xl font-bold text-amber-400" style="font-family: 'Noto Serif TC', serif;">
          OOOOO行 後台
        </router-link>
      </div>

      <!-- 導航選單 -->
      <nav class="mt-6 px-3">
        <router-link 
          v-for="item in menuItems" 
          :key="item.path"
          :to="item.path"
          class="flex items-center px-4 py-3 mb-1 rounded-lg text-stone-300 hover:bg-stone-700 hover:text-white transition-colors"
          active-class="bg-amber-700 text-white"
        >
          <component :is="item.icon" class="w-5 h-5 mr-3" />
          {{ item.name }}
        </router-link>

        <!-- 分隔線 -->
        <div class="my-4 border-t border-stone-700"></div>

        <!-- 返回前台 -->
        <router-link 
          to="/"
          class="flex items-center px-4 py-3 mb-1 rounded-lg text-stone-400 hover:bg-stone-700 hover:text-white transition-colors"
        >
          <ArrowLeftIcon class="w-5 h-5 mr-3" />
          返回前台
        </router-link>

        <!-- 登出 -->
        <button 
          @click="logout"
          class="w-full flex items-center px-4 py-3 mb-1 rounded-lg text-stone-400 hover:bg-red-700 hover:text-white transition-colors"
        >
          <ArrowRightOnRectangleIcon class="w-5 h-5 mr-3" />
          登出
        </button>
      </nav>
    </aside>

    <!-- 手機版遮罩 -->
    <div 
      v-if="sidebarOpen" 
      @click="sidebarOpen = false"
      class="fixed inset-0 z-40 bg-black/50 lg:hidden"
    ></div>

    <!-- 主要內容區 -->
    <div class="lg:ml-64">
      <!-- 頁面內容 -->
      <main class="p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import {
  HomeIcon,
  CubeIcon,
  FolderIcon,
  ShoppingCartIcon,
  PhotoIcon,
  UsersIcon,
  ArrowLeftIcon,
  ArrowRightOnRectangleIcon,
  Cog6ToothIcon,
} from '@heroicons/vue/24/outline';

const router = useRouter();
const authStore = useAuthStore();

const sidebarOpen = ref(false);

const menuItems = [
  { name: '儀表板', path: '/admin', icon: HomeIcon },
  { name: '商品管理', path: '/admin/products', icon: CubeIcon },
  { name: '分類管理', path: '/admin/categories', icon: FolderIcon },
  { name: '訂單管理', path: '/admin/orders', icon: ShoppingCartIcon },
  { name: '幻燈片管理', path: '/admin/slides', icon: PhotoIcon },
  { name: '會員管理', path: '/admin/users', icon: UsersIcon },
  { name: '網站設定', path: '/admin/settings', icon: Cog6ToothIcon },
];

const logout = async () => {
  await authStore.logout();
  router.push('/admin/login');
};
</script>
