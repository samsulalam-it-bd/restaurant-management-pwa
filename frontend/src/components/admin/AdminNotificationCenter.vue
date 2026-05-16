<template>
  <div class="relative">
    <!-- Notification Bell -->
    <button @click="toggleDropdown" 
            class="relative w-9 h-9 flex items-center justify-center text-gray-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition active:scale-95">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
      </svg>
      <span v-if="unreadCount > 0" 
            class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-black flex items-center justify-center rounded-full border-2 border-white animate-bounce">
        {{ unreadCount }}
      </span>
    </button>

    <!-- Dropdown -->
    <div v-if="isOpen" 
         class="fixed md:absolute top-14 md:top-full right-0 left-0 md:left-auto md:w-80 bg-white shadow-2xl rounded-2xl border border-gray-100 z-[100] overflow-hidden m-4 md:m-0 animate-in fade-in slide-in-from-top-2 duration-200">
      
      <!-- Header -->
      <div class="p-4 border-b bg-gray-50 flex items-center justify-between">
        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
          {{ $t('admin.notifications') }}
          <span v-if="unreadCount > 0" class="bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ unreadCount }}</span>
        </h3>
        <button @click="markAllAsRead" class="text-[10px] text-green-600 font-bold hover:underline">{{ $t('admin.markAllRead') }}</button>
      </div>

      <!-- List -->
      <div class="max-h-[60vh] overflow-y-auto custom-scrollbar">
        <div v-if="notifications.length === 0" class="p-10 text-center text-gray-400">
          <div class="text-3xl mb-2">📭</div>
          <p class="text-xs">{{ $t('admin.noNotifications') }}</p>
        </div>
        <div v-for="n in notifications" :key="n.id" 
             @click="handleNotificationClick(n)"
             :class="n.is_read ? 'opacity-70 grayscale-[0.5]' : 'bg-white'"
             class="p-4 border-b hover:bg-gray-50 transition cursor-pointer relative group">
          
          <div class="flex gap-3">
            <div :class="getTypeColor(n.type)" 
                 class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 shadow-sm border border-black/5">
              {{ getTypeIcon(n.type) }}
            </div>
            
            <div class="flex-1 min-w-0">
              <div class="flex justify-between items-start mb-0.5">
                <h4 class="text-xs font-bold text-gray-800 truncate pr-4">{{ n.title }}</h4>
                <span class="text-[9px] text-gray-400 whitespace-nowrap">{{ formatTime(n.created_at) }}</span>
              </div>
              <p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed">{{ n.message }}</p>
            </div>
          </div>
          <div v-if="!n.is_read" class="absolute top-4 right-4 w-2 h-2 bg-green-500 rounded-full shadow-sm"></div>
        </div>
      </div>

      <!-- Footer -->
      <div class="p-3 bg-gray-50 border-t text-center">
        <button @click="clearAll" class="text-[10px] text-red-400 font-medium hover:text-red-500">{{ $t('admin.clearHistory') }}</button>
      </div>
    </div>
    <div v-if="isOpen" @click="isOpen = false" class="fixed inset-0 z-[90] md:hidden"></div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
// ✅ Updated correct path to utils/api
import api from '../../utils/api'

const router = useRouter()
const isOpen = ref(false)
const notifications = ref([])
const pollInterval = ref(null)

const unreadCount = ref(0) // ✅ LOW-09 FIX: Now from server, not computed from visible notifications

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
  if (isOpen.value) fetchNotifications()
}

const fetchNotifications = async () => {
  try {
    const res = await api.get('admin/notifications')
    // ✅ Handle new response format { notifications: [], unread_count: N }
    if (res.data && res.data.notifications) {
      notifications.value = res.data.notifications
      unreadCount.value   = res.data.unread_count || 0
    } else {
      notifications.value = Array.isArray(res.data) ? res.data : []
      unreadCount.value   = notifications.value.filter(n => !n.is_read).length
    }
  } catch (e) { /* silent fail */ }
}

const markAllAsRead = async () => {
  try {
    await api.put('admin/notifications/read-all')
    notifications.value.forEach(n => n.is_read = true)
  } catch (e) {}
}

const clearAll = async () => {
  if (!confirm('Are you sure you want to clear all history?')) return
  try {
    await api.delete('admin/notifications/clear-all')
    notifications.value = []
    isOpen.value = false
  } catch (e) {}
}

const handleNotificationClick = async (n) => {
  if (!n.is_read) {
    try {
      await api.put(`admin/notifications/${n.id}/read`)
      n.is_read = true
    } catch (e) {}
  }
  if (n.link) {
    router.push(n.link)
    isOpen.value = false
  }
}

const getTypeIcon = (type) => {
  const icons = { order: '🛍️', product: '📦', category: '🏷️', system: '⚙️', combo: '🎁' }
  return icons[type] || '🔔'
}

const getTypeColor = (type) => {
  const colors = {
    order: 'bg-green-100 text-green-600',
    product: 'bg-blue-100 text-blue-600',
    category: 'bg-purple-100 text-purple-600',
    system: 'bg-orange-100 text-orange-600',
    combo: 'bg-pink-100 text-pink-600'
  }
  return colors[type] || 'bg-gray-100 text-gray-600'
}

const formatTime = (dateStr) => {
  const date = new Date(dateStr)
  const now = new Date()
  const diff = Math.floor((now - date) / 1000)
  if (diff < 60) return 'Just now'
  if (diff < 3600) return `${Math.floor(diff / 60)}m ago`
  if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`
  return date.toLocaleDateString()
}

onMounted(() => {
  fetchNotifications()
  pollInterval.value = setInterval(fetchNotifications, 15000)
})

onUnmounted(() => {
  if (pollInterval.value) clearInterval(pollInterval.value)
})
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>
