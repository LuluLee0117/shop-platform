<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">所有商品</h1>

    <!-- 篩選器 -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-8">
      <div class="flex flex-wrap gap-4 items-center">
        <!-- 搜尋 -->
        <div class="flex-1 min-w-[200px]">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="搜尋商品..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
            @keyup.enter="search"
          />
        </div>

        <!-- 分類篩選 -->
        <select v-model="selectedCategory" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
          <option value="">所有分類</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>

        <!-- 排序 -->
        <select v-model="sortBy" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
          <option value="created_at-desc">最新上架</option>
          <option value="price-asc">價格低到高</option>
          <option value="price-desc">價格高到低</option>
          <option value="name-asc">名稱 A-Z</option>
        </select>

        <button @click="fetchProducts" class="px-6 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
          篩選
        </button>
      </div>
    </div>

    <!-- 商品列表 -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else-if="products.length === 0" class="text-center py-12">
      <p class="text-gray-500 text-lg">沒有找到符合條件的商品</p>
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
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/api';
import ProductCard from '@/components/ProductCard.vue';

const products = ref([]);
const categories = ref([]);
const loading = ref(true);
const searchQuery = ref('');
const selectedCategory = ref('');
const sortBy = ref('created_at-desc');
const pagination = ref({
  currentPage: 1,
  lastPage: 1,
});

const fetchProducts = async (page = 1) => {
  loading.value = true;
  try {
    const [sort, order] = sortBy.value.split('-');
    const params = {
      page,
      sort,
      order,
    };
    if (selectedCategory.value) {
      params.category_id = selectedCategory.value;
    }

    const response = await api.get('/products', { params });
    products.value = response.data.products.data;
    pagination.value = {
      currentPage: response.data.products.current_page,
      lastPage: response.data.products.last_page,
    };
  } catch (error) {
    console.error('Error fetching products:', error);
  } finally {
    loading.value = false;
  }
};

const search = async () => {
  if (!searchQuery.value.trim()) {
    fetchProducts();
    return;
  }
  loading.value = true;
  try {
    const response = await api.get('/products/search', {
      params: { q: searchQuery.value },
    });
    products.value = response.data.products.data;
    pagination.value = {
      currentPage: response.data.products.current_page,
      lastPage: response.data.products.last_page,
    };
  } catch (error) {
    console.error('Error searching products:', error);
  } finally {
    loading.value = false;
  }
};

const goToPage = (page) => {
  fetchProducts(page);
};

onMounted(async () => {
  try {
    const categoriesRes = await api.get('/categories');
    categories.value = categoriesRes.data.categories;
  } catch (error) {
    console.error('Error fetching categories:', error);
  }
  fetchProducts();
});
</script>
