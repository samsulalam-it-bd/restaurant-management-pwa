<template>
  <div id="app" :dir="isRTL ? 'rtl' : 'ltr'" class="min-h-screen bg-gray-50">
    <AppHeader v-if="showLayout" />
    <main :class="showLayout ? 'pb-24' : 'pb-0'">
      <router-view />
    </main>
    <AppBottomNav v-if="showLayout" />
    
    <!-- ✅ Floating Cart -->
    <FloatingCart />

    <!-- ✅ Logo Loader -->
    <LogoLoader />

    <!-- ✅ PWA Install Banner with coupon — user pages only -->
    <PWAInstallBanner v-if="showLayout" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import AppHeader from './components/layout/AppHeader.vue'
import AppBottomNav from './components/layout/AppBottomNav.vue'
import FloatingCart from './components/FloatingCart.vue'
import PWAInstallBanner from './components/PWAInstallBanner.vue'
import LogoLoader from './components/LogoLoader.vue'

const route = useRoute()
const { locale } = useI18n()
const isRTL = computed(() => locale.value === 'ar')
const showLayout = computed(() => !route.path.startsWith('/admin'))
</script>