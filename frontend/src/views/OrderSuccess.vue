<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4" dir="rtl">
    <div class="bg-white rounded-3xl p-8 shadow-2xl text-center max-w-md w-full">
      
      <!-- Success Icon with Animation -->
      <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
        </svg>
      </div>

      <!-- Success Message -->
      <h1 class="text-2xl font-bold text-gray-800 mb-2">تم استلام طلبك بنجاح! 🎉</h1>
      <p class="text-gray-600 mb-6">شكراً لطلبك، سنتواصل معك قريباً عبر الواتساب لتأكيد الطلب</p>

      <!-- Order Number -->
      <div class="bg-green-50 border-2 border-green-200 rounded-2xl p-6 mb-6">
        <div class="text-sm text-gray-600 mb-2">رقم الطلب</div>
        <div class="text-4xl font-bold text-green-600 font-mono">#{{ orderNumber }}</div>
      </div>

      <!-- Info Message -->
      <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8">
        <div class="flex items-start gap-3">
          <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <div class="text-right">
            <p class="text-sm text-blue-800 font-bold mb-1">ملاحظات مهمة:</p>
            <ul class="text-xs text-blue-700 space-y-1 text-right">
              <li>• تم فتح الواتساب مع تفاصيل طلبك</li>
              <li>• أرسل الرسالة لإتمام الطلب</li>
              <li>• سيصلك تأكيد الطلب خلال دقائق</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="space-y-3">
        <button @click="$router.push('/orders')" 
                class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold hover:bg-green-700 transition shadow-lg hover:shadow-xl">
          تتبع طلباتي
        </button>
        <button @click="$router.push('/')" 
                class="w-full bg-gray-100 text-gray-700 py-3.5 rounded-xl font-bold hover:bg-gray-200 transition">
          العودة للرئيسية
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAppData } from '@/composables/useAppData'

const orderNumber = ref('')
const { orders } = useAppData()

onMounted(() => {
  // Get latest order from centralized state
  if (orders.value && orders.value.length > 0) {
    const lastOrder = orders.value[0] // Since addOrder uses unshift, the first is the latest
    if (lastOrder && lastOrder.id) {
      orderNumber.value = lastOrder.id.toString().replace('ORD-', '')
    }
  } else {
    // Fallback if no order found
    orderNumber.value = Math.floor(Math.random() * 9000) + 1000
  }
})
</script>

<style scoped>
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-bounce {
  animation: bounce 2s ease-in-out infinite;
}
</style>