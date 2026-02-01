<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-stone-800">幻燈片管理</h1>
      <button 
        @click="openModal()"
        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition-colors"
      >
        + 新增幻燈片
      </button>
    </div>

    <!-- 幻燈片列表 -->
    <div class="grid gap-4">
      <div 
        v-for="slide in slides" 
        :key="slide.id"
        class="bg-white rounded-lg shadow overflow-hidden"
      >
        <div class="flex">
          <!-- 預覽圖 -->
          <div class="w-48 h-32 bg-stone-200 flex-shrink-0">
            <img 
              v-if="slide.image"
              :src="slide.image" 
              :alt="slide.title"
              class="w-full h-full object-cover"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-stone-400">
              無圖片
            </div>
          </div>

          <!-- 內容 -->
          <div class="flex-1 p-4">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="font-semibold text-stone-800">{{ slide.title || '(無標題)' }}</h3>
                <p class="text-sm text-stone-500">{{ slide.subtitle }}</p>
                <p class="text-sm text-stone-400 mt-1">{{ slide.description }}</p>
              </div>
              <div class="flex items-center gap-2">
                <span 
                  :class="slide.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                  class="px-2 py-1 rounded text-xs"
                >
                  {{ slide.is_active ? '啟用' : '停用' }}
                </span>
                <span class="text-stone-400 text-sm">排序: {{ slide.sort_order }}</span>
              </div>
            </div>
            
            <div class="flex items-center gap-4 mt-4">
              <button @click="openModal(slide)" class="text-amber-600 hover:text-amber-700 text-sm">編輯</button>
              <button @click="toggleActive(slide)" class="text-blue-600 hover:text-blue-700 text-sm">
                {{ slide.is_active ? '停用' : '啟用' }}
              </button>
              <button @click="deleteSlide(slide)" class="text-red-600 hover:text-red-700 text-sm">刪除</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="slides.length === 0" class="bg-white rounded-lg shadow p-12 text-center text-stone-400">
      尚無幻燈片，點擊上方按鈕新增
    </div>

    <!-- 新增/編輯 Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
        <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
          <h3 class="text-lg font-semibold">{{ editingSlide ? '編輯幻燈片' : '新增幻燈片' }}</h3>
          <button @click="showModal = false" class="text-stone-400 hover:text-stone-600">✕</button>
        </div>

        <form @submit.prevent="saveSlide" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">標題</label>
              <input v-model="form.title" type="text" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">副標題</label>
              <input v-model="form.subtitle" type="text" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div class="col-span-2">
              <label class="block text-sm font-medium text-stone-700 mb-1">描述</label>
              <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 border rounded-lg"></textarea>
            </div>

            <div class="col-span-2">
              <label class="block text-sm font-medium text-stone-700 mb-2">幻燈片圖片 *</label>
              <ImageUpload 
                v-model="form.image"
                upload-url="/admin/upload/slide"
                hint="建議尺寸 1920 x 1080 像素"
                preview-class="w-full h-48"
                upload-class="w-full h-48"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">連結網址</label>
              <input v-model="form.link" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="/products" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">按鈕文字</label>
              <input v-model="form.button_text" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="立即選購" />
            </div>

            <div>
              <label class="block text-sm font-medium text-stone-700 mb-1">排序</label>
              <input v-model="form.sort_order" type="number" class="w-full px-4 py-2 border rounded-lg" />
            </div>

            <div class="flex items-center">
              <label class="flex items-center gap-2">
                <input v-model="form.is_active" type="checkbox" class="rounded" />
                <span class="text-sm text-stone-700">啟用幻燈片</span>
              </label>
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-4 border-t">
            <button type="button" @click="showModal = false" class="px-4 py-2 border rounded-lg hover:bg-stone-50">取消</button>
            <button type="submit" :disabled="!form.image" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 disabled:opacity-50">儲存</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import ImageUpload from '@/components/ImageUpload.vue';
import api from '@/api';

const slides = ref([]);
const showModal = ref(false);
const editingSlide = ref(null);

const form = reactive({
  title: '',
  subtitle: '',
  description: '',
  image: '',
  link: '',
  button_text: '',
  sort_order: 0,
  is_active: true,
});

const loadData = async () => {
  try {
    const res = await api.get('/admin/slides');
    slides.value = res.data.slides || [];
  } catch (error) {
    console.error('Error loading slides:', error);
  }
};

const openModal = (slide = null) => {
  editingSlide.value = slide;
  if (slide) {
    Object.assign(form, {
      title: slide.title || '',
      subtitle: slide.subtitle || '',
      description: slide.description || '',
      image: slide.image || '',
      link: slide.link || '',
      button_text: slide.button_text || '',
      sort_order: slide.sort_order || 0,
      is_active: slide.is_active,
    });
  } else {
    Object.assign(form, {
      title: '', subtitle: '', description: '', image: '',
      link: '', button_text: '', sort_order: slides.value.length + 1, is_active: true,
    });
  }
  showModal.value = true;
};

const saveSlide = async () => {
  try {
    if (editingSlide.value) {
      await api.put(`/admin/slides/${editingSlide.value.id}`, form);
    } else {
      await api.post('/admin/slides', form);
    }
    showModal.value = false;
    loadData();
  } catch (error) {
    alert('儲存失敗：' + (error.response?.data?.message || error.message));
  }
};

const toggleActive = async (slide) => {
  try {
    await api.post(`/admin/slides/${slide.id}/toggle`);
    slide.is_active = !slide.is_active;
  } catch (error) {
    console.error('Error toggling slide:', error);
  }
};

const deleteSlide = async (slide) => {
  if (!confirm('確定要刪除這張幻燈片嗎？')) return;
  try {
    await api.delete(`/admin/slides/${slide.id}`);
    loadData();
  } catch (error) {
    alert('刪除失敗');
  }
};

onMounted(loadData);
</script>
