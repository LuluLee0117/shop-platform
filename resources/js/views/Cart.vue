<template>
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">購物車</h1>

    <div v-if="cartStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="cartStore.items.length === 0" class="text-center py-16">
      <div class="text-6xl mb-4">🛒</div>
      <p class="text-gray-500 text-lg mb-6">您的購物車是空的</p>
      <router-link to="/products" class="bg-amber-600 text-white px-6 py-3 rounded-lg hover:bg-amber-700 transition">
        繼續購物
      </router-link>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- 購物車商品列表 -->
      <div class="lg:col-span-2 space-y-4">
        <div
          v-for="item in cartStore.items"
          :key="item.id"
          class="bg-white rounded-lg shadow-md p-4 flex items-center space-x-4"
        >
          <!-- 商品圖片 -->
          <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
            <img
              v-if="item.product.image"
              :src="item.product.image"
              :alt="item.product.name"
              class="w-full h-full object-cover"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-3xl">🛍️</div>
          </div>

          <!-- 商品資訊 -->
          <div class="flex-1">
            <router-link :to="`/products/${item.product.slug}`" class="font-semibold text-gray-800 hover:text-amber-600">
              {{ item.product.name }}
            </router-link>
            <p class="text-amber-600 font-semibold mt-1">
              NT$ {{ item.product.sale_price || item.product.price }}
            </p>
          </div>

          <!-- 數量控制 -->
          <div class="flex items-center space-x-2">
            <button
              @click="updateQuantity(item, item.quantity - 1)"
              class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100"
              :disabled="item.quantity <= 1"
            >
              −
            </button>
            <span class="w-8 text-center">{{ item.quantity }}</span>
            <button
              @click="updateQuantity(item, item.quantity + 1)"
              class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100"
            >
              +
            </button>
          </div>

          <!-- 小計 -->
          <div class="text-right">
            <p class="text-gray-500 text-sm">小計</p>
            <p class="font-semibold text-gray-800">NT$ {{ getItemSubtotal(item) }}</p>
          </div>

          <!-- 刪除按鈕 -->
          <button @click="removeItem(item)" class="text-red-500 hover:text-red-600 p-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>

      <!-- 訂單摘要 -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">訂單摘要</h2>

          <div class="space-y-3 border-b pb-4 mb-4">
            <div class="flex justify-between text-gray-600">
              <span>商品數量</span>
              <span>{{ cartStore.itemsCount }} 件</span>
            </div>
            <div class="flex justify-between text-gray-600">
              <span>商品小計</span>
              <span>NT$ {{ cartStore.total }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
              <span>運費</span>
              <span>{{ cartStore.total >= 1000 ? '免運費' : 'NT$ 60' }}</span>
            </div>
          </div>

          <div class="flex justify-between text-lg font-bold text-gray-800 mb-6">
            <span>總計</span>
            <span>NT$ {{ totalWithShipping }}</span>
          </div>

          <router-link
            v-if="authStore.isLoggedIn"
            to="/checkout"
            class="block w-full bg-amber-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-amber-700 transition"
          >
            前往結帳
          </router-link>
          <router-link
            v-else
            to="/login"
            class="block w-full bg-amber-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-amber-700 transition"
          >
            登入後結帳
          </router-link>

          <button
            @click="clearCart"
            class="block w-full mt-3 text-gray-500 hover:text-red-500 transition text-sm"
          >
            清空購物車
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';

const cartStore = useCartStore();
const authStore = useAuthStore();

const totalWithShipping = computed(() => {
  const shipping = cartStore.total >= 1000 ? 0 : 60;
  return cartStore.total + shipping;
});

const getItemSubtotal = (item) => {
  const price = item.product.sale_price || item.product.price;
  return price * item.quantity;
};

const updateQuantity = async (item, newQuantity) => {
  if (newQuantity < 1) return;
  if (authStore.isLoggedIn) {
    await cartStore.updateQuantity(item.id, newQuantity);
  } else {
    item.quantity = newQuantity;
  }
};

const removeItem = async (item) => {
  if (confirm('確定要移除此商品嗎？')) {
    if (authStore.isLoggedIn) {
      await cartStore.removeItem(item.id);
    } else {
      const index = cartStore.items.findIndex(i => i.id === item.id);
      if (index > -1) {
        cartStore.items.splice(index, 1);
      }
    }
  }
};

const clearCart = async () => {
  if (confirm('確定要清空購物車嗎？')) {
    if (authStore.isLoggedIn) {
      await cartStore.clearCart();
    } else {
      cartStore.items = [];
    }
  }
};

onMounted(() => {
  if (authStore.isLoggedIn) {
    cartStore.fetchCart();
  }
});
</script>
