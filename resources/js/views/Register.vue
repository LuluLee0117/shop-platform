<template>
  <div class="min-h-screen bg-gradient-to-br from-stone-100 to-amber-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-br from-amber-800 to-amber-600 rounded-full flex items-center justify-center mx-auto shadow-lg mb-4">
          <span class="text-3xl">🏮</span>
        </div>
        <h1 class="text-3xl font-bold text-stone-800">加入會員</h1>
        <p class="text-stone-500 mt-2">建立您的OOOOO行帳號，享受專屬優惠</p>
      </div>

      <div class="bg-white rounded-2xl shadow-xl p-8 border border-amber-100">
        <form @submit.prevent="handleRegister" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">姓名</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-3 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all bg-stone-50 focus:bg-white"
              placeholder="您的姓名"
            />
            <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">電子郵件</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all bg-stone-50 focus:bg-white"
              placeholder="your@email.com"
            />
            <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">密碼</label>
            <input
              v-model="form.password"
              type="password"
              required
              class="w-full px-4 py-3 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all bg-stone-50 focus:bg-white"
              placeholder="至少 8 個字元"
            />
            <p v-if="errors.password" class="text-red-500 text-sm mt-1">{{ errors.password[0] }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">確認密碼</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              required
              class="w-full px-4 py-3 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all bg-stone-50 focus:bg-white"
              placeholder="再次輸入密碼"
            />
          </div>

          <div class="flex items-start">
            <input type="checkbox" required class="rounded border-stone-300 text-amber-600 focus:ring-amber-500 mt-1 mr-2" />
            <span class="text-sm text-stone-600">
              我已閱讀並同意
              <a href="#" class="text-amber-700 hover:text-amber-800 font-medium">服務條款</a>
              與
              <a href="#" class="text-amber-700 hover:text-amber-800 font-medium">隱私權政策</a>
            </span>
          </div>

          <p v-if="errors.general" class="text-red-500 text-sm bg-red-50 p-3 rounded-lg">{{ errors.general[0] }}</p>

          <button
            type="submit"
            :disabled="loading"
            class="w-full btn-primary text-white py-3.5 rounded-xl font-semibold disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
          >
            <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ loading ? '註冊中...' : '立即註冊' }}
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-stone-500">
            已經有帳號？
            <router-link to="/login" class="text-amber-700 hover:text-amber-800 font-semibold">
              立即登入
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});
const errors = ref({});
const loading = ref(false);

const handleRegister = async () => {
  loading.value = true;
  errors.value = {};

  const result = await authStore.register(form.value);

  if (result.success) {
    router.push('/');
  } else {
    errors.value = result.errors;
  }

  loading.value = false;
};
</script>
