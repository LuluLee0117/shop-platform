<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">我的訂單</h1>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="orders.length === 0" class="text-center py-16">
      <div class="text-6xl mb-4">📦</div>
      <p class="text-gray-500 text-lg mb-6">您還沒有任何訂單</p>
      <router-link to="/products" class="bg-amber-600 text-white px-6 py-3 rounded-lg hover:bg-amber-700 transition">
        開始購物
      </router-link>
    </div>

    <div v-else class="space-y-6">
      <div
        v-for="order in orders"
        :key="order.id"
        class="bg-white rounded-lg shadow-md overflow-hidden"
      >
        <!-- 訂單標題 -->
        <div class="bg-gray-50 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-sm text-gray-500">訂單編號</p>
            <p class="font-semibold text-gray-800">{{ order.order_number }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">訂單日期</p>
            <p class="text-gray-800">{{ formatDate(order.created_at) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">訂單金額</p>
            <p class="font-semibold text-amber-600">NT$ {{ order.total }}</p>
          </div>
          <div>
            <span :class="getStatusClass(order.status)" class="px-3 py-1 rounded-full text-sm font-medium">
              {{ getStatusText(order.status) }}
            </span>
          </div>
        </div>

        <!-- 訂單商品 -->
        <div class="px-6 py-4">
          <div v-for="item in order.items.slice(0, 3)" :key="item.id" class="flex items-center space-x-4 py-2">
            <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
              <span v-if="!item.product?.image">🛍️</span>
              <img v-else :src="item.product.image" class="w-full h-full object-cover rounded" />
            </div>
            <div class="flex-1">
              <p class="font-medium text-gray-800">{{ item.product_name }}</p>
              <p class="text-sm text-gray-500">NT$ {{ item.price }} x {{ item.quantity }}</p>
            </div>
          </div>
          <p v-if="order.items.length > 3" class="text-sm text-gray-500 mt-2">
            還有 {{ order.items.length - 3 }} 件商品...
          </p>
        </div>

        <!-- 訂單操作 -->
        <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-4">
          <router-link
            :to="`/orders/${order.order_number}`"
            class="px-4 py-2 text-amber-600 hover:text-amber-700 font-medium"
          >
            查看詳情
          </router-link>
          <button
            v-if="canCancel(order.status)"
            @click="cancelOrder(order)"
            class="px-4 py-2 text-red-600 hover:text-red-700 font-medium"
          >
            取消訂單
          </button>
        </div>
      </div>

      <!-- 分頁 -->
      <div v-if="pagination.lastPage > 1" class="flex justify-center mt-8 space-x-2">
        <button
          v-for="page in pagination.lastPage"
          :key="page"
          @click="fetchOrders(page)"
          :class="[
            'px-4 py-2 rounded-lg transition',
            page === pagination.currentPage
              ? 'bg-amber-600 text-white'
              : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
          ]"
        >
          {{ page }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/api';

const orders = ref([]);
const loading = ref(true);
const pagination = ref({
  currentPage: 1,
  lastPage: 1,
});

const fetchOrders = async (page = 1) => {
  loading.value = true;
  try {
    const response = await api.get('/orders', { params: { page } });
    orders.value = response.data.orders.data;
    pagination.value = {
      currentPage: response.data.orders.current_page,
      lastPage: response.data.orders.last_page,
    };
  } catch (error) {
    console.error('Error fetching orders:', error);
  } finally {
    loading.value = false;
  }
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('zh-TW', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const getStatusText = (status) => {
  const texts = {
    pending: '待處理',
    processing: '處理中',
    shipped: '已出貨',
    delivered: '已送達',
    cancelled: '已取消',
  };
  return texts[status] || status;
};

const getStatusClass = (status) => {
  const classes = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    delivered: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const canCancel = (status) => {
  return ['pending', 'processing'].includes(status);
};

const cancelOrder = async (order) => {
  if (!confirm('確定要取消此訂單嗎？')) return;

  try {
    await api.post(`/orders/${order.order_number}/cancel`);
    alert('訂單已取消');
    fetchOrders(pagination.value.currentPage);
  } catch (error) {
    alert(error.response?.data?.message || '取消訂單失敗');
  }
};

onMounted(fetchOrders);
</script>
