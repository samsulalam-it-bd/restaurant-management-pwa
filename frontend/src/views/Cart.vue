<template>
  <div class="min-h-screen bg-gray-50 pb-56" dir="rtl">
    
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <div class="h-safe-top"></div>
      <div class="flex items-center justify-between px-4 py-3">
        <button @click="$router.back()" class="flex items-center gap-2 text-gray-600 hover:text-green-600 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          <span class="font-bold">رجوع</span>
        </button>
        <h1 class="text-lg font-bold text-gray-800">سلة المشتريات</h1>
        <button v-if="cart.items.length > 0" @click="cart.clearCart()" class="text-xs text-red-500 font-bold hover:text-red-700">
          مسح الكل
        </button>
        <div v-else class="w-16"></div>
      </div>
    </header>

    <!-- Empty State -->
    <div v-if="cart.items.length === 0" class="flex flex-col items-center justify-center py-20 px-6 text-center min-h-[70vh]">
      <div class="w-32 h-32 bg-green-50 rounded-full flex items-center justify-center mb-6">
        <svg class="w-16 h-16 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
      </div>
      <h2 class="text-2xl font-bold text-gray-800 mb-2">السلة فارغة!</h2>
      <p class="text-gray-500 mb-8 max-w-xs">لم تضف أي منتجات بعد. اذهب للقائمة وأضف ما تشتهيه نفسك.</p>
      <button @click="$router.push('/')" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:bg-green-700 hover:shadow-xl transition-all active:scale-95">
        تصفح القائمة
      </button>
    </div>

    <!-- Cart Items List -->
    <div v-else class="px-4 py-6 space-y-4 mb-8">
      <div v-for="item in cart.items" :key="item.id" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex gap-4 items-center">
        <!-- Image -->
        <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-3xl flex-shrink-0 relative overflow-hidden">
          <span v-if="item.image">
            <img :src="item.image" loading="lazy" class="w-full h-full object-cover" />
          </span>
          <span v-else>🍔</span>
        </div>
        
        <!-- Info -->
        <div class="flex-1 min-w-0">
          <h3 class="font-bold text-gray-800 truncate">{{ item.name }}</h3>
          <p class="text-xs text-gray-500 mt-1 truncate">
            <span v-if="item.size">الحجم: {{ item.size }}</span>
            <span v-if="item.addons && item.addons.length > 0"> | إضافات: {{ item.addons.join(', ') }}</span>
          </p>
          <p class="text-green-600 font-bold text-sm mt-1">{{ (item.price * item.quantity).toFixed(2) }} ر.س</p>
        </div>

        <!-- Quantity Control -->
        <div class="flex flex-col items-center justify-between h-full gap-2">
          <button @click="cart.removeItem(item.id)" class="text-gray-400 hover:text-red-500 transition p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
          </button>
          <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-2 py-1 border border-gray-200">
            <button @click="cart.updateQuantity(item.id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-600 hover:text-green-600 font-bold text-lg">-</button>
            <span class="w-4 text-center font-bold text-sm text-gray-800">{{ item.quantity }}</span>
            <button @click="cart.updateQuantity(item.id, 1)" class="w-6 h-6 flex items-center justify-center text-green-600 font-bold text-lg">+</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Summary Bar (Fixed) -->
    <div v-if="cart.items.length > 0" class="fixed bottom-20 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-gray-100 p-4 shadow-[0_-10px_40px_rgba(0,0,0,0.15)] safe-pb">
      <div class="max-w-2xl mx-auto space-y-3">
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">المجموع الفرعي</span>
          <span class="font-bold text-gray-800">{{ cart.subtotal.toFixed(2) }} ر.س</span>
        </div>
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">ضريبة القيمة المضافة ({{ settings?.tax_percentage || 15 }}%)</span>
          <span class="font-bold text-gray-800">{{ cart.vat.toFixed(2) }} ر.س</span>
        </div>
        <div class="border-t border-gray-200 pt-3 flex items-center justify-between">
          <span class="font-bold text-gray-800 text-base">الإجمالي</span>
          <span class="font-bold text-2xl text-green-600">{{ cart.total.toFixed(2) }} ر.س</span>
        </div>
        
        <button @click="$router.push('/checkout')" 
                class="w-full bg-gradient-to-r from-green-600 to-emerald-500 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl hover:from-green-700 hover:to-emerald-600 active:scale-[0.98] transition-all flex items-center justify-between px-5">
          <span class="text-sm opacity-90">إتمام الطلب</span>
          <span class="text-lg font-bold">{{ cart.total.toFixed(2) }} ر.س</span>
        </button>
      </div>
    </div>

  </div>
</template>

<script setup>
import { useCartStore } from '@/stores/cart'
import { useAppData } from '@/composables/useAppData'

const cart = useCartStore()
const { settings } = useAppData()
</script>

<style scoped>
.h-safe-top {
  height: env(safe-area-inset-top, 0);
}
.safe-pb {
  padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>