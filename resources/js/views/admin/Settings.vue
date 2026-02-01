<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-stone-800">網站設定</h1>
      <button 
        @click="saveSettings"
        :disabled="saving"
        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg transition-colors disabled:opacity-50"
      >
        {{ saving ? '儲存中...' : '儲存設定' }}
      </button>
    </div>

    <!-- 公告設定 -->
    <div class="bg-white rounded-lg shadow mb-6">
      <div class="px-6 py-4 border-b border-stone-200">
        <h2 class="text-lg font-semibold text-stone-800">📢 公告設定</h2>
      </div>
      <div class="p-6 space-y-4">
        <div class="flex items-center gap-3">
          <input type="checkbox" v-model="form.announcement_enabled" id="announcement_enabled" class="rounded" />
          <label for="announcement_enabled" class="text-stone-700">顯示頂部公告欄</label>
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">公告文字</label>
          <input 
            v-model="form.announcement_text" 
            type="text" 
            class="w-full px-4 py-2 border rounded-lg" 
            placeholder="例如：🎁 全館消費滿 $2000 免運費 🎁"
          />
        </div>
      </div>
    </div>

    <!-- 運費設定 -->
    <div class="bg-white rounded-lg shadow mb-6">
      <div class="px-6 py-4 border-b border-stone-200">
        <h2 class="text-lg font-semibold text-stone-800">🚚 運費設定</h2>
      </div>
      <div class="p-6 grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">免運門檻 (NT$)</label>
          <input v-model.number="form.free_shipping_threshold" type="number" class="w-full px-4 py-2 border rounded-lg" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">運費 (NT$)</label>
          <input v-model.number="form.shipping_fee" type="number" class="w-full px-4 py-2 border rounded-lg" />
        </div>
      </div>
    </div>

    <!-- 網站基本設定 -->
    <div class="bg-white rounded-lg shadow mb-6">
      <div class="px-6 py-4 border-b border-stone-200">
        <h2 class="text-lg font-semibold text-stone-800">🏪 網站資訊</h2>
      </div>
      <div class="p-6 grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">網站名稱</label>
          <input v-model="form.site_name" type="text" class="w-full px-4 py-2 border rounded-lg" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">網站標語</label>
          <input v-model="form.site_slogan" type="text" class="w-full px-4 py-2 border rounded-lg" />
        </div>
      </div>
    </div>

    <!-- 聯絡資訊 -->
    <div class="bg-white rounded-lg shadow mb-6">
      <div class="px-6 py-4 border-b border-stone-200">
        <h2 class="text-lg font-semibold text-stone-800">📞 聯絡資訊</h2>
      </div>
      <div class="p-6 grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">聯絡電話</label>
          <input v-model="form.contact_phone" type="text" class="w-full px-4 py-2 border rounded-lg" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">聯絡信箱</label>
          <input v-model="form.contact_email" type="email" class="w-full px-4 py-2 border rounded-lg" />
        </div>
        <div class="col-span-2">
          <label class="block text-sm font-medium text-stone-700 mb-1">地址</label>
          <input v-model="form.contact_address" type="text" class="w-full px-4 py-2 border rounded-lg" />
        </div>
      </div>
    </div>

    <!-- 營業時間 -->
    <div class="bg-white rounded-lg shadow">
      <div class="px-6 py-4 border-b border-stone-200">
        <h2 class="text-lg font-semibold text-stone-800">⏰ 營業時間</h2>
      </div>
      <div class="p-6 grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">週一至週五</label>
          <input v-model="form.business_hours_monday_friday" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="09:00 - 19:00" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">週六</label>
          <input v-model="form.business_hours_saturday" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="09:00 - 18:00" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">週日</label>
          <input v-model="form.business_hours_sunday" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="10:00 - 17:00" />
        </div>
        <div>
          <label class="block text-sm font-medium text-stone-700 mb-1">線上客服</label>
          <input v-model="form.customer_service_hours" type="text" class="w-full px-4 py-2 border rounded-lg" placeholder="24H" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import api from '@/api';

const saving = ref(false);

const form = reactive({
  announcement_text: '',
  announcement_enabled: true,
  free_shipping_threshold: 2000,
  shipping_fee: 100,
  site_name: '',
  site_slogan: '',
  contact_phone: '',
  contact_email: '',
  contact_address: '',
  business_hours_monday_friday: '',
  business_hours_saturday: '',
  business_hours_sunday: '',
  customer_service_hours: '',
});

const loadSettings = async () => {
  try {
    const response = await api.get('/settings');
    const data = response.data;
    
    // 公告
    form.announcement_text = data.announcement?.announcement_text || '';
    form.announcement_enabled = data.announcement?.announcement_enabled === 'true';
    
    // 運費
    form.free_shipping_threshold = parseInt(data.shipping?.free_shipping_threshold) || 2000;
    form.shipping_fee = parseInt(data.shipping?.shipping_fee) || 100;
    
    // 網站
    form.site_name = data.general?.site_name || '';
    form.site_slogan = data.general?.site_slogan || '';
    
    // 聯絡
    form.contact_phone = data.contact?.contact_phone || '';
    form.contact_email = data.contact?.contact_email || '';
    form.contact_address = data.contact?.contact_address || '';
    
    // 營業時間
    form.business_hours_monday_friday = data.hours?.business_hours_monday_friday || '';
    form.business_hours_saturday = data.hours?.business_hours_saturday || '';
    form.business_hours_sunday = data.hours?.business_hours_sunday || '';
    form.customer_service_hours = data.hours?.customer_service_hours || '';
  } catch (error) {
    console.error('Error loading settings:', error);
  }
};

const saveSettings = async () => {
  saving.value = true;
  try {
    await api.put('/admin/settings', {
      settings: [
        { key: 'announcement_text', value: form.announcement_text, type: 'text', group: 'announcement' },
        { key: 'announcement_enabled', value: form.announcement_enabled ? 'true' : 'false', type: 'boolean', group: 'announcement' },
        { key: 'free_shipping_threshold', value: String(form.free_shipping_threshold), type: 'number', group: 'shipping' },
        { key: 'shipping_fee', value: String(form.shipping_fee), type: 'number', group: 'shipping' },
        { key: 'site_name', value: form.site_name, type: 'text', group: 'general' },
        { key: 'site_slogan', value: form.site_slogan, type: 'text', group: 'general' },
        { key: 'contact_phone', value: form.contact_phone, type: 'text', group: 'contact' },
        { key: 'contact_email', value: form.contact_email, type: 'text', group: 'contact' },
        { key: 'contact_address', value: form.contact_address, type: 'text', group: 'contact' },
        { key: 'business_hours_monday_friday', value: form.business_hours_monday_friday, type: 'text', group: 'hours' },
        { key: 'business_hours_saturday', value: form.business_hours_saturday, type: 'text', group: 'hours' },
        { key: 'business_hours_sunday', value: form.business_hours_sunday, type: 'text', group: 'hours' },
        { key: 'customer_service_hours', value: form.customer_service_hours, type: 'text', group: 'hours' },
      ]
    });
    alert('設定已儲存！');
  } catch (error) {
    console.error('Error saving settings:', error);
    alert('儲存失敗：' + (error.response?.data?.message || error.message));
  } finally {
    saving.value = false;
  }
};

onMounted(loadSettings);
</script>
