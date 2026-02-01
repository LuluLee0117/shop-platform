<template>
  <router-link :to="`/products/${product.slug}`" class="bg-white rounded-2xl shadow-sm overflow-hidden card-hover group border border-stone-100">
    <!-- 商品圖片 -->
    <div class="relative aspect-square bg-gradient-to-br from-stone-100 to-stone-50 overflow-hidden">
      <img
        v-if="product.image"
        :src="product.image"
        :alt="product.name"
        class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
      />
      <div v-else class="w-full h-full flex items-center justify-center">
        <span class="text-6xl opacity-50">{{ getProductEmoji(product.name) }}</span>
      </div>
      <!-- 標籤區 -->
      <div class="absolute top-3 left-3 flex flex-col gap-2">
        <span v-if="isOnSale" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
          限時特價
        </span>
        <span v-if="product.is_featured" class="bg-gradient-to-r from-amber-500 to-amber-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
          ⭐ 人氣推薦
        </span>
      </div>
      <!-- 加入購物車按鈕 -->
      <button
        @click.prevent="addToCart"
        class="absolute bottom-3 right-3 w-10 h-10 bg-white/90 backdrop-blur-sm text-amber-700 rounded-full shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300 hover:bg-amber-600 hover:text-white"
        :disabled="product.stock_quantity <= 0"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
      </button>
    </div>

    <!-- 商品資訊 -->
    <div class="p-5">
      <h3 class="font-semibold text-stone-800 group-hover:text-amber-700 transition-colors line-clamp-2 mb-2 text-lg">
        {{ product.name }}
      </h3>
      <p v-if="product.short_description" class="text-sm text-stone-500 line-clamp-2 mb-4">
        {{ product.short_description }}
      </p>
      <div class="flex items-end justify-between">
        <div>
          <span v-if="isOnSale" class="text-sm text-stone-400 line-through block">NT$ {{ formatPrice(product.price) }}</span>
          <span class="text-xl font-bold text-amber-700">NT$ {{ formatPrice(currentPrice) }}</span>
        </div>
        <div class="text-right">
          <p v-if="product.stock_quantity <= 0" class="text-red-500 text-sm font-medium">已售完</p>
          <p v-else-if="product.stock_quantity <= 10" class="text-orange-500 text-sm">剩餘 {{ product.stock_quantity }} 件</p>
        </div>
      </div>
    </div>
  </router-link>
</template>

<script setup>
import { computed } from 'vue';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
});

const cartStore = useCartStore();
const authStore = useAuthStore();

const currentPrice = computed(() => props.product.sale_price || props.product.price);
const isOnSale = computed(() => props.product.sale_price && props.product.sale_price < props.product.price);

const formatPrice = (price) => {
  return new Intl.NumberFormat('zh-TW').format(price);
};

const getProductEmoji = (name) => {
  if (name.includes('烏魚子')) return '🦪';
  if (name.includes('干貝')) return '🐚';
  if (name.includes('香菇')) return '🍄';
  if (name.includes('燕窩')) return '🥣';
  if (name.includes('禮盒')) return '🎁';
  if (name.includes('鮑魚')) return '🐚';
  if (name.includes('花膠')) return '🐟';
  return '✨';
};

const addToCart = async () => {
  if (authStore.isLoggedIn) {
    const result = await cartStore.addToCart(props.product.id, 1);
    if (result.success) {
      alert('已加入購物車！');
    } else {
      alert(result.message);
    }
  } else {
    cartStore.addToLocalCart(props.product, 1);
    alert('已加入購物車！');
  }
};
</script>
