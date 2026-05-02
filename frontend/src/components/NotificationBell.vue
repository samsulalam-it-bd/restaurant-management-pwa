<template>
  <div class="relative" ref="dropdownRef">
    
    <button @click.stop="isOpen = !isOpen" class="p-2.5 bg-gray-100 rounded-full hover:bg-gray-200 transition relative">
      <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      <span v-if="unreadCount > 0" class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
    </button>

    <Transition name="fade">
      <div v-if="isOpen" class="absolute top-full mt-3 w-72 max-w-[85vw] bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.1)] border border-gray-100 z-[100] right-0 overflow-hidden" dir="rtl" @click.stop>
        <div class="p-4 border-b border-gray-100 font-bold text-gray-800 text-sm flex justify-between items-center bg-gray-50/50">
          <span>الإشعارات</span>
          <span v-if="notifications.length > 0" class="text-xs text-gray-500 font-medium">{{ notifications.length }} إشعار</span>
        </div>
        
        <div v-if="notifications.length > 0" class="max-h-[300px] overflow-y-auto">
          <div v-for="item in notifications" :key="item.id" class="p-4 border-b border-gray-50 flex gap-3 hover:bg-gray-50 transition cursor-pointer" @click="markAsRead(item.id)">
            <div class="text-2xl shrink-0 mt-1">{{ item.icon || '🔔' }}</div>
            <div>
              <h4 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                {{ item.title }}
                <span v-if="!item.read" class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
              </h4>
              <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ item.message }}</p>
              <span class="text-[10px] text-gray-400 mt-2 block">{{ formatTime(item.time) }}</span>
            </div>
          </div>
        </div>

        <div v-else class="p-8 text-center flex flex-col items-center justify-center space-y-3">
          <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center text-xl">🔕</div>
          <p class="text-gray-500 text-sm font-medium">لا توجد إشعارات جديدة</p>
        </div>

        <div v-if="notifications.length > 0" class="p-3 bg-white border-t border-gray-100 hover:bg-gray-50 transition">
          <button @click="handleClearAll" class="text-sm font-bold text-red-500 w-full text-right px-2 active:scale-95 transition-transform">
            حذف
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
// ✅ Using your actual composable path here!
import { useNotifications } from '@/composables/useNotifications'

const isOpen = ref(false)
const dropdownRef = ref(null)

const { notifications, unreadCount, clearAll, markAsRead, formatTime } = useNotifications()

// ✅ Fixed: Completely clears and removes all
const handleClearAll = () => {
  clearAll()
  isOpen.value = false
}

// Close when clicking anywhere else
const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    isOpen.value = false
  }
}

onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>