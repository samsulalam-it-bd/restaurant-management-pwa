<template>
  <div class="min-h-screen bg-gray-50 pb-24">
    
    <div class="bg-white shadow-sm sticky top-0 z-50">
      <div class="h-safe-top"></div>
      <div class="flex items-center justify-between px-4 py-4 border-b-[3px] border-green-700 relative">
        <button @click="$router.push('/')" class="flex items-center gap-1 text-gray-500 hover:text-green-600 transition">
          <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          <span class="font-bold text-sm">{{ t('home') }}</span>
        </button>
        <h1 class="text-lg font-bold text-gray-800">{{ t('wishlist') }}</h1>
        <div class="w-16"></div>
      </div>
    </div>

    <div v-if="wishlist.items.length > 0" class="p-4 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-2">
      <div v-for="item in wishlist.items" :key="item.id" 
           class="bg-white rounded-2xl p-3 shadow-sm border border-gray-100 relative group transition hover:shadow-md">
        
        <button @click="wishlist.removeItem(item.id)" 
                class="absolute top-2 left-2 z-10 w-7 h-7 bg-red-50 text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white transition shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="h-32 bg-gray-50 rounded-xl mb-3 overflow-hidden cursor-pointer" @click="$router.push(`/product/${item.id}`)">
          <img v-if="item.image" :src="item.image" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
          <div v-else class="w-full h-full flex items-center justify-center text-4xl">🍔</div>
        </div>

        <h4 class="font-bold text-sm text-gray-800 mb-1 truncate">{{ item.name }}</h4>
        <div class="flex justify-between items-center mt-2">
          <span class="text-green-600 font-bold text-sm">{{ item.price }} ر.স</span>
          <button @click="addToCart(item)" class="bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md active:scale-90 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          </button>
        </div>
      </div>
    </div>

    <div v-else class="flex flex-col items-center justify-center py-20 px-4">
      <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mb-4">
        <svg class="w-12 h-12 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
      </div>
      <h2 class="text-xl font-bold text-gray-700 mb-2">{{ currentLang === 'ar' ? 'قائمتك خالية' : 'Wishlist is empty' }}</h2>
      <p class="text-gray-500 text-center mb-6 text-sm">{{ currentLang === 'ar' ? 'أضف بعض الوجبات التي تحبها للرجوع إليها لاحقاً' : 'Add some meals you love to order them later' }}</p>
      <button @click="$router.push('/')"
              class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg">
        {{ t('menu') }}
      </button>
    </div>

  </div>
</template>

<script setup>
import { useWishlistStore } from '@/stores/wishlist'
import { useCartStore } from '@/stores/cart'
import { useLanguage } from '@/composables/useLanguage'

const wishlist = useWishlistStore()
const cart = useCartStore()
const { t, currentLang } = useLanguage()

const addToCart = (item) => {
  cart.addItem({ ...item, quantity: 1 })
  if (navigator.vibrate) navigator.vibrate(30)
}
</script>

<style scoped>
.h-safe-top { height: env(safe-area-inset-top, 0); }
</style>