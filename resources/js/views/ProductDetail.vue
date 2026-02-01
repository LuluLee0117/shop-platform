<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="product" class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <!-- 商品圖片 -->
      <div>
        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden">
          <img
            v-if="product.image"
            :src="product.image"
            :alt="product.name"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center text-9xl">
            🛍️
          </div>
        </div>
      </div>

      <!-- 商品資訊 -->
      <div>
        <nav class="text-sm text-gray-500 mb-4">
          <router-link to="/" class="hover:text-amber-600">首頁</router-link>
          <span class="mx-2">/</span>
          <router-link to="/products" class="hover:text-amber-600">商品</router-link>
          <span class="mx-2">/</span>
          <router-link v-if="product.category" :to="`/categories/${product.category.slug}`" class="hover:text-amber-600">
            {{ product.category.name }}
          </router-link>
        </nav>

        <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ product.name }}</h1>

        <!-- 價格 -->
        <div class="flex items-center space-x-4 mb-6">
          <span class="text-3xl font-bold text-amber-600">NT$ {{ currentPrice }}</span>
          <span v-if="isOnSale" class="text-xl text-gray-400 line-through">NT$ {{ product.price }}</span>
          <span v-if="isOnSale" class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">特價</span>
        </div>

        <!-- 簡短描述 -->
        <p v-if="product.short_description" class="text-gray-600 mb-6">{{ product.short_description }}</p>

        <!-- 庫存狀態 -->
        <div class="mb-6">
          <span v-if="product.stock_quantity <= 0" class="text-red-500 font-semibold">已售完</span>
          <span v-else-if="product.stock_quantity <= 10" class="text-orange-500">僅剩 {{ product.stock_quantity }} 件</span>
          <span v-else class="text-green-600">有庫存</span>
        </div>

        <!-- 數量選擇 -->
        <div class="flex items-center space-x-4 mb-8">
          <span class="text-gray-700">數量：</span>
          <div class="flex items-center border border-gray-300 rounded-lg">
            <button @click="decreaseQuantity" class="px-4 py-2 text-gray-600 hover:bg-gray-100" :disabled="quantity <= 1">
              −
            </button>
            <span class="px-4 py-2 border-x border-gray-300">{{ quantity }}</span>
            <button @click="increaseQuantity" class="px-4 py-2 text-gray-600 hover:bg-gray-100" :disabled="quantity >= product.stock_quantity">
              +
            </button>
          </div>
        </div>

        <!-- 加入購物車按鈕 -->
        <div class="flex space-x-4 mb-8">
          <button
            @click="addToCart"
            class="flex-1 bg-amber-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-amber-700 transition disabled:bg-gray-300 disabled:cursor-not-allowed"
            :disabled="product.stock_quantity <= 0"
          >
            加入購物車
          </button>
          <button
            @click="buyNow"
            class="flex-1 bg-gray-800 text-white py-3 px-6 rounded-lg font-semibold hover:bg-gray-900 transition disabled:bg-gray-300 disabled:cursor-not-allowed"
            :disabled="product.stock_quantity <= 0"
          >
            立即購買
          </button>
        </div>

        <!-- 商品描述 -->
        <div class="border-t pt-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">商品描述</h2>
          <div class="text-gray-600 leading-relaxed whitespace-pre-wrap">{{ product.description }}</div>
        </div>
      </div>
    </div>

    <!-- 相關商品 -->
    <div v-if="relatedProducts.length > 0" class="mt-16">
      <h2 class="text-2xl font-bold text-gray-800 mb-8">相關商品</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <ProductCard v-for="p in relatedProducts" :key="p.id" :product="p" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/api';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';
import ProductCard from '@/components/ProductCard.vue';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();
const authStore = useAuthStore();

const product = ref(null);
const relatedProducts = ref([]);
const loading = ref(true);
const quantity = ref(1);

const currentPrice = computed(() => product.value?.sale_price || product.value?.price);
const isOnSale = computed(() => product.value?.sale_price && product.value.sale_price < product.value.price);

const fetchProduct = async () => {
  loading.value = true;
  try {
    const response = await api.get(`/products/${route.params.slug}`);
    product.value = response.data.product;
    relatedProducts.value = response.data.related_products || [];
    quantity.value = 1;
  } catch (error) {
    console.error('Error fetching product:', error);
    router.push('/products');
  } finally {
    loading.value = false;
  }
};

const increaseQuantity = () => {
  if (quantity.value < product.value.stock_quantity) {
    quantity.value++;
  }
};

const decreaseQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--;
  }
};

const addToCart = async () => {
  if (authStore.isLoggedIn) {
    const result = await cartStore.addToCart(product.value.id, quantity.value);
    if (result.success) {
      alert('已加入購物車！');
    } else {
      alert(result.message);
    }
  } else {
    cartStore.addToLocalCart(product.value, quantity.value);
    alert('已加入購物車！');
  }
};

const buyNow = async () => {
  await addToCart();
  router.push('/cart');
};

onMounted(fetchProduct);

watch(() => route.params.slug, fetchProduct);
</script>
