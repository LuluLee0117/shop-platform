<template>
  <div>
    <h1 class="text-2xl font-bold text-stone-800 mb-6">訂單管理</h1>

    <!-- 篩選 -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
      <div class="flex flex-wrap gap-4">
        <input
          v-model="search"
          type="text"
          placeholder="搜尋訂單編號..."
          class="flex-1 min-w-[200px] px-4 py-2 border border-stone-300 rounded-lg"
        />
        <select v-model="filterStatus" class="px-4 py-2 border border-stone-300 rounded-lg">
          <option value="">全部狀態</option>
          <option value="pending">待處理</option>
          <option value="processing">處理中</option>
          <option value="shipped">已出貨</option>
          <option value="completed">已完成</option>
          <option value="cancelled">已取消</option>
        </select>
      </div>
    </div>

    <!-- 訂單列表 -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-stone-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">訂單編號</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">顧客</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">金額</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">狀態</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">日期</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-stone-500 uppercase">操作</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-stone-50">
            <td class="px-6 py-4 font-medium text-stone-800">{{ order.order_number }}</td>
            <td class="px-6 py-4">
              <p class="text-stone-800">{{ order.shipping_name }}</p>
              <p class="text-sm text-stone-500">{{ order.shipping_phone }}</p>
            </td>
            <td class="px-6 py-4 font-medium text-stone-800">NT$ {{ formatNumber(order.total) }}</td>
            <td class="px-6 py-4">
              <select 
                :value="order.status"
                @change="updateStatus(order, $event.target.value)"
                :class="getStatusClass(order.status)"
                class="px-3 py-1 rounded-full text-xs font-medium border-0 cursor-pointer"
              >
                <option value="pending">待處理</option>
                <option value="processing">處理中</option>
                <option value="shipped">已出貨</option>
                <option value="completed">已完成</option>
                <option value="cancelled">已取消</option>
              </select>
            </td>
            <td class="px-6 py-4 text-stone-500 text-sm">{{ formatDate(order.created_at) }}</td>
            <td class="px-6 py-4 text-right">
              <button @click="viewOrder(order)" class="text-amber-600 hover:text-amber-700">查看詳情</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="filteredOrders.length === 0" class="text-center py-12 text-stone-400">
        沒有找到訂單
      </div>
    </div>

    <!-- 訂單詳情 Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto m-4">
        <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
          <h3 class="text-lg font-semibold">訂單詳情 - {{ selectedOrder?.order_number }}</h3>
          <button @click="showModal = false" class="text-stone-400 hover:text-stone-600">✕</button>
        </div>

        <div v-if="selectedOrder" class="p-6">
          <!-- 訂單資訊 -->
          <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
              <h4 class="font-medium text-stone-800 mb-3">收件資訊</h4>
              <div class="space-y-2 text-sm">
                <p><span class="text-stone-500">姓名：</span>{{ selectedOrder.shipping_name }}</p>
                <p><span class="text-stone-500">電話：</span>{{ selectedOrder.shipping_phone }}</p>
                <p><span class="text-stone-500">地址：</span>{{ selectedOrder.shipping_address }}</p>
              </div>
            </div>
            <div>
              <h4 class="font-medium text-stone-800 mb-3">訂單資訊</h4>
              <div class="space-y-2 text-sm">
                <p><span class="text-stone-500">下單時間：</span>{{ formatDate(selectedOrder.created_at) }}</p>
                <p><span class="text-stone-500">付款方式：</span>{{ selectedOrder.payment_method || '貨到付款' }}</p>
                <p><span class="text-stone-500">備註：</span>{{ selectedOrder.notes || '無' }}</p>
              </div>
            </div>
          </div>

          <!-- 商品列表 -->
          <h4 class="font-medium text-stone-800 mb-3">訂購商品</h4>
          <div class="border rounded-lg overflow-hidden mb-6">
            <table class="w-full">
              <thead class="bg-stone-50">
                <tr>
                  <th class="px-4 py-2 text-left text-xs text-stone-500">商品</th>
                  <th class="px-4 py-2 text-center text-xs text-stone-500">單價</th>
                  <th class="px-4 py-2 text-center text-xs text-stone-500">數量</th>
                  <th class="px-4 py-2 text-right text-xs text-stone-500">小計</th>
                </tr>
              </thead>
              <tbody class="divide-y">
                <tr v-for="item in selectedOrder.items" :key="item.id">
                  <td class="px-4 py-3">{{ item.product?.name || item.product_name }}</td>
                  <td class="px-4 py-3 text-center">NT$ {{ formatNumber(item.price) }}</td>
                  <td class="px-4 py-3 text-center">{{ item.quantity }}</td>
                  <td class="px-4 py-3 text-right">NT$ {{ formatNumber(item.price * item.quantity) }}</td>
                </tr>
              </tbody>
              <tfoot class="bg-stone-50">
                <tr>
                  <td colspan="3" class="px-4 py-3 text-right font-medium">運費：</td>
                  <td class="px-4 py-3 text-right">NT$ {{ formatNumber(selectedOrder.shipping_fee || 0) }}</td>
                </tr>
                <tr>
                  <td colspan="3" class="px-4 py-3 text-right font-medium">總計：</td>
                  <td class="px-4 py-3 text-right font-bold text-amber-600">NT$ {{ formatNumber(selectedOrder.total) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>

          <!-- 管理員備註 -->
          <div class="mb-6">
            <h4 class="font-medium text-stone-800 mb-2">管理員備註</h4>
            <textarea 
              v-model="adminNote" 
              rows="3" 
              class="w-full px-4 py-2 border rounded-lg"
              placeholder="輸入備註..."
            ></textarea>
            <button 
              @click="saveNote"
              class="mt-2 px-4 py-2 bg-stone-600 text-white rounded-lg hover:bg-stone-700 text-sm"
            >
              儲存備註
            </button>
          </div>

          <!-- 出貨資訊 -->
          <div>
            <h4 class="font-medium text-stone-800 mb-2">出貨資訊</h4>
            <div class="flex gap-4">
              <input 
                v-model="trackingNumber" 
                type="text" 
                placeholder="輸入物流單號..."
                class="flex-1 px-4 py-2 border rounded-lg"
              />
              <button 
                @click="saveTracking"
                class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700"
              >
                更新物流
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '@/api';

const orders = ref([]);
const search = ref('');
const filterStatus = ref('');
const showModal = ref(false);
const selectedOrder = ref(null);
const adminNote = ref('');
const trackingNumber = ref('');

const filteredOrders = computed(() => {
  return orders.value.filter(o => {
    const matchSearch = !search.value || o.order_number.toLowerCase().includes(search.value.toLowerCase());
    const matchStatus = !filterStatus.value || o.status === filterStatus.value;
    return matchSearch && matchStatus;
  });
});

const formatNumber = (num) => (num || 0).toLocaleString();

const formatDate = (date) => {
  return new Date(date).toLocaleString('zh-TW');
};

const getStatusClass = (status) => {
  const classes = {
    pending: 'bg-yellow-100 text-yellow-700',
    processing: 'bg-blue-100 text-blue-700',
    shipped: 'bg-purple-100 text-purple-700',
    completed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const loadData = async () => {
  try {
    const res = await api.get('/admin/orders');
    orders.value = res.data.orders?.data || res.data.orders || [];
  } catch (error) {
    console.error('Error loading orders:', error);
  }
};

const updateStatus = async (order, newStatus) => {
  try {
    const response = await api.put(`/admin/orders/${order.id}/status`, { status: newStatus });
    if (response.data.success) {
      order.status = newStatus;
      alert(response.data.message || '訂單狀態已更新');
    } else {
      alert(response.data.message || '更新失敗');
      // 恢復原來的狀態
      await loadData();
    }
  } catch (error) {
    console.error('Update status error:', error);
    alert('更新失敗：' + (error.response?.data?.message || error.message));
    // 恢復原來的狀態
    await loadData();
  }
};

const viewOrder = async (order) => {
  try {
    const res = await api.get(`/admin/orders/${order.id}`);
    selectedOrder.value = res.data.order;
    adminNote.value = selectedOrder.value.admin_note || '';
    trackingNumber.value = selectedOrder.value.tracking_number || '';
    showModal.value = true;
  } catch (error) {
    console.error('Error loading order:', error);
  }
};

const saveNote = async () => {
  try {
    await api.put(`/admin/orders/${selectedOrder.value.id}/note`, { admin_note: adminNote.value });
    alert('備註已儲存');
  } catch (error) {
    alert('儲存失敗');
  }
};

const saveTracking = async () => {
  try {
    await api.put(`/admin/orders/${selectedOrder.value.id}/shipping`, { tracking_number: trackingNumber.value });
    alert('物流單號已更新');
  } catch (error) {
    alert('更新失敗');
  }
};

onMounted(loadData);
</script>
