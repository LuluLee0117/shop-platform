<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">結帳</h1>

    <form @submit.prevent="submitOrder" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- 收件資訊 -->
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">收件資訊</h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">收件人姓名 *</label>
              <input
                v-model="form.shipping_name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">聯絡電話 *</label>
              <input
                v-model="form.shipping_phone"
                type="tel"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              />
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">收件地址 *</label>
              <input
                v-model="form.shipping_address"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">城市</label>
              <input
                v-model="form.shipping_city"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">郵遞區號</label>
              <input
                v-model="form.shipping_postal_code"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
              />
            </div>
          </div>
        </div>

        <!-- 付款方式 -->
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">付款方式</h2>

          <div class="space-y-3">
            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50" :class="{ 'border-amber-500 bg-amber-50': form.payment_method === 'credit_card' }">
              <input v-model="form.payment_method" type="radio" value="credit_card" class="mr-3" />
              <span class="font-medium">信用卡付款</span>
            </label>
            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50" :class="{ 'border-amber-500 bg-amber-50': form.payment_method === 'atm' }">
              <input v-model="form.payment_method" type="radio" value="atm" class="mr-3" />
              <span class="font-medium">ATM 轉帳</span>
            </label>
            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50" :class="{ 'border-amber-500 bg-amber-50': form.payment_method === 'cod' }">
              <input v-model="form.payment_method" type="radio" value="cod" class="mr-3" />
              <span class="font-medium">貨到付款</span>
            </label>
          </div>
        </div>

        <!-- 備註 -->
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">訂單備註</h2>
          <textarea
            v-model="form.notes"
            rows="3"
            placeholder="有任何特殊需求請在此註明..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
          ></textarea>
        </div>
      </div>

      <!-- 訂單摘要 -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">訂單摘要</h2>

          <div class="space-y-3 max-h-60 overflow-y-auto mb-4">
            <div v-for="item in cartStore.items" :key="item.id" class="flex items-center space-x-3 py-2 border-b">
              <div class="w-12 h-12 bg-gray-100 rounded flex-shrink-0 flex items-center justify-center">
                <span v-if="!item.product.image">🛍️</span>
                <img v-else :src="item.product.image" class="w-full h-full object-cover rounded" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">{{ item.product.name }}</p>
                <p class="text-xs text-gray-500">x{{ item.quantity }}</p>
              </div>
              <p class="text-sm font-semibold">NT$ {{ (item.product.sale_price || item.product.price) * item.quantity }}</p>
            </div>
          </div>

          <div class="space-y-2 border-t pt-4 mb-4">
            <div class="flex justify-between text-gray-600">
              <span>商品小計</span>
              <span>NT$ {{ cartStore.total }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
              <span>運費</span>
              <span>{{ shippingFee === 0 ? '免運費' : `NT$ ${shippingFee}` }}</span>
            </div>
          </div>

          <div class="flex justify-between text-lg font-bold text-gray-800 border-t pt-4 mb-6">
            <span>總計</span>
            <span>NT$ {{ orderTotal }}</span>
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full bg-amber-600 text-white py-3 rounded-lg font-semibold hover:bg-amber-700 transition disabled:bg-gray-400"
          >
            {{ submitting ? '處理中...' : '確認訂單' }}
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '@/api';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const cartStore = useCartStore();
const authStore = useAuthStore();

const form = ref({
  shipping_name: '',
  shipping_phone: '',
  shipping_address: '',
  shipping_city: '',
  shipping_postal_code: '',
  payment_method: 'credit_card',
  notes: '',
});

const submitting = ref(false);

const shippingFee = computed(() => cartStore.total >= 1000 ? 0 : 60);
const orderTotal = computed(() => cartStore.total + shippingFee.value);

const submitOrder = async () => {
  if (cartStore.items.length === 0) {
    alert('購物車是空的');
    return;
  }

  submitting.value = true;
  try {
    const response = await api.post('/orders', form.value);
    alert('訂單建立成功！');
    router.push(`/orders/${response.data.order.order_number}`);
  } catch (error) {
    alert(error.response?.data?.message || '訂單建立失敗');
  } finally {
    submitting.value = false;
  }
};

onMounted(() => {
  if (cartStore.items.length === 0) {
    router.push('/cart');
  }
  // 預填用戶資料
  if (authStore.user) {
    form.value.shipping_name = authStore.user.name;
  }
});
</script>
