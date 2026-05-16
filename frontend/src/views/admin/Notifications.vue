<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Notification Settings</h1>
      <p class="text-sm text-gray-500 mt-1">Manage push notification & WhatsApp message templates</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Templates -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <h3 class="font-semibold text-gray-800 border-b pb-3">📢 Notification Templates</h3>
        <p class="text-xs text-gray-500">Use <code class="bg-gray-100 px-1 rounded">{order_id}</code>, <code class="bg-gray-100 px-1 rounded">{time}</code>, <code class="bg-gray-100 px-1 rounded">{code}</code>, <code class="bg-gray-100 px-1 rounded">{discount}</code> as variables.</p>

        <div v-for="[key, label] in Object.entries(templateLabels)" :key="key" class="space-y-2 border border-gray-200 rounded-xl p-4">
          <div class="flex items-center justify-between">
            <h4 class="font-medium text-gray-800 text-sm">{{ label }}</h4>
            <span class="text-lg">{{ templateIcons[key] }}</span>
          </div>
          <div>
            <label class="text-xs text-gray-500 mb-1 block">Title</label>
            <input v-model="templates[key].title" type="text" class="field-input">
          </div>
          <div>
            <label class="text-xs text-gray-500 mb-1 block">Body</label>
            <textarea v-model="templates[key].body" rows="2" class="field-input resize-none"></textarea>
          </div>
          <div class="bg-gray-50 rounded-lg p-3 text-xs text-gray-600">
            <p class="font-medium text-gray-700 mb-1">Preview:</p>
            <p class="font-bold">{{ templates[key].title }}</p>
            <p>{{ templates[key].body }}</p>
          </div>
        </div>

        <button @click="saveTemplates" class="w-full py-2.5 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition shadow-md">
          Save Templates
        </button>
      </div>

      <!-- Custom Notification Sender -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">🚀 Send Custom Notification</h3>

        <div>
          <label class="field-label">Notification Title *</label>
          <input v-model="customNotif.title" type="text" class="field-input" placeholder="Special Weekend Offer! 🎉">
        </div>
        <div>
          <label class="field-label">Message *</label>
          <textarea v-model="customNotif.body" rows="4" class="field-input resize-none" placeholder="Get 20% off all orders this weekend. Use code WEEKEND20"></textarea>
        </div>
        <div>
          <label class="field-label">Target</label>
          <select v-model="customNotif.target" class="field-input bg-white">
            <option value="all">All Users</option>
            <option value="last7">Last 7 Days Customers</option>
          </select>
        </div>

        <!-- Preview -->
        <div class="bg-gray-900 rounded-xl p-4 text-white">
          <p class="text-xs text-gray-400 mb-2">📱 Push Notification Preview</p>
          <div class="bg-gray-800 rounded-xl p-3 flex items-start gap-3">
            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0">R</div>
            <div>
              <p class="font-bold text-sm">{{ customNotif.title || 'Notification Title' }}</p>
              <p class="text-xs text-gray-300 mt-0.5">{{ customNotif.body || 'Message body here...' }}</p>
              <p class="text-xs text-gray-500 mt-1">now</p>
            </div>
          </div>
        </div>

        <button @click="sendCustomNotif" :disabled="!customNotif.title.trim() || !customNotif.body.trim()"
                class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
          📨 Send Notification (Demo)
        </button>

        <!-- Notification Log -->
        <div v-if="sentLog.length > 0">
          <h4 class="font-medium text-gray-700 mb-2 text-sm">Recent Sent</h4>
          <div class="space-y-2 max-h-40 overflow-y-auto">
            <div v-for="(log, i) in sentLog" :key="i" class="text-xs bg-gray-50 rounded-lg p-2.5">
              <p class="font-medium text-gray-700">{{ log.title }}</p>
              <p class="text-gray-400">{{ log.time }} — {{ log.target }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Saved Toast -->
    <Transition name="fade">
      <div v-if="saved" class="fixed bottom-6 right-6 bg-green-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-2 z-50">
        ✅ {{ savedMsg }}
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { api, notificationTemplates } = useAppData()

const templates = reactive({
  order_accepted: { title: '', body: '' },
  order_ready: { title: '', body: '' },
  out_for_delivery: { title: '', body: '' },
  delivered: { title: '', body: '' },
  special_offer: { title: '', body: '' },
})

const templateLabels = {
  order_accepted: 'Order Accepted',
  order_ready: 'Order Ready',
  out_for_delivery: 'Out for Delivery',
  delivered: 'Order Delivered',
  special_offer: 'Special Offer',
}
const templateIcons = { order_accepted: '✅', order_ready: '🍽️', out_for_delivery: '🛵', delivered: '🏠', special_offer: '🎁' }

const customNotif = reactive({ title: '', body: '', target: 'all' })
const sentLog = ref([])
const saved = ref(false)
const savedMsg = ref('')

onMounted(() => {
  Object.keys(templates).forEach(k => {
    if (notificationTemplates.value[k]) {
      templates[k].title = notificationTemplates.value[k].title || ''
      templates[k].body = notificationTemplates.value[k].body || ''
    }
  })
})

const saveTemplates = () => {
  Object.keys(templates).forEach(k => {
    notificationTemplates.value[k] = { ...templates[k] }
  })
  savedMsg.value = 'Templates saved!'
  saved.value = true
  setTimeout(() => { saved.value = false }, 2000)
}

const sendCustomNotif = async () => {
  try {
    const res = await api.post('/admin/notifications/send-custom', {
      title: customNotif.title,
      body: customNotif.body,
      target: customNotif.target,
    })
    
    sentLog.value.unshift({
      title: customNotif.title,
      time: new Date().toLocaleTimeString(),
      target: customNotif.target,
    })
    
    savedMsg.value = res.data.message
    saved.value = true
    setTimeout(() => { saved.value = false }, 3000)
    
    customNotif.title = ''
    customNotif.body = ''
  } catch (e) {
    console.error('Failed to send notification:', e)
    alert('Failed to send notification. Check logs.')
  }
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease, transform 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(8px); }
</style>
