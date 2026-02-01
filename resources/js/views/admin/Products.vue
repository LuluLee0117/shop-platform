<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-stone-800">商品管理</h1>
      <button 
        @click="openModal()"
        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition-colors"
      >
        + 新增商品
      </button>
    </div>

    <!-- 搜尋和篩選 -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
      <div class="flex flex-wrap gap-4">
        <input
          v-model="search"
          type="text"
          placeholder="搜尋商品名稱..."
          class="flex-1 min-w-[200px] px-4 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500"
        />
        <select 
          v-model="filterCategory"
          class="px-4 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500"
        >
          <option value="">全部分類</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <select 
          v-model="filterStatus"
          class="px-4 py-2 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500"
        >
          <option value="">全部狀態</option>
          <option value="active">上架中</option>
          <option value="inactive">已下架</option>
        </select>
      </div>
    </div>

    <!-- 商品列表 -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-stone-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">商品</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">分類</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">價格</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">庫存</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">狀態</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-stone-500 uppercase">操作</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-stone-50">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <img 
                  :src="product.image || '/images/placeholder.jpg'" 
                  :alt="product.name"
                  class="w-12 h-12 object-cover rounded"
                />
                <div>
                  <p class="font-medium text-stone-800">{{ product.name }}</p>
                  <p class="text-sm text-stone-500">SKU: {{ product.sku }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-stone-600">{{ product.category?.name || '-' }}</td>
            <td class="px-6 py-4">
              <div>
                <p class="font-medium text-stone-800">NT$ {{ formatNumber(product.price) }}</p>
                <p v-if="product.sale_price" class="text-sm text-red-500">
                  特價 NT$ {{ formatNumber(product.sale_price) }}
                </p>
              </div>
            </td>
            <td class="px-6 py-4">
              <span :class="product.stock_quantity < 10 ? 'text-red-600' : 'text-stone-600'">
                {{ product.stock_quantity }}
              </span>
            </td>
            <td class="px-6 py-4">
              <button 
                @click="toggleStatus(product)"
                :class="product.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                class="px-3 py-1 rounded-full text-xs font-medium"
              >
                {{ product.is_active ? '上架中' : '已下架' }}
              </button>
            </td>
            <td class="px-6 py-4 text-right">
              <button @click="openModal(product)" class="text-amber-600 hover:text-amber-700 mr-3">編輯</button>
              <button @click="deleteProduct(product)" class="text-red-600 hover:text-red-700">刪除</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="filteredProducts.length === 0" class="text-center py-12 text-stone-400">
        沒有找到商品
      </div>
    </div>

    <!-- 新增/編輯 Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
        <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
          <h3 class="text-lg font-semibold">{{ editingProduct ? '編輯商品' : '新增商品' }}</h3>
          <button @click="showModal = false" class="text-stone-400 hover:text-stone-600">✕</button>
        </div>

        <form @submit.prevent="saveProduct" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
              <label class="block text-sm font-medium text-stone-700 mb-1">商品名稱 *</label>
              <input v-model="form.name" type="text" required class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">分類 *</label>
              <select v-model="form.category_id" required class="w-full px-4 py-2 border rounded-lg">
                <option value="">選擇分類</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">SKU</label>
              <input v-model="form.sku" type="text" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">價格 *</label>
              <input v-model="form.price" type="number" required class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">特價</label>
              <input v-model="form.sale_price" type="number" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">庫存數量 *</label>
              <input v-model="form.stock_quantity" type="number" required class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-2">商品圖片</label>
              <ImageUpload 
                v-model="form.image"
                upload-url="/admin/upload/product"
                hint="建議尺寸 800 x 800 像素"
                preview-class="w-32 h-32"
                upload-class="w-32 h-32"
              />
            </div>

            <div class="col-span-2">
              <label class="block text-sm font-medium text-stone-700 mb-1">簡短描述</label>
              <input v-model="form.short_description" type="text" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div class="col-span-2">
              <label class="block text-sm font-medium text-stone-700 mb-1">完整描述</label>
              <textarea v-model="form.description" rows="4" class="w-full px-4 py-2 border rounded-lg"></textarea>
            </div>

            <div class="col-span-2 flex items-center gap-6">
              <label class="flex items-center gap-2">
                <input v-model="form.is_active" type="checkbox" class="rounded" />
                <span class="text-sm text-stone-700">上架</span>
              </label>
              <label class="flex items-center gap-2">
                <input v-model="form.is_featured" type="checkbox" class="rounded" />
                <span class="text-sm text-stone-700">精選商品</span>
              </label>
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-4 border-t">
            <button type="button" @click="showModal = false" class="px-4 py-2 border rounded-lg hover:bg-stone-50">取消</button>
            <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">儲存</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import api from '@/api';
import ImageUpload from '@/components/ImageUpload.vue';

const products = ref([]);
const categories = ref([]);
const search = ref('');
const filterCategory = ref('');
const filterStatus = ref('');
const showModal = ref(false);
const editingProduct = ref(null);

const form = reactive({
  name: '',
  category_id: '',
  sku: '',
  price: '',
  sale_price: '',
  stock_quantity: 0,
  image: '',
  short_description: '',
  description: '',
  is_active: true,
  is_featured: false,
});

const filteredProducts = computed(() => {
  return products.value.filter(p => {
    const matchSearch = !search.value || p.name.toLowerCase().includes(search.value.toLowerCase());
    const matchCategory = !filterCategory.value || p.category_id == filterCategory.value;
    const matchStatus = !filterStatus.value || 
      (filterStatus.value === 'active' ? p.is_active : !p.is_active);
    return matchSearch && matchCategory && matchStatus;
  });
});

const formatNumber = (num) => (num || 0).toLocaleString();

const loadData = async () => {
  try {
    const [productsRes, categoriesRes] = await Promise.all([
      api.get('/admin/products'),
      api.get('/admin/categories'),
    ]);
    products.value = productsRes.data.products?.data || productsRes.data.products || [];
    categories.value = categoriesRes.data.categories || [];
  } catch (error) {
    console.error('Error loading products:', error);
  }
};

const openModal = (product = null) => {
  editingProduct.value = product;
  if (product) {
    Object.assign(form, {
      name: product.name,
      category_id: product.category_id,
      sku: product.sku || '',
      price: product.price,
      sale_price: product.sale_price || '',
      stock_quantity: product.stock_quantity,
      image: product.image || '',
      short_description: product.short_description || '',
      description: product.description || '',
      is_active: product.is_active,
      is_featured: product.is_featured,
    });
  } else {
    Object.assign(form, {
      name: '', category_id: '', sku: '', price: '', sale_price: '',
      stock_quantity: 0, image: '', short_description: '', description: '',
      is_active: true, is_featured: false,
    });
  }
  showModal.value = true;
};

const saveProduct = async () => {
  try {
    if (editingProduct.value) {
      await api.put(`/admin/products/${editingProduct.value.id}`, form);
    } else {
      await api.post('/admin/products', form);
    }
    showModal.value = false;
    loadData();
  } catch (error) {
    alert('儲存失敗：' + (error.response?.data?.message || error.message));
  }
};

const toggleStatus = async (product) => {
  try {
    await api.put(`/admin/products/${product.id}`, { is_active: !product.is_active });
    product.is_active = !product.is_active;
  } catch (error) {
    console.error('Error toggling status:', error);
  }
};

const deleteProduct = async (product) => {
  if (!confirm(`確定要刪除「${product.name}」嗎？`)) return;
  try {
    await api.delete(`/admin/products/${product.id}`);
    loadData();
  } catch (error) {
    alert('刪除失敗');
  }
};

onMounted(loadData);
</script>
