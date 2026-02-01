<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-stone-800">分類管理</h1>
      <button 
        @click="openModal()"
        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition-colors"
      >
        + 新增分類
      </button>
    </div>

    <!-- 分類列表 -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-stone-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">排序</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">分類</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">Slug</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">商品數</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">狀態</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-stone-500 uppercase">操作</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          <tr v-for="category in categories" :key="category.id" class="hover:bg-stone-50">
            <td class="px-6 py-4">
              <span class="text-stone-500">{{ category.sort_order }}</span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <img 
                  v-if="category.image"
                  :src="category.image" 
                  :alt="category.name"
                  class="w-10 h-10 object-cover rounded"
                />
                <div v-else class="w-10 h-10 bg-stone-100 rounded flex items-center justify-center text-stone-400">
                  📁
                </div>
                <div>
                  <p class="font-medium text-stone-800">{{ category.name }}</p>
                  <p class="text-sm text-stone-500">{{ category.description || '-' }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-stone-600">{{ category.slug }}</td>
            <td class="px-6 py-4 text-stone-600">{{ category.products_count || 0 }}</td>
            <td class="px-6 py-4">
              <span 
                :class="category.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                class="px-3 py-1 rounded-full text-xs font-medium"
              >
                {{ category.is_active ? '啟用' : '停用' }}
              </span>
            </td>
            <td class="px-6 py-4 text-right">
              <button @click="openModal(category)" class="text-amber-600 hover:text-amber-700 mr-3">編輯</button>
              <button @click="deleteCategory(category)" class="text-red-600 hover:text-red-700">刪除</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="categories.length === 0" class="text-center py-12 text-stone-400">
        尚無分類
      </div>
    </div>

    <!-- 新增/編輯 Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-md m-4">
        <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
          <h3 class="text-lg font-semibold">{{ editingCategory ? '編輯分類' : '新增分類' }}</h3>
          <button @click="showModal = false" class="text-stone-400 hover:text-stone-600">✕</button>
        </div>

        <form @submit.prevent="saveCategory" class="p-6 space-y-4">
          <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">分類名稱 *</label>
            <input v-model="form.name" type="text" required class="w-full px-4 py-2 border rounded-lg" />
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Slug *</label>
            <input v-model="form.slug" type="text" required class="w-full px-4 py-2 border rounded-lg" placeholder="dried-seafood" />
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">描述</label>
            <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">分類圖片</label>
            <ImageUpload 
              v-model="form.image"
              upload-url="/admin/upload/category"
              hint="建議尺寸 600 x 400 像素"
              preview-class="w-24 h-24"
              upload-class="w-24 h-24"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">排序</label>
            <input v-model="form.sort_order" type="number" class="w-full px-4 py-2 border rounded-lg" />
          </div>

          <label class="flex items-center gap-2">
            <input v-model="form.is_active" type="checkbox" class="rounded" />
            <span class="text-sm text-stone-700">啟用分類</span>
          </label>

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
import { ref, reactive, onMounted } from 'vue';
import api from '@/api';
import ImageUpload from '@/components/ImageUpload.vue';

const categories = ref([]);
const showModal = ref(false);
const editingCategory = ref(null);

const form = reactive({
  name: '',
  slug: '',
  description: '',
  image: '',
  sort_order: 0,
  is_active: true,
});

const loadData = async () => {
  try {
    const res = await api.get('/admin/categories');
    categories.value = res.data.categories || [];
  } catch (error) {
    console.error('Error loading categories:', error);
  }
};

const openModal = (category = null) => {
  editingCategory.value = category;
  if (category) {
    Object.assign(form, {
      name: category.name,
      slug: category.slug,
      description: category.description || '',
      image: category.image || '',
      sort_order: category.sort_order || 0,
      is_active: category.is_active,
    });
  } else {
    Object.assign(form, {
      name: '', slug: '', description: '', image: '', sort_order: 0, is_active: true,
    });
  }
  showModal.value = true;
};

const saveCategory = async () => {
  try {
    if (editingCategory.value) {
      await api.put(`/admin/categories/${editingCategory.value.id}`, form);
    } else {
      await api.post('/admin/categories', form);
    }
    showModal.value = false;
    loadData();
  } catch (error) {
    alert('儲存失敗：' + (error.response?.data?.message || error.message));
  }
};

const deleteCategory = async (category) => {
  if (!confirm(`確定要刪除「${category.name}」嗎？`)) return;
  try {
    await api.delete(`/admin/categories/${category.id}`);
    loadData();
  } catch (error) {
    alert('刪除失敗');
  }
};

onMounted(loadData);
</script>
