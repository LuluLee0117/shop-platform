<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-stone-800 via-stone-900 to-amber-950">
    <!-- 背景裝飾 -->
    <div class="absolute inset-0 opacity-5">
      <div class="absolute top-10 left-10 w-32 h-32 border border-amber-400"></div>
      <div class="absolute bottom-10 right-10 w-32 h-32 border border-amber-400"></div>
    </div>

    <div class="relative w-full max-w-md px-6">
      <!-- Logo -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-amber-400 mb-2" style="font-family: 'Noto Serif TC', serif;">
          OOOOO行
        </h1>
        <p class="text-stone-400 tracking-widest">後台管理系統</p>
      </div>

      <!-- 登入卡片 -->
      <div class="bg-white rounded-lg shadow-2xl p-8">
        <h2 class="text-2xl font-semibold text-stone-800 mb-6 text-center">管理員登入</h2>

        <!-- 錯誤訊息 -->
        <div v-if="error" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
          {{ error }}
        </div>

        <form @submit.prevent="handleLogin">
          <!-- Email -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-stone-700 mb-2">電子郵件</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors"
              placeholder="admin@example.com"
            />
          </div>

          <!-- 密碼 -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-stone-700 mb-2">密碼</label>
            <input
              v-model="form.password"
              type="password"
              required
              class="w-full px-4 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors"
              placeholder="••••••••"
            />
          </div>

          <!-- 登入按鈕 -->
          <button
            type="submit"
            :disabled="loading"
            class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading">登入中...</span>
            <span v-else>登入</span>
          </button>
        </form>

      </div>

      <!-- 返回前台 -->
      <div class="text-center mt-6">
        <router-link to="/" class="text-stone-400 hover:text-amber-400 text-sm transition-colors">
          ← 返回前台首頁
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = reactive({
  email: '',
  password: '',
});

const loading = ref(false);
const error = ref('');

const handleLogin = async () => {
  loading.value = true;
  error.value = '';

  try {
    const result = await authStore.login({ email: form.email, password: form.password });
    
    if (!result.success) {
      error.value = '登入失敗，請檢查帳號密碼';
      return;
    }
    
    // 檢查是否為管理員
    if (authStore.user?.role === 'admin' || authStore.user?.role === 'manager') {
      router.push('/admin');
    } else {
      error.value = '您沒有後台管理權限';
      await authStore.logout();
    }
  } catch (err) {
    error.value = err.response?.data?.message || '登入失敗，請檢查帳號密碼';
  } finally {
    loading.value = false;
  }
};
</script>
