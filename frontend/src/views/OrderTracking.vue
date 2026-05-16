<template>
  <div class="min-h-screen bg-gray-50 pb-32 pt-16">
    
    <header class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm px-4 py-3 flex items-center justify-between border-b-[3px] border-green-700">
      <button @click="$router.back()" class="flex items-center gap-2 text-gray-600 hover:text-green-600 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        <span class="font-bold text-sm">رجوع</span>
      </button>
      <h1 class="text-lg font-bold text-gray-800">تتبع الطلب</h1>
      <div class="w-16"></div>
    </header>

    <div class="px-4 pt-6 flex items-center justify-between mb-4">
      <div>
        <p class="text-xs text-gray-500 mb-1">رقم الطلب</p>
        <p class="font-bold text-gray-800 text-lg">{{ order.id }}</p>
      </div>
      <div class="text-left">
        <p class="text-xs text-gray-500 mb-1">الوقت المتوقع</p>
        <p class="font-bold text-green-600 text-lg">{{ formatTime(etaMinutes) }}</p>
      </div>
    </div>

    <div class="px-4 mb-6">
      <div class="flex items-center justify-between relative">
        <div class="absolute top-1/2 left-0 right-0 h-1.5 bg-gray-200 -z-10 rounded-full">
          <div class="h-full bg-green-500 rounded-full transition-all duration-700 ease-out" :style="{ width: `${progressWidth}%` }"></div>
        </div>
        
        <div v-for="(step, idx) in steps" :key="step.key" class="flex flex-col items-center z-10">
          <div :class="[
            'w-10 h-10 rounded-full flex items-center justify-center border-[3px] transition-all duration-500 bg-white',
            currentStep >= idx ? 'border-green-500 text-green-600 shadow-md' : 'border-gray-300 text-gray-400'
          ]">
            <svg v-if="currentStep > idx" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            <div v-else-if="currentStep === idx" class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
            <span v-else class="text-xs font-bold">{{ idx + 1 }}</span>
          </div>
          <span :class="currentStep >= idx ? 'text-green-700 font-bold text-[10px] mt-2' : 'text-gray-400 text-[10px] mt-2'">{{ step.label }}</span>
        </div>
      </div>
    </div>

    <div class="px-4 mb-6">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div id="tracking-map" class="w-full h-64"></div>
        <div class="p-3 flex items-center justify-between bg-gray-50 border-t border-gray-100">
          <div class="flex items-center gap-2">
            <div class="w-3 h-3 bg-green-600 rounded-full animate-pulse"></div>
            <span class="text-xs text-gray-600 font-medium">تحديث مباشر للموقع</span>
          </div>
          <button @click="openInMaps" class="text-xs text-green-600 font-bold hover:underline">عرض في خرائط Google</button>
        </div>
      </div>
    </div>

    <div class="px-4 mb-6">
      <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center text-2xl">🛵</div>
        <div class="flex-1">
          <h3 class="font-bold text-gray-800">{{ driver.name }}</h3>
          <div class="flex items-center gap-2 mt-1">
            <span class="text-[10px] bg-gray-100 px-2 py-1 rounded-full text-gray-600 font-bold">{{ driver.vehicle }}</span>
            <div class="flex items-center gap-1">
              <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <span class="text-xs font-bold text-gray-600">{{ driver.rating }}</span>
            </div>
          </div>
        </div>
        <a :href="`https://wa.me/${driver.phone}?text=${encodeURIComponent('Hello, I am the customer for Order ' + order.id + '. Are you nearby?')}`" target="_blank" 
           class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center hover:bg-green-200 active:scale-95 transition shadow-sm">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.319 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.815-.981zm9.387-6.874c-.085-.139-.311-.223-.646-.39-.335-.168-1.983-.98-2.29-.1.306-.113-.75-.418-.945-.113-.195-.139-.28-.313-.222-.646-.389-.335-.168-1.531-.644-1.782-.084-.251-.168-.363-.223-.446-.055-.085-.11-.139-.334-.222-.224-.084-.894-.364-1.118-.364-.224 0-.587.084-.894.418-.308.335-1.174 1.144-1.174 2.793 0 1.647 1.198 3.237 1.365 3.46.168.223 2.36 3.593 5.714 5.034.797.344 1.419.549 1.903.704.802.254 1.533.218 2.109.139.643-.085 1.983-.81 2.261-1.591.28-.782.28-1.452.196-1.592-.085-.14-.312-.222-.647-.39z"/></svg>
        </a>
      </div>
    </div>

    <div class="px-4 mb-6">
      <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-3 border-b border-gray-50 pb-2">ملخص الطلب</h3>
        <div class="space-y-2 mb-3">
          <div v-for="item in order.items" :key="item.name" class="flex justify-between text-sm">
            <span class="text-gray-600 font-medium">{{ item.name }} × {{ item.quantity }}</span>
          </div>
        </div>
        <div class="border-t pt-3 flex justify-between font-bold items-center">
          <span class="text-gray-800">الإجمالي</span>
          <span class="text-green-600 text-lg">{{ order.total_amount }} ر.س</span>
        </div>
      </div>
    </div>

    <div class="fixed bottom-20 left-0 right-0 z-40 px-4 safe-pb">
      <div class="flex gap-3 max-w-2xl mx-auto">
        <button @click="cancelOrder" 
                :disabled="currentStep >= 2"
                :class="currentStep >= 2 ? 'bg-gray-200 text-gray-400 cursor-not-allowed border-transparent' : 'bg-white text-red-600 border-[1.5px] border-red-200 hover:bg-red-50'"
                class="flex-1 py-3.5 rounded-xl font-bold transition flex items-center justify-center gap-2 text-sm">
          إلغاء الطلب
        </button>
        <button @click="openInMaps" class="flex-[2] bg-gradient-to-r from-green-600 to-emerald-500 text-white py-3.5 rounded-xl font-bold shadow-lg hover:shadow-xl active:scale-[0.98] transition flex items-center justify-center gap-2 text-sm">
          تتبع على الخريطة
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 00-.447-.894L15 7m0 13V7"/></svg>
        </button>
      </div>
    </div>

    <!-- Real-time Chat Component -->
    <ChatBox v-if="order.id" :orderId="order.id" :currentUserId="'customer'" :recipientName="driver.name" />

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute } from 'vue-router'
import { useAppData } from '@/composables/useAppData'
import { db } from '@/firebase'
import { doc, onSnapshot } from 'firebase/firestore'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import ChatBox from '@/components/ChatBox.vue'

const route = useRoute()
const { orders, staff } = useAppData()

const order = ref({
  id: '#0000',
  items: [],
  total_amount: 0
})

const driver = ref({
  name: 'أحمد محمد',
  phone: '966551234567',
  rating: 4.8,
  vehicle: 'دراجة نارية'
})

const steps = [
  { key: 'received', label: 'استلام الطلب' },
  { key: 'preparing', label: 'قيد التحضير' },
  { key: 'on_the_way', label: 'في الطريق' },
  { key: 'delivered', label: 'تم التوصيل' }
]

const currentStep = ref(1) // Starts at 'preparing'
const etaMinutes = ref(22)
let map = null
let driverMarker = null
let etaInterval = null
let unsubscribeTracking = null

const progressWidth = computed(() => {
  return (currentStep.value / (steps.length - 1)) * 100
})

const formatTime = (mins) => {
  return mins > 0 ? `${mins} دقيقة` : 'قريباً جداً'
}

const cancelOrder = () => {
  if (confirm('هل أنت متأكد من إلغاء الطلب؟')) {
    alert('تم إلغاء الطلب بنجاح')
  }
}

const openInMaps = () => {
  window.open(`https://maps.google.com/`, '_blank')
}

onMounted(async () => {
  // ✅ 1. LOAD REAL DATA FROM ADMIN STATE
  const orderId = route.query.id
  let currentOrder = null

  if (orderId) {
    currentOrder = orders.value.find(o => o.id.toString() === orderId.toString() || o.id === `ORD-${orderId}`)
  }
  if (!currentOrder && orders.value.length > 0) {
    currentOrder = orders.value[0] // fallback to the latest order
  }

  if (currentOrder) {
    order.value.id = currentOrder.id.startsWith('ORD') ? currentOrder.id : '#' + currentOrder.id
    order.value.items = currentOrder.items
    order.value.total_amount = currentOrder.total_amount || currentOrder.total
    
    // Set step based on real status
    const statusLower = (currentOrder.status || '').toLowerCase()
    if (statusLower.includes('new') || statusLower.includes('pending') || statusLower.includes('accepted')) currentStep.value = 0
    else if (statusLower.includes('prepar')) currentStep.value = 1
    else if (statusLower.includes('out') || statusLower.includes('way')) currentStep.value = 2
    else if (statusLower.includes('deliver') || statusLower.includes('complet')) currentStep.value = 3
    
    // Assign driver info if exists
    if (currentOrder.rider_id) {
       const assignedDriver = staff.value.find(s => s.id === currentOrder.rider_id)
       if (assignedDriver) {
          driver.value = {
             name: assignedDriver.name,
             phone: assignedDriver.phone,
             rating: 4.8,
             vehicle: 'دراجة نارية'
          }
       }
    }
  }

  // ✅ 2. LEAFLET MAP INITIALIZATION
  delete L.Icon.Default.prototype._getIconUrl
  L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
  })

  const restaurantCoords = [settings.value.restaurant_lat || 24.7200, settings.value.restaurant_lng || 46.6800]
  const customerCoords = [currentOrder.lat || 24.7100, currentOrder.lng || 46.6700]

  map = L.map('tracking-map', {
    center: [(restaurantCoords[0] + customerCoords[0]) / 2, (restaurantCoords[1] + customerCoords[1]) / 2],
    zoom: 13,
    zoomControl: false
  })

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map)

  L.marker(restaurantCoords, {
    icon: L.divIcon({ className: 'bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg', html: '🏠', iconSize: [32, 32] })
  }).addTo(map)

  L.marker(customerCoords, {
    icon: L.divIcon({ className: 'bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shadow-lg', html: '📍', iconSize: [32, 32] })
  }).addTo(map)

  L.polyline([restaurantCoords, customerCoords], { color: '#16a34a', weight: 4, dashArray: '10, 10' }).addTo(map)

  const driverIcon = L.divIcon({
    className: 'bg-white p-1 rounded-full shadow-xl',
    html: '<div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-lg">🛵</div>',
    iconSize: [36, 36],
    iconAnchor: [18, 18]
  })
  driverMarker = L.marker(restaurantCoords, { icon: driverIcon }).addTo(map)

  // ✅ 3. LISTEN TO REAL-TIME LOCATION FROM FIREBASE
  if (db && currentOrder) {
    const orderDocId = `order_${currentOrder.id}`
    unsubscribeTracking = onSnapshot(doc(db, 'active_deliveries', orderDocId), (docSnap) => {
      if (docSnap.exists()) {
        const data = docSnap.data()
        if (data.latitude && data.longitude) {
          const newPos = [data.latitude, data.longitude]
          if (driverMarker) {
            driverMarker.setLatLng(newPos)
            // Optionally auto-pan to follow rider
            // map.panTo(newPos)
          }
          if (currentStep.value < 2) currentStep.value = 2 // Auto set to "On the way" if moving
        }
      }
    })
  }

  etaInterval = setInterval(() => {
    if (etaMinutes.value > 1) etaMinutes.value--
    else clearInterval(etaInterval)
  }, 60000)
})

onUnmounted(() => {
  if (map) map.remove()
  if (unsubscribeTracking) unsubscribeTracking()
  if (etaInterval) clearInterval(etaInterval)
})
</script>

<style scoped>
.safe-pb { padding-bottom: env(safe-area-inset-bottom, 20px); }

:deep(.leaflet-container) { background: #f3f4f6; }
:deep(.leaflet-control-zoom) { display: none; }

@keyframes pulse-ring {
  0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.4); }
  70% { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); }
  100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
}
:deep(.animate-pulse) { animation: pulse-ring 1.5s infinite; }
</style>