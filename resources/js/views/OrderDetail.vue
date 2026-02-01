<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="order" class="space-y-6">
      <!-- 訂單狀態 -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-sm text-gray-500">訂單編號</p>
            <p class="text-xl font-bold text-gray-800">{{ order.order_number }}</p>
          </div>
          <span :class="getStatusClass(order.status)" class="px-4 py-2 rounded-full text-sm font-medium">
            {{ getStatusText(order.status) }}
          </span>
        </div>

        <!-- 進度條 -->
        <div class="mt-8">
          <div class="flex justify-between items-center relative">
            <div class="absolute left-0 right-0 top-4 h-1 bg-gray-200">
              <div class="h-full bg-amber-500 transition-all" :style="{ width: progressWidth }"></div>
            </div>
            <div v-for="(step, index) in steps" :key="step.key" class="relative z-10 flex flex-col items-center">
              <div
                :class="[
                  'w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold',
                  isStepCompleted(step.key) ? 'bg-amber-500 text-white' : 'bg-gray-200 text-gray-500'
                ]"
              >
                {{ index + 1 }}
              </div>
              <p class="text-xs text-gray-500 mt-2">{{ step.label }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- 訂單商品 -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">訂單商品</h2>
        <div class="space-y-4">
          <div v-for="item in order.items" :key="item.id" class="flex items-center space-x-4 py-3 border-b last:border-b-0">
            <div class="w-20 h-20 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
              <span v-if="!item.product?.image" class="text-3xl">🛍️</span>
              <img v-else :src="item.product.image" class="w-full h-full object-cover rounded" />
            </div>
            <div class="flex-1">
              <p class="font-medium text-gray-800">{{ item.product_name }}</p>
              <p class="text-sm text-gray-500">NT$ {{ item.price }} x {{ item.quantity }}</p>
            </div>
            <p class="font-semibold text-gray-800">NT$ {{ item.subtotal }}</p>
          </div>
        </div>
      </div>

      <!-- 收件資訊 & 金額明細 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">收件資訊</h2>
          <div class="space-y-2 text-gray-600">
            <p><span class="font-medium">收件人：</span>{{ order.shipping_name }}</p>
            <p><span class="font-medium">電話：</span>{{ order.shipping_phone }}</p>
            <p><span class="font-medium">地址：</span>{{ fullAddress }}</p>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">金額明細</h2>
          <div class="space-y-2">
            <div class="flex justify-between text-gray-600">
              <span>商品小計</span>
              <span>NT$ {{ order.subtotal }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
              <span>運費</span>
              <span>{{ order.shipping_fee == 0 ? '免運費' : `NT$ ${order.shipping_fee}` }}</span>
            </div>
            <div v-if="order.discount > 0" class="flex justify-between text-green-600">
              <span>折扣</span>
              <span>- NT$ {{ order.discount }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t">
              <span>總計</span>
              <span>NT$ {{ order.total }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- 付款資訊 -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">付款資訊</h2>
        <div class="grid grid-cols-2 gap-4 text-gray-600">
          <div>
            <span class="font-medium">付款方式：</span>{{ getPaymentMethodText(order.payment_method) }}
          </div>
          <div>
            <span class="font-medium">付款狀態：</span>
            <span :class="order.payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600'">
              {{ getPaymentStatusText(order.payment_status) }}
            </span>
          </div>
        </div>
      </div>

      <!-- 備註 -->
      <div v-if="order.notes" class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">訂單備註</h2>
        <p class="text-gray-600">{{ order.notes }}</p>
      </div>

      <!-- 操作按鈕 -->
      <div class="flex justify-between items-center">
        <router-link to="/orders" class="text-amber-600 hover:text-amber-700 font-medium">
          ← 返回訂單列表
        </router-link>
        <button
          v-if="canCancel"
          @click="cancelOrder"
          class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
        >
          取消訂單
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/api';

const route = useRoute();
const router = useRouter();

const order = ref(null);
const loading = ref(true);

const steps = [
  { key: 'pending', label: '訂單成立' },
  { key: 'processing', label: '處理中' },
  { key: 'shipped', label: '已出貨' },
  { key: 'delivered', label: '已送達' },
];

const statusOrder = ['pending', 'processing', 'shipped', 'delivered'];

const fullAddress = computed(() => {
  if (!order.value) return '';
  const parts = [
    order.value.shipping_postal_code,
    order.value.shipping_city,
    order.value.shipping_address,
  ].filter(Boolean);
  return parts.join(' ');
});

const canCancel = computed(() => {
  return order.value && ['pending', 'processing'].includes(order.value.status);
});

const progressWidth = computed(() => {
  if (!order.value || order.value.status === 'cancelled') return '0%';
  const index = statusOrder.indexOf(order.value.status);
  return `${(index / (steps.length - 1)) * 100}%`;
});

const isStepCompleted = (stepKey) => {
  if (!order.value || order.value.status === 'cancelled') return false;
  const currentIndex = statusOrder.indexOf(order.value.status);
  const stepIndex = statusOrder.indexOf(stepKey);
  return stepIndex <= currentIndex;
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

const getPaymentMethodText = (method) => {
  const texts = {
    credit_card: '信用卡',
    atm: 'ATM 轉帳',
    cod: '貨到付款',
  };
  return texts[method] || method;
};

const getPaymentStatusText = (status) => {
  const texts = {
    pending: '待付款',
    paid: '已付款',
    failed: '付款失敗',
    refunded: '已退款',
  };
  return texts[status] || status;
};

const fetchOrder = async () => {
  try {
    const response = await api.get(`/orders/${route.params.orderNumber}`);
    order.value = response.data.order;
  } catch (error) {
    console.error('Error fetching order:', error);
    router.push('/orders');
  } finally {
    loading.value = false;
  }
};

const cancelOrder = async () => {
  if (!confirm('確定要取消此訂單嗎？')) return;

  try {
    await api.post(`/orders/${order.value.order_number}/cancel`);
    alert('訂單已取消');
    fetchOrder();
  } catch (error) {
    alert(error.response?.data?.message || '取消訂單失敗');
  }
};

onMounted(fetchOrder);
</script>
