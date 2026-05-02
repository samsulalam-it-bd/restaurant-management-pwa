<template>
  <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 safe-pb shadow-[0_-5px_20px_rgba(0,0,0,0.05)]">
    <div class="grid grid-cols-5 h-16">
      
      <router-link 
        to="/" 
        class="flex flex-col items-center justify-center gap-1 transition-colors"
        :class="isActive('/') ? 'text-primary font-bold' : 'text-gray-400 hover:text-primary'"
      >
        <svg class="w-6 h-6" :fill="isActive('/') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="text-[10px] whitespace-nowrap">{{ $t('common.home') }}</span>
      </router-link>
      
      <router-link 
        to="/menu" 
        class="flex flex-col items-center justify-center gap-1 transition-colors"
        :class="isActive('/menu') ? 'text-primary font-bold' : 'text-gray-400 hover:text-primary'"
      >
        <svg class="w-6 h-6" :fill="isActive('/menu') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
        </svg>
        <span class="text-[10px] whitespace-nowrap">{{ $t('common.menu') }}</span>
      </router-link>
      
      <router-link 
        to="/cart" 
        class="flex flex-col items-center justify-center gap-1 transition-colors relative"
        :class="isActive('/cart') ? 'text-primary font-bold' : 'text-gray-400 hover:text-primary'"
      >
        <div class="relative">
          <svg class="w-6 h-6" :fill="isActive('/cart') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          <span v-if="cart.cartCount > 0" class="absolute -top-1.5 -right-2 bg-red-500 text-white text-[9px] font-bold w-4 h-4 flex items-center justify-center rounded-full border border-white">
            {{ cart.cartCount }}
          </span>
        </div>
        <span class="text-[10px] whitespace-nowrap">{{ $t('common.cart') }}</span>
      </router-link>

      <router-link 
        to="/orders" 
        class="flex flex-col items-center justify-center gap-1 transition-colors"
        :class="isActive('/orders') ? 'text-primary font-bold' : 'text-gray-400 hover:text-primary'"
      >
        <svg class="w-6 h-6" :fill="isActive('/orders') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <span class="text-[10px] whitespace-nowrap">{{ $t('common.orders') }}</span>
      </router-link>
      
      <router-link 
        to="/profile" 
        class="flex flex-col items-center justify-center gap-1 transition-colors"
        :class="isActive('/profile') ? 'text-primary font-bold' : 'text-gray-400 hover:text-primary'"
      >
        <svg class="w-6 h-6" :fill="isActive('/profile') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="text-[10px] whitespace-nowrap">{{ $t('common.profile') }}</span>
      </router-link>

    </div>
  </nav>
</template>

<script setup>
import { useRoute } from 'vue-router'
import { useCartStore } from '@/stores/cart' // ✅ Imported store to access cartCount

const route = useRoute()
const cart = useCartStore()

const isActive = (path) => {
  return route.path === path
}
</script>

<style scoped>
.safe-pb {
  padding-bottom: env(safe-area-inset-bottom, 0px);
}
</style>