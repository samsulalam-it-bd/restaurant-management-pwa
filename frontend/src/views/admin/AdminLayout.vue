<template>
  <div class="flex h-screen bg-gray-100" :dir="layoutDir">

    <!-- Mobile Overlay -->
    <div v-if="sidebarOpen" @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/50 z-40 md:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white flex flex-col transform transition-transform duration-300 md:transform-none overflow-y-auto">

      <!-- Logo -->
      <div class="p-5 border-b border-gray-700 flex justify-between items-center flex-shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-white font-bold text-lg overflow-hidden border border-gray-700">
            <img v-if="settings.logo" :src="settings.logo" class="w-full h-full object-contain" alt="Logo">
            <span v-else class="text-green-500">R</span>
          </div>
          <div>
            <h1 class="text-base font-bold text-white leading-tight">{{ $t('admin.adminPanel') }}</h1>
            <p class="text-xs text-gray-400">{{ $t('admin.restaurantManager') }}</p>
          </div>
        </div>
        <button @click="sidebarOpen = false" class="md:hidden w-7 h-7 flex items-center justify-center text-gray-400 hover:text-white">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 p-3 space-y-0.5 text-sm">

        <!-- Dashboard -->
        <router-link :to="{ name: 'AdminDashboard' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminDashboard')">
          <span class="text-base">📊</span> {{ $t('admin.dashboard') }}
        </router-link>

        <!-- CATALOG -->
        <div class="nav-group-label">🗂️ {{ $t('admin.catalog') }}</div>

        <router-link :to="{ name: 'AdminProducts' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminProducts')">
          <span class="text-base">📦</span> {{ $t('admin.products') }}
        </router-link>

        <router-link :to="{ name: 'AdminCategories' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminCategories')">
          <span class="text-base">🏷️</span> {{ $t('admin.categories') }}
        </router-link>

        <router-link :to="{ name: 'AdminCombos' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminCombos')">
          <span class="text-base">🎁</span> {{ $t('admin.combos') }}
        </router-link>

        <router-link :to="{ name: 'AdminSliders' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminSliders')">
          <span class="text-base">🖼️</span> {{ $t('admin.sliders') }}
        </router-link>

        <!-- SALES -->
        <div class="nav-group-label">💰 {{ $t('admin.sales') }}</div>

        <router-link :to="{ name: 'AdminOrders' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminOrders')">
          <span class="text-base">📋</span> {{ $t('admin.orders') }}
          <span v-if="pendingOrderCount > 0" class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">{{ pendingOrderCount }}</span>
        </router-link>

        <router-link :to="{ name: 'AdminPromoCodes' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminPromoCodes')">
          <span class="text-base">🎫</span> {{ $t('admin.promoCodes') }}
        </router-link>

        <!-- CUSTOMERS -->
        <div class="nav-group-label">👥 {{ $t('admin.customers') }}</div>

        <router-link :to="{ name: 'AdminUsers' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminUsers')">
          <span class="text-base">👤</span> {{ $t('admin.users') }}
        </router-link>

        <router-link :to="{ name: 'AdminWhatsApp' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminWhatsApp')">
          <span class="text-base">💬</span> {{ $t('admin.whatsapp') }}
        </router-link>

        <!-- DELIVERY -->
        <div class="nav-group-label">🛵 {{ $t('admin.delivery') }}</div>

        <router-link :to="{ name: 'AdminStaff' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminStaff')">
          <span class="text-base">👨‍💼</span> {{ $t('admin.staff') }}
        </router-link>

        <!-- SETTINGS -->
        <div class="nav-group-label">⚙️ {{ $t('admin.config') }}</div>

        <router-link :to="{ name: 'AdminSettings' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminSettings')">
          <span class="text-base">🔧</span> {{ $t('admin.siteSettings') }}
        </router-link>

        <router-link :to="{ name: 'AdminNotifications' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminNotifications')">
          <span class="text-base">🔔</span> {{ $t('admin.notifications') }}
        </router-link>

        <router-link :to="{ name: 'AdminMenuLayout' }" @click="sidebarOpen=false"
                     class="nav-item" :class="isActive('AdminMenuLayout')">
          <span class="text-base">📐</span> {{ $t('admin.menuLayout') }}
        </router-link>

      </nav>

      <!-- Bottom: User + Logout -->
      <div class="p-4 border-t border-gray-700 flex-shrink-0">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
            {{ adminName.charAt(0).toUpperCase() }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white truncate">{{ adminName }}</p>
            <p class="text-xs text-gray-400">{{ adminRole }}</p>
          </div>
        </div>
        <button @click="handleLogout"
                class="flex items-center gap-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 w-full px-3 py-2 rounded-lg transition text-sm font-medium">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
          {{ $t('admin.logout') }}
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">

      <!-- Top Header -->
      <header class="bg-white shadow-sm px-4 py-3 flex justify-between items-center z-10 border-b border-gray-200">
        <div class="flex items-center gap-3">
          <button @click="sidebarOpen = true" class="md:hidden w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <div>
            <h2 class="text-base font-bold text-gray-800">{{ currentPageTitle }}</h2>
            <p class="text-xs text-gray-400 hidden sm:block">{{ currentDate }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <!-- Notification Center -->
          <AdminNotificationCenter />

          <!-- View Site Link -->
          <a href="/" target="_blank" class="hidden sm:flex items-center gap-1.5 text-xs text-green-600 hover:text-green-700 font-medium bg-green-50 px-3 py-1.5 rounded-lg transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            {{ $t('admin.viewSite') }}
          </a>
          <!-- Language Toggle -->
          <div class="flex items-center bg-gray-100 rounded-lg p-0.5 border border-gray-200">
            <button @click="changeLanguage('en')" 
                    :class="locale === 'en' ? 'bg-white shadow-sm text-green-600' : 'text-gray-500 hover:text-gray-700'"
                    class="px-2 py-1 text-[10px] font-bold rounded-md transition uppercase">EN</button>
            <button @click="changeLanguage('ar')" 
                    :class="locale === 'ar' ? 'bg-white shadow-sm text-green-600' : 'text-gray-500 hover:text-gray-700'"
                    class="px-2 py-1 text-[10px] font-bold rounded-md transition uppercase">AR</button>
          </div>

          <!-- PWA Install Button -->
          <button v-if="deferredPrompt" @click="installPWA" class="hidden sm:flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-700 font-medium bg-blue-50 px-3 py-1.5 rounded-lg transition animate-pulse">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            {{ $t('admin.installApp') || 'Install App' }}
          </button>

          <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-700 font-bold text-sm">
            {{ adminName.charAt(0).toUpperCase() }}
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6">
        <router-view :key="$route.fullPath" />
      </main>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useAuthStore } from '@/stores/auth'
import { useAppData } from '@/composables/useAppData'
import api from '@/utils/api'
import AdminNotificationCenter from '@/components/admin/AdminNotificationCenter.vue'

const { locale, t } = useI18n()
const auth = useAuthStore()
const route = useRoute()
const sidebarOpen = ref(false)
const { orders, settings } = useAppData()

const layoutDir = computed(() => locale.value === 'ar' ? 'rtl' : 'ltr')

const changeLanguage = (lang) => {
  locale.value = lang
  localStorage.setItem('admin_lang', lang)
  document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr')
  document.documentElement.setAttribute('lang', lang)
}

const pendingOrderCount = computed(() =>
  (orders.value || []).filter(o => o.status === 'pending').length
)

// 🔔 Notification Logic (Sound + Vibration)
const notificationSound = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3')
watch(pendingOrderCount, (newVal, oldVal) => {
  if (oldVal !== undefined && newVal > oldVal) {
    console.log('📢 New Order Received! Triggering notification...')
    
    // Play Sound
    notificationSound.play().catch(e => console.warn('Sound play blocked by browser:', e))
    
    // Vibrate
    if (navigator.vibrate) {
      navigator.vibrate([300, 100, 300, 100, 300])
    }
    
    // Show Toast or Alert if needed
    // (Existing orders array update already triggers UI changes)
  }
})

// 📲 PWA Installation Support
const deferredPrompt = ref(null)
const handleBeforeInstallPrompt = (e) => {
  e.preventDefault()
  deferredPrompt.value = e
}
const installPWA = async () => {
  if (!deferredPrompt.value) return
  deferredPrompt.value.prompt()
  const { outcome } = await deferredPrompt.value.userChoice
  if (outcome === 'accepted') {
    deferredPrompt.value = null
  }
}

onMounted(() => {
  const savedLang = localStorage.getItem('admin_lang') || 'ar'
  changeLanguage(savedLang)
  
  window.addEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
})

onUnmounted(() => {
  window.removeEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
})

const adminName = computed(() => auth.adminUser?.name || 'Admin')
const adminRole = computed(() => auth.adminUser?.role || 'admin')

const currentPageTitle = computed(() => {
  // Handle manual map if names don't match exactly
  const manualMap = {
    AdminDashboard: 'admin.dashboard',
    AdminProducts: 'admin.products',
    AdminCategories: 'admin.categories',
    AdminCombos: 'admin.combos',
    AdminSliders: 'admin.sliders',
    AdminOrders: 'admin.orders',
    AdminPromoCodes: 'admin.promoCodes',
    AdminUsers: 'admin.users',
    AdminWhatsApp: 'admin.whatsapp',
    AdminStaff: 'admin.staff',
    AdminSettings: 'admin.siteSettings',
    AdminNotifications: 'admin.notifications',
    AdminMenuLayout: 'admin.menuLayout',
  }
  const key = manualMap[route.name] || 'admin.adminPanel'
  return t(key)
})

const currentDate = computed(() => {
  const localeStr = locale.value === 'ar' ? 'ar-SA' : 'en-US'
  return new Date().toLocaleDateString(localeStr, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
})

const isActive = (routeName) => route.name === routeName
    ? 'bg-green-500/20 text-green-400 border-l-2 border-green-400'
    : 'text-gray-400 hover:bg-white/5 hover:text-white'

const handleLogout = () => {
  sidebarOpen.value = false
  auth.logout()
}
</script>

<style scoped>
.nav-item {
  @apply flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 font-medium w-full;
}
.nav-group-label {
  @apply text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1.5;
}
</style>