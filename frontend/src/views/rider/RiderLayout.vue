<template>
  <div class="min-h-screen bg-gray-100 flex flex-col max-w-sm mx-auto relative">

    <!-- Not logged in -->
    <div v-if="!riderLoggedIn" class="flex-1 flex items-center justify-center p-6">
      <div class="w-full bg-white rounded-2xl shadow-xl p-8 space-y-5">
        <div class="text-center">
          <div class="text-5xl mb-3">🛵</div>
          <h1 class="text-2xl font-black text-gray-800">Rider Portal</h1>
          <p class="text-sm text-gray-500 mt-1">Login to see your assigned orders</p>
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Select Rider</label>
          <select v-model="selectedRiderId" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 outline-none bg-white text-sm">
            <option :value="null">— Select your name —</option>
            <option v-for="r in riders" :key="r.id" :value="r.id">{{ r.name }}</option>
          </select>
        </div>
        <button @click="riderLogin" :disabled="!selectedRiderId"
                class="w-full py-3 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-md">
          Login as Rider
        </button>
      </div>
    </div>

    <!-- Rider Dashboard -->
    <div v-else class="flex-1 flex flex-col">
      <!-- Header -->
      <div class="bg-green-600 text-white px-4 pt-6 pb-4">
        <div class="flex items-center justify-between mb-2">
          <div>
            <p class="text-sm text-green-100">Welcome back</p>
            <h1 class="text-xl font-black">{{ currentRider?.name }}</h1>
          </div>
          <button @click="riderLoggedIn = false" class="text-green-200 hover:text-white text-sm">Logout</button>
        </div>
        <!-- Status Toggle -->
        <div class="flex gap-2 mt-3">
          <button v-for="s in ['Online', 'Offline', 'Busy']" :key="s"
                  @click="setStatus(s)"
                  :class="currentRider?.status === s ? 'bg-white text-green-700 font-bold' : 'bg-green-700 text-green-100'"
                  class="flex-1 py-2 rounded-xl text-sm transition">{{ s }}</button>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-3 gap-3 p-4">
        <div class="bg-white rounded-xl p-3 text-center shadow-sm">
          <p class="text-2xl font-black text-blue-600">{{ myOrders.length }}</p>
          <p class="text-xs text-gray-500">Assigned</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center shadow-sm">
          <p class="text-2xl font-black text-orange-600">{{ myOrders.filter(o => o.status === 'Out for Delivery').length }}</p>
          <p class="text-xs text-gray-500">On Route</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center shadow-sm">
          <p class="text-2xl font-black text-green-600">{{ myOrders.filter(o => o.status === 'Delivered').length }}</p>
          <p class="text-xs text-gray-500">Delivered</p>
        </div>
      </div>

      <!-- Orders List -->
      <div class="flex-1 px-4 pb-4 space-y-3 overflow-y-auto">
        <h2 class="font-bold text-gray-800">My Orders</h2>

        <div v-for="order in myOrders" :key="order.id" class="bg-white rounded-2xl shadow-sm overflow-hidden">
          <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <span class="font-mono font-bold text-gray-800 text-sm">{{ order.id }}</span>
            <span :class="statusBadge(order.status)" class="text-xs px-2 py-1 rounded-full font-bold">{{ order.status }}</span>
          </div>
          <div class="p-4 space-y-3">
            <div>
              <p class="font-semibold text-gray-800">{{ order.customer }}</p>
              <p class="text-sm text-gray-500">{{ order.address }}</p>
            </div>
            <div class="flex gap-2 flex-wrap">
              <a :href="`tel:${order.phone}`"
                 class="flex-1 py-2 bg-blue-50 text-blue-600 text-sm font-medium rounded-xl text-center hover:bg-blue-100 transition">
                📞 Call
              </a>
              <a :href="`https://wa.me/${order.whatsapp}?text=${encodeURIComponent('Hello, I am your delivery rider for Order #' + order.id + '. I am on my way!')}`" target="_blank"
                 class="flex-1 py-2 bg-green-50 text-green-600 text-sm font-medium rounded-xl text-center hover:bg-green-100 transition">
                💬 Chat
              </a>
              <a :href="`https://maps.google.com/?q=${order.lat},${order.lng}`" target="_blank"
                 class="flex-1 py-2 bg-purple-50 text-purple-600 text-sm font-medium rounded-xl text-center hover:bg-purple-100 transition">
                🗺 Map
              </a>
            </div>
            <!-- Action Buttons -->
            <div class="space-y-2">
              <button v-if="order.status === 'Ready'" @click="updateOrderStatus(order.id, 'Out for Delivery')"
                      class="w-full py-2.5 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 transition">
                🛵 Pickup — Start Delivery
              </button>
              <button v-if="order.status === 'Out for Delivery'" @click="updateOrderStatus(order.id, 'Delivered')"
                      class="w-full py-2.5 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition">
                ✅ Mark as Delivered
              </button>
            </div>
          </div>
        </div>

        <div v-if="myOrders.length === 0" class="text-center py-12 text-gray-400">
          <div class="text-5xl mb-3">📦</div>
          <p class="font-medium">No orders assigned yet</p>
          <p class="text-sm mt-1">Your orders will appear here</p>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, watch, onUnmounted } from 'vue'
import { useAppData } from '@/composables/useAppData'
import { useRiderTracking } from '@/composables/useRiderTracking'

const { orders, staff, updateOrder, updateStaff } = useAppData()
const { startTracking, stopTracking } = useRiderTracking()

const riders = computed(() => staff.value.filter(s => s.role === 'Rider'))
const selectedRiderId = ref(null)
const riderLoggedIn = ref(false)

const currentRider = computed(() => staff.value.find(s => s.id === selectedRiderId.value))
const myOrders = computed(() => orders.value.filter(o => o.rider_id === selectedRiderId.value && o.status !== 'Delivered' && o.status !== 'Cancelled').concat(
  orders.value.filter(o => o.rider_id === selectedRiderId.value && o.status === 'Delivered').slice(0, 3)
))

const riderLogin = () => { if (selectedRiderId.value) riderLoggedIn.value = true }

const setStatus = (s) => { if (currentRider.value) updateStaff(currentRider.value.id, { status: s }) }
const updateOrderStatus = (id, status) => {
  updateOrder(id, { status })
  if (status === 'Out for Delivery') {
    startTracking(selectedRiderId.value, id)
  } else if (status === 'Delivered') {
    stopTracking()
  }
}

// Ensure tracking stops if the component is destroyed
onUnmounted(() => stopTracking())

// Automatically start tracking if there is an active order when rider logs in
watch(riderLoggedIn, (val) => {
  if (val) {
    const activeOrder = myOrders.value.find(o => o.status === 'Out for Delivery')
    if (activeOrder) {
        startTracking(selectedRiderId.value, activeOrder.id)
    }
  }
})

const statusBadge = (s) => {
  const m = { Ready: 'bg-purple-100 text-purple-700', 'Out for Delivery': 'bg-orange-100 text-orange-700', Delivered: 'bg-green-100 text-green-700', Accepted: 'bg-blue-100 text-blue-700' }
  return m[s] || 'bg-gray-100 text-gray-500'
}
</script>
