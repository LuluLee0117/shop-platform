<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="category">
      <!-- 分類標題 -->
      <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-xl p-8 mb-8">
        <nav class="text-sm text-gray-500 mb-2">
          <router-link to="/" class="hover:text-amber-600">首頁</router-link>
          <span class="mx-2">/</span>
          <router-link to="/categories" class="hover:text-amber-600">分類</router-link>
          <span class="mx-2">/</span>
          <span class="text-gray-700">{{ category.name }}</span>
        </nav>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ category.name }}</h1>
        <p v-if="category.description" class="text-gray-600">{{ category.description }}</p>
      </div>

      <!-- 商品列表 -->
      <div v-if="products.length === 0" class="text-center py-12">
        <p class="text-gray-500 text-lg">此分類目前沒有商品</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <ProductCard v-for="product in products" :key="product.id" :product="product" />
      </div>

      <!-- 分頁 -->
      <div v-if="pagination.lastPage > 1" class="flex justify-center mt-8 space-x-2">
        <button
          v-for="page in pagination.lastPage"
          :key="page"
          @click="goToPage(page)"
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
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/api';
import ProductCard from '@/components/ProductCard.vue';

const route = useRoute();
const category = ref(null);
const products = ref([]);
const loading = ref(true);
const pagination = ref({
  currentPage: 1,
  lastPage: 1,
});

const fetchCategory = async (page = 1) => {
  loading.value = true;
  try {
    const response = await api.get(`/categories/${route.params.slug}/products`, {
      params: { page },
    });
    category.value = response.data.category;
    products.value = response.data.products.data;
    pagination.value = {
      currentPage: response.data.products.current_page,
      lastPage: response.data.products.last_page,
    };
  } catch (error) {
    console.error('Error fetching category:', error);
  } finally {
    loading.value = false;
  }
};

const goToPage = (page) => {
  fetchCategory(page);
};

onMounted(fetchCategory);

watch(() => route.params.slug, () => fetchCategory());
</script>
