<template>
  <Transition name="pop-in">
    <div v-if="cart.cartCount > 0" 
         class="fixed z-[9999]" 
         :style="{ top: dragState.top + 'px', left: dragState.left + 'px', touchAction: 'none' }"
         ref="floatingCartRef">
      
      <button @mousedown="startDrag"
              @touchstart="startDrag"
              @click="handleClick"
              :class="{ 'bounce-effect': cartAddedEffect, 'scale-95': isDragging }"
              class="relative w-14 h-14 bg-green-600 text-white rounded-full shadow-2xl flex items-center justify-center transition-transform duration-200 group cursor-grab active:cursor-grabbing">
        
        <svg class="w-6 h-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        
        <div class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white animate-pulse pointer-events-none">
          {{ cart.cartCount }}
        </div>

        <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap font-bold pointer-events-none">
          {{ cart.total.toFixed(1) }} ر.س
        </div>
      </button>
    </div>
  </Transition>

  <Transition name="fade">
    <div v-if="cart.isOverlayOpen" @click="cart.toggleOverlay()" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50"></div>
  </Transition>

  <Transition name="slide-up">
    <div v-if="cart.isOverlayOpen" class="fixed bottom-0 left-0 right-0 z-50 bg-white rounded-t-3xl shadow-2xl max-h-[85vh] flex flex-col">
      <div class="p-4 border-b flex items-center justify-between bg-gray-50 rounded-t-3xl">
        <h3 class="font-bold text-lg">سلة المشتريات</h3>
        <button @click="cart.toggleOverlay()" class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition">✕</button>
      </div>
      <div class="overflow-y-auto p-4 space-y-4 flex-1">
        <div v-for="item in cart.items" :key="item.id" class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm">
          <div class="flex gap-3">
            <div class="w-16 h-16 bg-gray-50 rounded-lg flex items-center justify-center overflow-hidden border border-gray-100 flex-shrink-0">
              <img v-if="item.image" :src="item.image" class="w-full h-full object-cover">
              <span v-else class="text-2xl">🍔</span>
            </div>
            <div class="flex-1">
              <h4 class="font-bold text-sm">{{ item.name }}</h4>
              <p class="text-green-600 font-bold text-sm mt-1">{{ (item.price * item.quantity).toFixed(2) }} ر.س</p>
            </div>
            <div class="flex flex-col items-end justify-between">
              <button @click="cart.removeItem(item.id)" class="text-gray-400 hover:text-red-500 transition">🗑️</button>
              <div class="flex items-center gap-2 bg-gray-100 rounded-lg px-2 py-1">
                <button @click="cart.updateQuantity(item.id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-600 hover:text-green-600 font-bold">-</button>
                <span class="w-4 text-center text-sm font-bold">{{ item.quantity }}</span>
                <button @click="cart.updateQuantity(item.id, 1)" class="w-6 h-6 flex items-center justify-center text-green-600 font-bold">+</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="p-4 bg-gray-50 border-t space-y-3 safe-pb">
        <div class="flex justify-between text-sm text-gray-600"><span>المجموع</span><span>{{ cart.subtotal.toFixed(2) }} ر.س</span></div>
        <div class="flex justify-between text-sm text-gray-600"><span>ضريبة القيمة المضافة (١٥٪)</span><span>{{ cart.vat.toFixed(2) }} ر.س</span></div>
        <div class="flex justify-between text-sm text-gray-600"><span>رسوم التوصيل</span><span>{{ cart.deliveryFee === 0 ? 'مجاني' : cart.deliveryFee.toFixed(2) + ' ر.س' }}</span></div>
        <div class="flex justify-between font-bold text-lg pt-2 border-t"><span>الإجمالي</span><span>{{ cart.total.toFixed(2) }}  ر.س</span></div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-2 text-xs text-yellow-800 flex items-center gap-2"><span>💰</span> الدفع عند الاستلام فقط</div>
        <button @click="$router.push('/checkout'); cart.toggleOverlay()" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold shadow-lg hover:bg-green-700 active:scale-[0.98] transition flex items-center justify-center gap-2">
          إتمام الطلب
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </button>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, reactive, watch, onMounted, onUnmounted } from 'vue'
import { useCartStore } from '@/stores/cart'

const cart = useCartStore()
const floatingCartRef = ref(null)
const cartAddedEffect = ref(false)

// Dragging State
const isDragging = ref(false)
const dragState = reactive({ top: 0, left: 0 }) 

// Logic vars for Smart Click vs Drag
let startX = 0
let startY = 0
let dragThresholdExceeded = false
const dragOffset = { x: 0, y: 0 }

// Start Dragging
const startDrag = (event) => {
  // Ignore right clicks or middle clicks on desktop
  if (event.type === 'mousedown' && event.button !== 0) return

  dragThresholdExceeded = false
  const clientX = event.touches ? event.touches[0].clientX : event.clientX
  const clientY = event.touches ? event.touches[0].clientY : event.clientY
  
  startX = clientX
  startY = clientY

  const rect = floatingCartRef.value.getBoundingClientRect()
  dragOffset.x = clientX - rect.left
  dragOffset.y = clientY - rect.top
  
  document.addEventListener('mousemove', onDrag)
  document.addEventListener('mouseup', stopDrag)
  document.addEventListener('touchmove', onDrag, { passive: false })
  document.addEventListener('touchend', stopDrag)
}

// During Drag
const onDrag = (event) => {
  const clientX = event.touches ? event.touches[0].clientX : event.clientX
  const clientY = event.touches ? event.touches[0].clientY : event.clientY
  
  // Calculate distance moved
  if (!dragThresholdExceeded) {
    const deltaX = Math.abs(clientX - startX)
    const deltaY = Math.abs(clientY - startY)
    // If moved more than 5px, it's considered dragging (not a click)
    if (deltaX > 5 || deltaY > 5) {
      dragThresholdExceeded = true
      isDragging.value = true
    }
  }

  if (dragThresholdExceeded) {
    // Prevent default scrolling only when actually dragging
    if (event.cancelable) {
      event.preventDefault()
    }
    
    let newTop = clientY - dragOffset.y
    let newLeft = clientX - dragOffset.x

    // Screen Boundaries (Keep button inside screen limits)
    const btnSize = 56 // 14rem = 56px
    const maxX = window.innerWidth - btnSize
    const maxY = window.innerHeight - btnSize

    newLeft = Math.max(0, Math.min(newLeft, maxX))
    newTop = Math.max(0, Math.min(newTop, maxY))

    dragState.top = newTop
    dragState.left = newLeft
  }
}

// Stop Dragging
const stopDrag = () => {
  document.removeEventListener('mousemove', onDrag)
  document.removeEventListener('mouseup', stopDrag)
  document.removeEventListener('touchmove', onDrag)
  document.removeEventListener('touchend', stopDrag)
  
  isDragging.value = false
  
  if (dragThresholdExceeded) {
    // Save position to localStorage after drag finishes
    localStorage.setItem('cartPosition', JSON.stringify({ top: dragState.top, left: dragState.left }))
    
    // Delay resetting so handleClick can detect it was a drag
    setTimeout(() => {
      dragThresholdExceeded = false
    }, 100)
  }
}

// Handle Actual Clicks
const handleClick = (event) => {
  if (dragThresholdExceeded) {
    // If it was dragged, block the click event
    event.preventDefault()
    event.stopPropagation()
    return
  }
  // If it was a clean tap/click, open the cart!
  cart.toggleOverlay()
}

// Watch for cart count increase to trigger bounce animation
watch(() => cart.cartCount, (newVal, oldVal) => {
  if (newVal > oldVal) {
    cartAddedEffect.value = true
    setTimeout(() => { cartAddedEffect.value = false }, 600)
  }
})

// Load saved position on mount (or set default bottom-right)
onMounted(() => {
  // Default position (bottom right)
  let defaultTop = window.innerHeight - 100
  let defaultLeft = window.innerWidth - 75

  const savedPos = localStorage.getItem('cartPosition')
  if (savedPos) {
    try {
      const pos = JSON.parse(savedPos)
      // Validate saved pos against window bounds
      defaultTop = Math.max(0, Math.min(pos.top, window.innerHeight - 60))
      defaultLeft = Math.max(0, Math.min(pos.left, window.innerWidth - 60))
    } catch (e) {}
  }

  dragState.top = defaultTop
  dragState.left = defaultLeft
})

onUnmounted(() => {
  stopDrag()
})
</script>

<style scoped>
/* Bounce animation when item is added */
.bounce-effect {
  animation: bounce-cart 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes bounce-cart {
  0% { transform: scale(1); }
  20% { transform: scale(1.3) rotate(-10deg); }
  40% { transform: scale(0.9) rotate(10deg); }
  60% { transform: scale(1.1); }
  100% { transform: scale(1) rotate(0); }
}

.pop-in-enter-active {
  animation: pop-in 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes pop-in {
  0% { opacity: 0; transform: scale(0) rotate(-180deg); }
  100% { opacity: 1; transform: scale(1) rotate(0deg); }
}

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.slide-up-enter-active, .slide-up-leave-active { transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.slide-up-enter-from, .slide-up-leave-to { transform: translateY(100%); }
.safe-pb { padding-bottom: env(safe-area-inset-bottom, 20px); }

/* Ensuring the button supports grab cursors */
button { cursor: grab; }
button:active { cursor: grabbing; }
</style>