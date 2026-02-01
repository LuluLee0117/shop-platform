import { defineStore } from 'pinia';
import api from '@/api';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
  }),

  getters: {
    isLoggedIn: (state) => !!state.token,
  },

  actions: {
    async register(userData) {
      try {
        const response = await api.post('/register', userData);
        this.setAuth(response.data);
        return { success: true };
      } catch (error) {
        return {
          success: false,
          errors: error.response?.data?.errors || { general: ['註冊失敗'] },
        };
      }
    },

    async login(credentials) {
      try {
        const response = await api.post('/login', credentials);
        this.setAuth(response.data);
        return { success: true };
      } catch (error) {
        return {
          success: false,
          errors: error.response?.data?.errors || { general: ['登入失敗'] },
        };
      }
    },

    async logout() {
      try {
        await api.post('/logout');
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        this.clearAuth();
      }
    },

    async fetchUser() {
      try {
        const response = await api.get('/user');
        this.user = response.data.user;
        localStorage.setItem('user', JSON.stringify(this.user));
      } catch (error) {
        this.clearAuth();
      }
    },

    setAuth(data) {
      this.user = data.user;
      this.token = data.token;
      localStorage.setItem('user', JSON.stringify(data.user));
      localStorage.setItem('token', data.token);
    },

    clearAuth() {
      this.user = null;
      this.token = null;
      localStorage.removeItem('user');
      localStorage.removeItem('token');
    },
  },
});
