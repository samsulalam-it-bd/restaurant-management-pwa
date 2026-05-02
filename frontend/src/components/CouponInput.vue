<template>
  <div class="space-y-3">
    <!-- Input Area -->
    <div v-if="!appliedCoupon" class="relative">
      <div class="flex gap-2">
        <div class="relative flex-1">
          <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-base pointer-events-none">🎫</span>
          <input
            v-model="code"
            @keyup.enter="handleApply"
            type="text"
            placeholder="أدخل كود الخصم (مثال: WELCOME10)"
            class="w-full pr-9 pl-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm uppercase tracking-widest font-mono placeholder:normal-case placeholder:tracking-normal"
            :class="status.type === 'error' ? 'border-red-300 bg-red-50' : ''"
          />
        </div>
        <button
          @click="handleApply"
          :disabled="!code.trim() || applying"
          class="px-5 py-2 bg-green-600 text-white rounded-xl font-bold text-sm hover:bg-green-700 active:scale-95 transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1"
        >
          <svg v-if="applying" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
          {{ applying ? '...' : 'تطبيق' }}
        </button>
      </div>
    </div>

    <!-- Applied Coupon Badge -->
    <div v-else class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-300 p-3 rounded-xl">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center text-white text-sm font-bold">%</div>
          <div>
            <p class="text-green-800 font-bold text-sm">{{ appliedCoupon.code }}</p>
            <p class="text-green-600 text-xs">
              {{ appliedCoupon.type === 'percent' ? `خصم ${appliedCoupon.discount}%` : `خصم ثابت ${appliedCoupon.discount} ر.س` }}
              <span v-if="(appliedCoupon.min_order || 0) > 0"> · أدنى طلب {{ appliedCoupon.min_order }} ر.س</span>
            </p>
          </div>
        </div>
        <button @click="removeCoupon" class="text-red-400 hover:text-red-600 text-xs font-bold flex items-center gap-1 hover:bg-red-50 px-2 py-1 rounded-lg transition">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          إزالة
        </button>
      </div>

      <!-- Min order warning -->
      <div v-if="discountStatus && discountStatus.type === 'warning'"
           class="mt-2 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 flex items-center gap-2">
        <span class="text-amber-500 text-sm">⚠️</span>
        <p class="text-amber-700 text-xs font-medium">{{ discountStatus.message }}</p>
      </div>
    </div>

    <!-- Status Message -->
    <Transition name="fade">
      <div v-if="status.message && !appliedCoupon"
           :class="status.type === 'error' ? 'text-red-500 bg-red-50 border border-red-100' : status.type === 'success' ? 'text-green-600 bg-green-50 border border-green-100' : 'text-gray-500 bg-gray-50'"
           class="text-xs font-medium px-3 py-2 rounded-lg flex items-center gap-1.5">
        {{ status.message }}
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useCoupon } from '@/composables/useCoupon'
import { useCartStore } from '@/stores/cart'

const { appliedCoupon, status, applyCoupon, removeCoupon, getDiscountStatus } = useCoupon()
const cart = useCartStore()

const code = ref('')
const applying = ref(false)

// Show min-order status based on current cart subtotal
const discountStatus = computed(() => getDiscountStatus(cart.subtotal))

const handleApply = async () => {
  if (!code.value.trim()) return
  applying.value = true
  await new Promise(r => setTimeout(r, 300))
  if (applyCoupon(code.value)) code.value = ''
  applying.value = false
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-4px); }
</style>