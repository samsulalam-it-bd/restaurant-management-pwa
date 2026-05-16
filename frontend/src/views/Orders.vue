<template>
  <div class="min-h-screen bg-gray-50 pb-24">

    <div class="bg-white shadow-sm sticky top-0 z-50">
      <div class="h-safe-top"></div>
      <div class="flex items-center justify-between px-4 py-4 border-b-[3px] border-green-700 relative">
        <button @click="$router.push('/')" class="flex items-center gap-1 text-gray-500 hover:text-green-600 transition">
          <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          <span class="font-bold text-sm">{{ t('home') }}</span>
        </button>
        <h1 class="text-lg font-bold text-gray-800">{{ t('orders') }}</h1>
        <div class="w-16"></div>
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-20">
      <div class="w-10 h-10 border-4 border-green-500 border-t-transparent rounded-full animate-spin mb-4"></div>
      <p class="text-gray-400 text-sm">{{ currentLang === 'ar' ? 'جارٍ تحميل الطلبات...' : 'Loading orders...' }}</p>
    </div>

    <div v-else-if="orders.length > 0" class="p-4 space-y-4 mt-2">
      <div v-for="order in orders" :key="order.id"
           class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 transition-all hover:shadow-md">

        <div class="flex justify-between items-start border-b border-gray-50 pb-4 mb-4">
          <span :class="statusColor(order.status)" class="px-3 py-1.5 rounded-full text-[11px] font-bold">
            {{ statusLabel(order.status) }}
          </span>
          <div class="text-left">
            <p class="text-[10px] text-gray-400 mb-0.5">{{ currentLang === 'ar' ? 'رقم الطلب' : 'Order Number' }}</p>
            <p class="font-bold text-gray-800 font-mono text-sm">#{{ order.order_number || order.id }}</p>
          </div>
        </div>

        <!-- Items summary -->
        <div class="mb-4">
          <p class="text-sm font-bold text-gray-700 leading-relaxed">
            {{ formatItems(order.items) }}
          </p>
          <p class="text-[11px] text-gray-400 mt-1">{{ formatDate(order.created_at) }}</p>
        </div>

        <div class="flex flex-wrap justify-between items-end gap-3">
          <div class="flex flex-wrap gap-2">
            <button @click="$router.push('/tracking?id=' + order.id)"
                    class="bg-green-600 text-white px-4 py-2.5 rounded-lg text-xs font-bold hover:bg-green-700 active:scale-95 transition shadow-sm flex items-center gap-1">
              🛵 {{ currentLang === 'ar' ? 'تتبع الطلب' : 'Track Order' }}
            </button>
            <button @click="handleReorder(order)"
                    class="bg-blue-600 text-white px-4 py-2.5 rounded-lg text-xs font-bold hover:bg-blue-700 active:scale-95 transition shadow-sm flex items-center gap-1">
              🔄 {{ currentLang === 'ar' ? 'إعادة طلب' : 'Re-order' }}
            </button>
            <button @click="printReceipt(order)"
                    class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg text-xs font-bold hover:bg-gray-200 transition">
              📄 {{ currentLang === 'ar' ? 'الفاتورة' : 'Invoice' }}
            </button>
          </div>
          <div class="text-left border-r border-gray-100 pr-3">
            <p class="text-[10px] text-gray-400 mb-0.5">{{ t('total') }}</p>
            <p class="font-bold text-green-600 text-[15px]">
              {{ parseFloat(order.total_amount || order.total || 0).toFixed(2) }}
              <span class="text-[10px]">{{ currentLang === 'ar' ? 'ر.س' : 'SAR' }}</span>
            </p>
          </div>
        </div>

      </div>
    </div>

    <div v-else class="flex flex-col items-center justify-center py-20 px-4">
      <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mb-4">
        <svg class="w-12 h-12 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
      </div>
      <h2 class="text-xl font-bold text-gray-700 mb-2">{{ currentLang === 'ar' ? 'لا توجد طلبات حالياً' : 'No orders yet' }}</h2>
      <p class="text-gray-500 text-center mb-6 text-sm">{{ currentLang === 'ar' ? 'عندما تقدم طلباً، سيظهر هنا للمتابعة' : 'Your orders will appear here for tracking' }}</p>
      <button @click="$router.push('/')"
              class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg">
        {{ t('menu') }}
      </button>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAppData } from '@/composables/useAppData'
import { useLanguage } from '@/composables/useLanguage'
import { useCartStore } from '@/stores/cart'
import api from '@/utils/api'
import { printOrderReceipt } from '@/utils/receiptGenerator'

const router = useRouter()
const { settings } = useAppData()
const { t, currentLang } = useLanguage()
const cart = useCartStore()
const orders = ref([])
const loading = ref(true)

const formatItems = (items) => {
  if (!items || !Array.isArray(items) || items.length === 0)
    return currentLang.value === 'ar' ? 'لا توجد تفاصيل' : 'No details available'
  return items.map(i => `${i.quantity || i.qty || 1}x ${i.product_name || i.name || (currentLang.value === 'ar' ? 'منتج' : 'Item')}`).join('، ')
}

const formatDate = (d) => {
  if (!d) return ''
  const dt = new Date(d)
  return dt.toLocaleDateString('ar-SA') + ' ' + dt.toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' })
}

const statusLabel = (s) => {
  const m = {
    pending: currentLang.value === 'ar' ? '🕐 قيد الانتظار' : '🕐 Pending',
    confirmed: currentLang.value === 'ar' ? '✅ تم التأكيد' : '✅ Confirmed',
    preparing: currentLang.value === 'ar' ? '🔥 قيد التحضير' : '🔥 Preparing',
    ready: currentLang.value === 'ar' ? '🍽️ جاهز للاستلام' : '🍽️ Ready',
    out_for_delivery: currentLang.value === 'ar' ? '🛵 في الطريق إليك' : '🛵 Out for Delivery',
    delivered: currentLang.value === 'ar' ? '🏠 تم التوصيل' : '🏠 Delivered',
    cancelled: currentLang.value === 'ar' ? '❌ ملغي' : '❌ Cancelled',
  }
  return m[s] || s
}

const statusColor = (s) => {
  const m = {
    pending: 'bg-red-100 text-red-700',
    confirmed: 'bg-blue-100 text-blue-700',
    preparing: 'bg-yellow-100 text-yellow-700',
    ready: 'bg-purple-100 text-purple-700',
    out_for_delivery: 'bg-orange-100 text-orange-700',
    delivered: 'bg-green-100 text-green-700',
    cancelled: 'bg-gray-100 text-gray-500',
  }
  return m[s] || 'bg-gray-100 text-gray-500'
}

onMounted(async () => {
  try {
    const localOrders = JSON.parse(localStorage.getItem('my_orders') || '[]')
    const customerPhone = localStorage.getItem('customer_phone')
    
    if (customerPhone && customerPhone.trim().length > 0) {
      const res = await api.get(`/orders/by-phone?phone=${customerPhone}`)
      if (res.data && Array.isArray(res.data)) {
        // Merge API orders with local orders, removing duplicates by ID
        const apiOrders = res.data
        const merged = [...apiOrders]
        localOrders.forEach(lo => {
          if (!merged.find(ao => ao.id === lo.id || (ao.order_number && ao.order_number === lo.order_number))) {
            merged.push(lo)
          }
        })
        orders.value = merged.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
      } else {
        orders.value = localOrders
      }
    } else {
      orders.value = localOrders
    }
  } catch (err) {
    console.error('Fetch orders error:', err)
    const saved = localStorage.getItem('my_orders')
    if (saved) orders.value = JSON.parse(saved)
  } finally {
    loading.value = false
  }
})

const printReceipt = (order) => {
  printOrderReceipt(order, settings.value)
}

const handleReorder = (order) => {
  if (!order.items || order.items.length === 0) return
  order.items.forEach(item => {
    cart.addItem({
      id: item.product_id || item.id,
      name: item.product_name || item.name,
      price: item.price,
      quantity: item.quantity || 1,
      image: null
    })
  })
  router.push('/')
  cart.isOverlayOpen = true // ✅ MED-08 FIX: Directly set open state instead of toggling
}
</script>

<style scoped>
.h-safe-top { height: env(safe-area-inset-top, 0); }
</style>