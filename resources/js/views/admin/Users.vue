<template>
  <div>
    <h1 class="text-2xl font-bold text-stone-800 mb-6">會員管理</h1>

    <!-- 搜尋 -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
      <input
        v-model="search"
        type="text"
        placeholder="搜尋會員名稱或 Email..."
        class="w-full max-w-md px-4 py-2 border border-stone-300 rounded-lg"
      />
    </div>

    <!-- 會員列表 -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-stone-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">會員</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">角色</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">訂單數</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">消費總額</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase">註冊日期</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-stone-500 uppercase">操作</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-stone-50">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                  <span class="text-amber-700 font-medium">{{ user.name?.charAt(0) || '?' }}</span>
                </div>
                <div>
                  <p class="font-medium text-stone-800">{{ user.name }}</p>
                  <p class="text-sm text-stone-500">{{ user.email }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <span 
                :class="getRoleClass(user.role)"
                class="px-2 py-1 rounded text-xs font-medium"
              >
                {{ getRoleText(user.role) }}
              </span>
            </td>
            <td class="px-6 py-4 text-stone-600">{{ user.orders_count || 0 }}</td>
            <td class="px-6 py-4 text-stone-600">NT$ {{ formatNumber(user.total_spent || 0) }}</td>
            <td class="px-6 py-4 text-stone-500 text-sm">{{ formatDate(user.created_at) }}</td>
            <td class="px-6 py-4 text-right">
              <button @click="viewUser(user)" class="text-amber-600 hover:text-amber-700 mr-3">查看</button>
              <button @click="editRole(user)" class="text-blue-600 hover:text-blue-700">權限</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="filteredUsers.length === 0" class="text-center py-12 text-stone-400">
        沒有找到會員
      </div>
    </div>

    <!-- 會員詳情 Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
        <div class="px-6 py-4 border-b border-stone-200 flex justify-between items-center">
          <h3 class="text-lg font-semibold">會員詳情</h3>
          <button @click="showModal = false" class="text-stone-400 hover:text-stone-600">✕</button>
        </div>

        <div v-if="selectedUser" class="p-6">
          <!-- 基本資訊 -->
          <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center">
              <span class="text-2xl text-amber-700 font-medium">{{ selectedUser.name?.charAt(0) }}</span>
            </div>
            <div>
              <h4 class="text-xl font-semibold text-stone-800">{{ selectedUser.name }}</h4>
              <p class="text-stone-500">{{ selectedUser.email }}</p>
            </div>
          </div>

          <!-- 統計 -->
          <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-stone-50 rounded-lg p-4 text-center">
              <p class="text-2xl font-bold text-stone-800">{{ selectedUser.orders_count || 0 }}</p>
              <p class="text-sm text-stone-500">訂單數</p>
            </div>
            <div class="bg-stone-50 rounded-lg p-4 text-center">
              <p class="text-2xl font-bold text-stone-800">NT$ {{ formatNumber(selectedUser.total_spent || 0) }}</p>
              <p class="text-sm text-stone-500">消費總額</p>
            </div>
            <div class="bg-stone-50 rounded-lg p-4 text-center">
              <p class="text-2xl font-bold text-stone-800">{{ formatDate(selectedUser.created_at, true) }}</p>
              <p class="text-sm text-stone-500">註冊日期</p>
            </div>
          </div>

          <!-- 最近訂單 -->
          <h4 class="font-medium text-stone-800 mb-3">最近訂單</h4>
          <div v-if="userOrders.length > 0" class="space-y-2">
            <div v-for="order in userOrders" :key="order.id" class="flex justify-between items-center p-3 bg-stone-50 rounded-lg">
              <div>
                <p class="font-medium text-stone-800">{{ order.order_number }}</p>
                <p class="text-sm text-stone-500">{{ formatDate(order.created_at) }}</p>
              </div>
              <div class="text-right">
                <p class="font-medium">NT$ {{ formatNumber(order.total) }}</p>
                <span :class="getStatusClass(order.status)" class="text-xs px-2 py-1 rounded">
                  {{ getStatusText(order.status) }}
                </span>
              </div>
            </div>
          </div>
          <p v-else class="text-stone-400 text-center py-4">尚無訂單</p>
        </div>
      </div>
    </div>

    <!-- 權限編輯 Modal -->
    <div v-if="showRoleModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-md m-4">
        <div class="px-6 py-4 border-b border-stone-200">
          <h3 class="text-lg font-semibold">編輯會員權限</h3>
        </div>
        <div class="p-6">
          <p class="mb-4">會員：<strong>{{ editingUser?.name }}</strong></p>
          <label class="block text-sm font-medium text-stone-700 mb-2">角色</label>
          <select v-model="newRole" class="w-full px-4 py-2 border rounded-lg mb-4">
            <option value="user">一般會員</option>
            <option value="manager">管理員</option>
            <option value="admin">超級管理員</option>
          </select>
          <div class="flex justify-end gap-3">
            <button @click="showRoleModal = false" class="px-4 py-2 border rounded-lg">取消</button>
            <button @click="saveRole" class="px-4 py-2 bg-amber-600 text-white rounded-lg">儲存</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '@/api';

const users = ref([]);
const search = ref('');
const showModal = ref(false);
const showRoleModal = ref(false);
const selectedUser = ref(null);
const editingUser = ref(null);
const userOrders = ref([]);
const newRole = ref('user');

const filteredUsers = computed(() => {
  if (!search.value) return users.value;
  const s = search.value.toLowerCase();
  return users.value.filter(u => 
    u.name?.toLowerCase().includes(s) || u.email?.toLowerCase().includes(s)
  );
});

const formatNumber = (num) => (num || 0).toLocaleString();

const formatDate = (date, short = false) => {
  if (short) return new Date(date).toLocaleDateString('zh-TW');
  return new Date(date).toLocaleString('zh-TW');
};

const getRoleClass = (role) => ({
  admin: 'bg-red-100 text-red-700',
  manager: 'bg-blue-100 text-blue-700',
  user: 'bg-gray-100 text-gray-700',
}[role] || 'bg-gray-100 text-gray-700');

const getRoleText = (role) => ({
  admin: '超級管理員',
  manager: '管理員',
  user: '一般會員',
}[role] || '一般會員');

const getStatusClass = (status) => ({
  pending: 'bg-yellow-100 text-yellow-700',
  processing: 'bg-blue-100 text-blue-700',
  shipped: 'bg-purple-100 text-purple-700',
  completed: 'bg-green-100 text-green-700',
  cancelled: 'bg-red-100 text-red-700',
}[status] || 'bg-gray-100 text-gray-700');

const getStatusText = (status) => ({
  pending: '待處理',
  processing: '處理中',
  shipped: '已出貨',
  completed: '已完成',
  cancelled: '已取消',
}[status] || status);

const loadData = async () => {
  try {
    const res = await api.get('/admin/users');
    users.value = res.data.users?.data || res.data.users || [];
  } catch (error) {
    console.error('Error loading users:', error);
  }
};

const viewUser = async (user) => {
  selectedUser.value = user;
  try {
    const res = await api.get(`/admin/users/${user.id}/orders`);
    userOrders.value = res.data.orders || [];
  } catch (error) {
    userOrders.value = [];
  }
  showModal.value = true;
};

const editRole = (user) => {
  editingUser.value = user;
  newRole.value = user.role || 'user';
  showRoleModal.value = true;
};

const saveRole = async () => {
  try {
    await api.put(`/admin/users/${editingUser.value.id}`, { role: newRole.value });
    editingUser.value.role = newRole.value;
    showRoleModal.value = false;
  } catch (error) {
    alert('更新失敗');
  }
};

onMounted(loadData);
</script>
