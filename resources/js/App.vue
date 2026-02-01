<template>
  <!-- 後台頁面直接顯示路由內容 -->
  <div v-if="isAdminPage" id="admin-app">
    <router-view />
  </div>

  <!-- 前台頁面顯示完整佈局 -->
  <div v-else id="app" class="min-h-screen bg-stone-50 bg-pattern">
    <!-- 頂部公告欄 -->
    <div 
      v-if="settings.announcement_enabled" 
      class="bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-amber-100 py-2 text-center text-sm"
    >
      {{ settings.announcement_text || '歡迎光臨OOOOO行' }}
    </div>

    <!-- 導航列 -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-amber-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20">
          <!-- Logo -->
          <router-link to="/" class="flex items-center space-x-2 md:space-x-3 group">
            <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-amber-800 to-amber-600 rounded-full flex items-center justify-center shadow-lg group-hover:shadow-amber-200 transition-all duration-300">
              <span class="text-xl md:text-2xl">🏮</span>
            </div>
            <div class="flex flex-col">
              <span class="text-xl md:text-2xl font-bold text-amber-900 tracking-wider">OOOOO行</span>
              <span class="text-[10px] md:text-xs text-amber-600 tracking-widest hidden sm:block">JIAN SHENG HANG</span>
            </div>
          </router-link>

          <!-- 桌面版導航連結 -->
          <div class="hidden md:flex items-center space-x-10">
            <router-link to="/" class="nav-link text-stone-700 hover:text-amber-700 font-medium transition-colors">首頁</router-link>
            <router-link to="/products" class="nav-link text-stone-700 hover:text-amber-700 font-medium transition-colors">嚴選商品</router-link>
            <router-link to="/categories" class="nav-link text-stone-700 hover:text-amber-700 font-medium transition-colors">商品分類</router-link>
          </div>

          <!-- 右側按鈕 -->
          <div class="flex items-center space-x-3 md:space-x-5">
            <!-- 購物車 -->
            <router-link to="/cart" class="relative p-2 text-stone-600 hover:text-amber-700 transition-colors group">
              <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
              <span v-if="cartStore.itemsCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center shadow-lg animate-bounce">
                {{ cartStore.itemsCount }}
              </span>
            </router-link>

            <!-- 桌面版用戶選單 -->
            <template v-if="authStore.isLoggedIn">
              <div class="relative hidden md:block" @mouseenter="userMenuOpen = true" @mouseleave="userMenuOpen = false">
                <button 
                  @click="userMenuOpen = !userMenuOpen"
                  class="flex items-center space-x-2 text-stone-700 hover:text-amber-700 font-medium py-2"
                >
                  <div class="w-8 h-8 bg-gradient-to-br from-amber-600 to-amber-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ authStore.user?.name?.charAt(0) }}
                  </div>
                  <span class="hidden sm:block">{{ authStore.user?.name }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <!-- 下拉選單 -->
                <div 
                  v-show="userMenuOpen"
                  class="absolute right-0 top-full pt-1 w-48"
                >
                  <div class="bg-white rounded-xl shadow-xl py-2 border border-amber-100 overflow-hidden">
                    <router-link 
                      to="/orders" 
                      @click="userMenuOpen = false"
                      class="flex items-center px-4 py-3 text-stone-700 hover:bg-amber-50 transition-colors"
                    >
                      <svg class="w-5 h-5 mr-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                      </svg>
                      我的訂單
                    </router-link>
                    <button @click="handleLogout" class="flex items-center w-full text-left px-4 py-3 text-stone-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                      <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                      </svg>
                      登出
                    </button>
                  </div>
                </div>
              </div>
            </template>
            <template v-else>
              <router-link to="/login" class="hidden md:block text-stone-600 hover:text-amber-700 font-medium transition-colors">登入</router-link>
              <router-link to="/register" class="hidden md:block btn-primary text-white px-5 py-2.5 rounded-full font-medium shadow-md">
                免費註冊
              </router-link>
            </template>

            <!-- 手機版漢堡選單按鈕 -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-stone-600 hover:text-amber-700 transition-colors">
              <svg v-if="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>

        <!-- 手機版選單 -->
        <transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="opacity-0 -translate-y-2"
          enter-to-class="opacity-100 translate-y-0"
          leave-active-class="transition duration-150 ease-in"
          leave-from-class="opacity-100 translate-y-0"
          leave-to-class="opacity-0 -translate-y-2"
        >
          <div v-if="mobileMenuOpen" class="md:hidden border-t border-amber-100 bg-white">
            <div class="px-4 py-4 space-y-1">
              <router-link @click="mobileMenuOpen = false" to="/" class="block px-4 py-3 text-stone-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition-colors font-medium">
                🏠 首頁
              </router-link>
              <router-link @click="mobileMenuOpen = false" to="/products" class="block px-4 py-3 text-stone-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition-colors font-medium">
                🛍️ 嚴選商品
              </router-link>
              <router-link @click="mobileMenuOpen = false" to="/categories" class="block px-4 py-3 text-stone-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition-colors font-medium">
                📦 商品分類
              </router-link>
              
              <div class="border-t border-amber-100 my-3"></div>
              
              <template v-if="authStore.isLoggedIn">
                <div class="px-4 py-2 flex items-center space-x-3">
                  <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-amber-500 rounded-full flex items-center justify-center text-white font-bold">
                    {{ authStore.user?.name?.charAt(0) }}
                  </div>
                  <div>
                    <div class="font-medium text-stone-800">{{ authStore.user?.name }}</div>
                    <div class="text-xs text-stone-500">{{ authStore.user?.email }}</div>
                  </div>
                </div>
                <router-link @click="mobileMenuOpen = false" to="/orders" class="block px-4 py-3 text-stone-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition-colors font-medium">
                  📋 我的訂單
                </router-link>
                <button @click="handleMobileLogout" class="block w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-colors font-medium">
                  🚪 登出
                </button>
              </template>
              <template v-else>
                <router-link @click="mobileMenuOpen = false" to="/login" class="block px-4 py-3 text-stone-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition-colors font-medium">
                  🔑 登入
                </router-link>
                <router-link @click="mobileMenuOpen = false" to="/register" class="block px-4 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg text-center font-medium shadow-md">
                  ✨ 免費註冊
                </router-link>
              </template>
            </div>
          </div>
        </transition>
      </div>
    </nav>

    <!-- 主要內容 -->
    <main class="min-h-[60vh]">
      <router-view />
    </main>

    <!-- 頁尾 -->
    <footer class="bg-gradient-to-b from-stone-800 to-stone-900 text-white mt-20">
      <!-- 裝飾邊框 -->
      <div class="h-1 bg-gradient-to-r from-amber-400 via-amber-600 to-amber-400"></div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
          <!-- 品牌介紹 -->
          <div class="md:col-span-1">
            <div class="flex items-center space-x-3 mb-6">
              <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-amber-600 rounded-full flex items-center justify-center">
                <span class="text-xl">🏮</span>
              </div>
              <span class="text-xl font-bold text-amber-400">OOOOO行</span>
            </div>
            <p class="text-stone-400 text-sm leading-relaxed">
              源自嘉義二通老街，傳承三代的南北貨老店。嚴選台灣在地與進口頂級食材，為您呈獻最道地的美味。
            </p>
          </div>

          <!-- 產品分類 -->
          <div>
            <h3 class="text-amber-400 font-semibold mb-5 text-sm uppercase tracking-wider">嚴選商品</h3>
            <ul class="space-y-3 text-stone-400 text-sm">
              <li><router-link to="/categories" class="hover:text-amber-400 transition-colors">→ 頂級乾貨</router-link></li>
              <li><router-link to="/categories" class="hover:text-amber-400 transition-colors">→ 海味珍品</router-link></li>
              <li><router-link to="/categories" class="hover:text-amber-400 transition-colors">→ 年節禮盒</router-link></li>
              <li><router-link to="/categories" class="hover:text-amber-400 transition-colors">→ 養生食材</router-link></li>
            </ul>
          </div>

          <!-- 客服資訊 -->
          <div>
            <h3 class="text-amber-400 font-semibold mb-5 text-sm uppercase tracking-wider">聯絡我們</h3>
            <ul class="space-y-3 text-stone-400 text-sm">
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                02-2345-6789
              </li>
              <li class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                service@jiansheng.com.tw
              </li>
              <li class="flex items-start">
                <svg class="w-4 h-4 mr-2 mt-0.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                嘉義市西區中正路（二通老街）
              </li>
            </ul>
          </div>

          <!-- 營業時間 -->
          <div>
            <h3 class="text-amber-400 font-semibold mb-5 text-sm uppercase tracking-wider">營業時間</h3>
            <ul class="space-y-3 text-stone-400 text-sm">
              <li>週一至週五：{{ settings.business_hours_monday_friday }}</li>
              <li>週六：{{ settings.business_hours_saturday }}</li>
              <li>週日：{{ settings.business_hours_sunday }}</li>
              <li class="text-amber-500 font-medium pt-2">📞 線上客服 {{ settings.customer_service_hours }}</li>
            </ul>
          </div>
        </div>

        <div class="border-t border-stone-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
          <p class="text-stone-500 text-sm">&copy; 2026 OOOOO行 JIAN SHENG HANG. All rights reserved.</p>
          <div class="flex space-x-6 mt-4 md:mt-0">
            <a href="#" class="text-stone-500 hover:text-amber-400 transition-colors text-sm">隱私權政策</a>
            <a href="#" class="text-stone-500 hover:text-amber-400 transition-colors text-sm">服務條款</a>
            <a href="#" class="text-stone-500 hover:text-amber-400 transition-colors text-sm">退換貨說明</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { useCartStore } from '@/stores/cart';
import { useRouter, useRoute } from 'vue-router';
import api from '@/api';

const authStore = useAuthStore();
const cartStore = useCartStore();
const router = useRouter();
const route = useRoute();

// 判斷是否為後台頁面
const isAdminPage = computed(() => route.path.startsWith('/admin'));

// 手機版選單狀態
const mobileMenuOpen = ref(false);

// 桌面版用戶選單狀態
const userMenuOpen = ref(false);

// 網站設定
const settings = reactive({
  announcement_text: '',
  announcement_enabled: true,
  business_hours_monday_friday: '09:00 - 19:00',
  business_hours_saturday: '09:00 - 18:00',
  business_hours_sunday: '10:00 - 17:00',
  customer_service_hours: '24H',
});

// 載入設定
onMounted(async () => {
  try {
    const response = await api.get('/settings');
    const data = response.data;
    settings.announcement_text = data.announcement?.announcement_text || '';
    settings.announcement_enabled = data.announcement?.announcement_enabled === 'true';
    settings.business_hours_monday_friday = data.hours?.business_hours_monday_friday || '09:00 - 19:00';
    settings.business_hours_saturday = data.hours?.business_hours_saturday || '09:00 - 18:00';
    settings.business_hours_sunday = data.hours?.business_hours_sunday || '10:00 - 17:00';
    settings.customer_service_hours = data.hours?.customer_service_hours || '24H';
  } catch (error) {
    console.error('Error loading settings:', error);
  }
});

const handleLogout = async () => {
  userMenuOpen.value = false;
  await authStore.logout();
  router.push('/');
};

const handleMobileLogout = async () => {
  mobileMenuOpen.value = false;
  await authStore.logout();
  router.push('/');
};
</script>
