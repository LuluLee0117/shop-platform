import { defineStore } from 'pinia';
import api from '@/api';

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    loading: false,
  }),

  getters: {
    itemsCount: (state) => state.items.reduce((sum, item) => sum + item.quantity, 0),
    total: (state) => state.items.reduce((sum, item) => {
      const price = item.product.sale_price || item.product.price;
      return sum + (price * item.quantity);
    }, 0),
  },

  actions: {
    async fetchCart() {
      this.loading = true;
      try {
        const response = await api.get('/cart');
        this.items = response.data.cart_items;
      } catch (error) {
        console.error('Fetch cart error:', error);
      } finally {
        this.loading = false;
      }
    },

    async addToCart(productId, quantity = 1) {
      try {
        const response = await api.post('/cart', { product_id: productId, quantity });
        await this.fetchCart();
        return { success: true, message: response.data.message };
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || '加入購物車失敗',
        };
      }
    },

    async updateQuantity(cartItemId, quantity) {
      try {
        await api.put(`/cart/${cartItemId}`, { quantity });
        await this.fetchCart();
        return { success: true };
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || '更新數量失敗',
        };
      }
    },

    async removeItem(cartItemId) {
      try {
        await api.delete(`/cart/${cartItemId}`);
        await this.fetchCart();
        return { success: true };
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || '移除商品失敗',
        };
      }
    },

    async clearCart() {
      try {
        await api.delete('/cart');
        this.items = [];
        return { success: true };
      } catch (error) {
        return {
          success: false,
          message: error.response?.data?.message || '清空購物車失敗',
        };
      }
    },

    // 本地購物車（未登入時使用）
    addToLocalCart(product, quantity = 1) {
      const existingItem = this.items.find(item => item.product_id === product.id);
      if (existingItem) {
        existingItem.quantity += quantity;
      } else {
        this.items.push({
          id: Date.now(),
          product_id: product.id,
          product: product,
          quantity: quantity,
        });
      }
    },
  },
});
