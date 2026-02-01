<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">商品分類</h1>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-amber-600"></div>
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <router-link
        v-for="category in categories"
        :key="category.id"
        :to="`/categories/${category.slug}`"
        class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition group"
      >
        <div class="h-48 bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center overflow-hidden">
          <img 
            v-if="category.image" 
            :src="category.image" 
            :alt="category.name"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            @error="$event.target.style.display='none'; $event.target.nextElementSibling.style.display='block'"
          />
          <span class="text-7xl" :style="category.image ? 'display:none' : ''">{{ getCategoryIcon(category.slug) }}</span>
        </div>
        <div class="p-6">
          <h2 class="text-xl font-bold text-gray-800 group-hover:text-amber-600 transition mb-2">
            {{ category.name }}
          </h2>
          <p v-if="category.description" class="text-gray-500 line-clamp-2">
            {{ category.description }}
          </p>
          <div class="mt-4 flex items-center text-amber-600">
            <span>瀏覽商品</span>
            <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/api';

const categories = ref([]);
const loading = ref(true);

const getCategoryIcon = (slug) => {
  const icons = {
    'specialty-wines': '🍷',
    'traditional-pastries': '🥮',
    'meal-kits': '🍱',
    'seasonal-limited': '🎋',
    'gift-sets': '🎁',
  };
  return icons[slug] || '📦';
};

onMounted(async () => {
  try {
    const response = await api.get('/categories');
    categories.value = response.data.categories;
  } catch (error) {
    console.error('Error fetching categories:', error);
  } finally {
    loading.value = false;
  }
});
</script>
