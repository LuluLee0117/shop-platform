<template>
  <div class="relative">
    <input
      type="file"
      :id="inputId"
      :accept="accept"
      @change="handleFileChange"
      class="hidden"
    />
    
    <!-- 預覽區域 -->
    <div 
      v-if="previewUrl"
      class="relative group"
    >
      <img 
        :src="previewUrl" 
        :alt="alt"
        :class="previewClass"
        class="object-cover rounded-lg border"
        @error="handleImageError"
      />
      <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center gap-2">
        <button 
          type="button"
          @click="triggerUpload"
          class="px-3 py-1 bg-white text-stone-700 rounded text-sm hover:bg-stone-100"
        >
          更換
        </button>
        <button 
          type="button"
          @click="removeImage"
          class="px-3 py-1 bg-red-500 text-white rounded text-sm hover:bg-red-600"
        >
          移除
        </button>
      </div>
    </div>

    <!-- 上傳按鈕 -->
    <div 
      v-else
      @click="triggerUpload"
      :class="uploadClass"
      class="border-2 border-dashed border-stone-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-amber-500 hover:bg-amber-50 transition-colors"
    >
      <svg class="w-8 h-8 text-stone-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
      </svg>
      <span class="text-sm text-stone-500">點擊上傳圖片</span>
      <span class="text-xs text-stone-400 mt-1">{{ hint }}</span>
    </div>

    <!-- 上傳中 -->
    <div 
      v-if="uploading"
      class="absolute inset-0 bg-white/80 rounded-lg flex items-center justify-center"
    >
      <div class="flex items-center gap-2 text-amber-600">
        <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span class="text-sm">上傳中...</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import api from '@/api';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  uploadUrl: {
    type: String,
    required: true,
  },
  accept: {
    type: String,
    default: 'image/jpeg,image/png,image/gif,image/webp',
  },
  hint: {
    type: String,
    default: 'JPG, PNG, GIF, WebP (最大 5MB)',
  },
  alt: {
    type: String,
    default: '圖片預覽',
  },
  previewClass: {
    type: String,
    default: 'w-full h-48',
  },
  uploadClass: {
    type: String,
    default: 'w-full h-48',
  },
});

const emit = defineEmits(['update:modelValue']);

const inputId = `upload-${Math.random().toString(36).substr(2, 9)}`;
const uploading = ref(false);

// 處理預覽 URL，確保相對路徑能正確顯示
const previewUrl = computed(() => {
  const value = props.modelValue;
  if (!value) return '';
  // 如果已經是完整 URL 或以 / 開頭的相對路徑，直接使用
  if (value.startsWith('http') || value.startsWith('/')) {
    return value;
  }
  return value;
});

const triggerUpload = () => {
  document.getElementById(inputId).click();
};

const handleFileChange = async (event) => {
  const file = event.target.files[0];
  if (!file) return;

  // 檢查檔案大小 (5MB)
  if (file.size > 5 * 1024 * 1024) {
    alert('檔案大小不能超過 5MB');
    return;
  }

  uploading.value = true;

  try {
    const formData = new FormData();
    formData.append('image', file);

    const response = await api.post(props.uploadUrl, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });

    emit('update:modelValue', response.data.path);
  } catch (error) {
    console.error('Upload error:', error);
    alert('上傳失敗：' + (error.response?.data?.message || error.message));
  } finally {
    uploading.value = false;
    event.target.value = '';
  }
};

const removeImage = () => {
  emit('update:modelValue', '');
};

const handleImageError = (e) => {
  console.error('Image load error:', props.modelValue);
  // 顯示載入失敗的佔位圖
  e.target.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"%3E%3Crect width="100" height="100" fill="%23f5f5f4"/%3E%3Ctext x="50" y="55" text-anchor="middle" fill="%23a8a29e" font-size="12"%3E載入失敗%3C/text%3E%3C/svg%3E';
};
</script>
