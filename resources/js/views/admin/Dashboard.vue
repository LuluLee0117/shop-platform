<template>
  <div>
    <h1 class="text-2xl font-bold text-stone-800 mb-6">儀表板</h1>

    <!-- 統計卡片 -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-stone-500">今日營業額</p>
            <p class="text-2xl font-bold text-stone-800">NT$ {{ formatNumber(stats.todaySales) }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <CurrencyDollarIcon class="w-6 h-6 text-green-600" />
          </div>
        </div>
        <p class="text-xs text-green-600 mt-2">↑ 較昨日 +12%</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-stone-500">今日訂單</p>
            <p class="text-2xl font-bold text-stone-800">{{ stats.todayOrders }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <ShoppingCartIcon class="w-6 h-6 text-blue-600" />
          </div>
        </div>
        <p class="text-xs text-blue-600 mt-2">待處理 {{ stats.pendingOrders }} 筆</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-stone-500">商品數量</p>
            <p class="text-2xl font-bold text-stone-800">{{ stats.totalProducts }}</p>
          </div>
          <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
            <CubeIcon class="w-6 h-6 text-amber-600" />
          </div>
        </div>
        <p class="text-xs text-amber-600 mt-2">庫存不足 {{ stats.lowStock }} 項</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-stone-500">會員數</p>
            <p class="text-2xl font-bold text-stone-800">{{ stats.totalUsers }}</p>
          </div>
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
            <UsersIcon class="w-6 h-6 text-purple-600" />
          </div>
        </div>
        <p class="text-xs text-purple-600 mt-2">本月新增 {{ stats.newUsers }} 人</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- 最新訂單 -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
          <h2 class="font-semibold text-stone-800">最新訂單</h2>
          <router-link to="/admin/orders" class="text-sm text-amber-600 hover:text-amber-700">
            查看全部 →
          </router-link>
        </div>
        <div class="p-6">
          <div v-if="recentOrders.length === 0" class="text-center text-stone-400 py-8">
            尚無訂單
          </div>
          <div v-else class="space-y-4">
            <div 
              v-for="order in recentOrders" 
              :key="order.id"
              class="flex items-center justify-between p-3 bg-stone-50 rounded-lg"
            >
              <div>
                <p class="font-medium text-stone-800">{{ order.order_number }}</p>
                <p class="text-sm text-stone-500">{{ order.user?.name || '訪客' }}</p>
              </div>
              <div class="text-right">
                <p class="font-medium text-stone-800">NT$ {{ formatNumber(order.total) }}</p>
                <span :class="getStatusClass(order.status)" class="text-xs px-2 py-1 rounded-full">
                  {{ getStatusText(order.status) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 熱銷商品 -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-stone-100 flex justify-between items-center">
          <h2 class="font-semibold text-stone-800">熱銷商品</h2>
          <router-link to="/admin/products" class="text-sm text-amber-600 hover:text-amber-700">
            查看全部 →
          </router-link>
        </div>
        <div class="p-6">
          <div v-if="topProducts.length === 0" class="text-center text-stone-400 py-8">
            尚無銷售資料
          </div>
          <div v-else class="space-y-4">
            <div 
              v-for="(product, index) in topProducts" 
              :key="product.id"
              class="flex items-center gap-4"
            >
              <span class="w-6 h-6 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center text-sm font-medium">
                {{ index + 1 }}
              </span>
              <img 
                :src="product.image || '/images/placeholder.jpg'" 
                :alt="product.name"
                class="w-12 h-12 object-cover rounded"
              />
              <div class="flex-1">
                <p class="font-medium text-stone-800">{{ product.name }}</p>
                <p class="text-sm text-stone-500">銷量 {{ product.total_sold }} 件</p>
              </div>
              <p class="font-medium text-stone-800">NT$ {{ formatNumber(product.price) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/api';
import {
  CurrencyDollarIcon,
  ShoppingCartIcon,
  CubeIcon,
  UsersIcon,
} from '@heroicons/vue/24/outline';

const stats = ref({
  todaySales: 0,
  todayOrders: 0,
  pendingOrders: 0,
  totalProducts: 0,
  lowStock: 0,
  totalUsers: 0,
  newUsers: 0,
});

const recentOrders = ref([]);
const topProducts = ref([]);

const formatNumber = (num) => {
  return (num || 0).toLocaleString();
};

const getStatusClass = (status) => {
  const classes = {
    pending: 'bg-yellow-100 text-yellow-700',
    processing: 'bg-blue-100 text-blue-700',
    shipped: 'bg-purple-100 text-purple-700',
    completed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getStatusText = (status) => {
  const texts = {
    pending: '待處理',
    processing: '處理中',
    shipped: '已出貨',
    completed: '已完成',
    cancelled: '已取消',
  };
  return texts[status] || status;
};

onMounted(async () => {
  try {
    const [dashboardRes, ordersRes, productsRes] = await Promise.all([
      api.get('/admin/dashboard'),
      api.get('/admin/dashboard/recent-orders'),
      api.get('/admin/dashboard/top-products'),
    ]);

    // 映射 API 回應到 stats
    const data = dashboardRes.data;
    stats.value = {
      todaySales: data.todaySales || 0,
      todayOrders: data.todayOrders || 0,
      pendingOrders: data.pendingOrders || 0,
      totalProducts: data.totalProducts || 0,
      lowStock: data.lowStock || 0,
      totalUsers: data.totalUsers || 0,
      newUsers: data.newUsers || 0,
    };

    recentOrders.value = ordersRes.data.orders || [];
    topProducts.value = productsRes.data.products || [];
  } catch (error) {
    console.error('Error loading dashboard:', error);
  }
});
</script>
