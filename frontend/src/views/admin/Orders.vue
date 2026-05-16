<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div class="flex items-center gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">Orders Management</h1>
          <p class="text-sm text-gray-500 mt-1">Real-time order tracking and management</p>
        </div>
        <button @click="refreshData" :disabled="isRefreshing" 
                class="p-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition active:scale-95 disabled:opacity-50 group">
          <svg class="w-5 h-5 text-gray-600 group-hover:text-green-600" :class="{ 'animate-spin': isRefreshing }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
      </div>
      <div class="flex gap-2 flex-wrap">
        <button v-for="d in dateFilters" :key="d.value" @click="dateFilter = d.value"
                :class="dateFilter === d.value ? 'bg-green-600 text-white' : 'bg-white text-gray-600 border border-gray-200'"
                class="px-3 py-2 rounded-lg text-sm font-medium transition">{{ d.label }}</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
      <div v-for="stat in orderStats" :key="stat.label"
           class="bg-white rounded-xl border border-gray-100 p-3 text-center shadow-sm">
        <p class="text-xs text-gray-500 mb-1">{{ stat.label }}</p>
        <p class="text-xl font-bold" :class="stat.color">{{ stat.value }}</p>
      </div>
    </div>

    <!-- Filters Row -->
    <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-3">
      <div class="relative flex-1">
        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input v-model="searchPhone" type="text" placeholder="Search by WhatsApp / Order ID..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
      </div>
      <select v-model="statusFilter" class="px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-green-500 outline-none">
        <option value="all">All Status</option>
        <option v-for="s in allStatuses" :key="s" :value="s">{{ s }}</option>
      </select>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
          <thead class="bg-gray-50 text-xs uppercase font-medium text-gray-500">
            <tr>
              <th class="px-4 py-3">Order ID</th>
              <th class="px-4 py-3">Customer</th>
              <th class="px-4 py-3">Items</th>
              <th class="px-4 py-3">Total</th>
              <th class="px-4 py-3">Date</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Rider</th>
              <th class="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-gray-50 transition">
              <td class="px-4 py-3 font-bold text-gray-800 font-mono text-xs">{{ order.id }}</td>
              <td class="px-4 py-3">
                <p class="font-medium text-gray-800">{{ order.customer_name }}</p>
                <a :href="`https://wa.me/${order.customer_phone}`" target="_blank" class="text-xs text-green-600 hover:underline">{{ order.customer_phone }}</a>
              </td>
              <td class="px-4 py-3 text-xs text-gray-500">{{ order.items?.length || 0 }} items</td>
              <td class="px-4 py-3">
                <p class="font-bold text-gray-800">{{ parseFloat(order.total_amount)?.toFixed(2) }} SAR</p>
                <!-- 💳 Payment Method Indicator -->
                <div class="flex items-center gap-1 mt-1">
                  <span v-if="order.payment_method === 'mada'" class="text-[9px] bg-blue-50 text-blue-600 px-1 rounded border border-blue-200 font-black">mada</span>
                  <span v-else-if="order.payment_method === 'stc_pay'" class="text-[9px] bg-purple-50 text-purple-600 px-1 rounded border border-purple-200 font-bold">STC Pay</span>
                  <span v-else-if="order.payment_method === 'apple_pay'" class="text-[9px] bg-gray-100 text-black px-1 rounded border border-gray-300 font-bold">ApplePay</span>
                  <span v-else class="text-[9px] bg-green-50 text-green-600 px-1 rounded border border-green-200 font-bold text-nowrap">💵 COD</span>
                  
                  <span :class="order.payment_status === 'paid' ? 'text-green-500' : 'text-gray-300'" class="text-[10px]">
                    {{ order.payment_status === 'paid' ? '● Paid' : '○ Unpaid' }}
                  </span>
                </div>
              </td>
              <td class="px-4 py-3 text-xs text-gray-400">{{ formatDate(order.created_at) }}</td>
              <td class="px-4 py-3">
                <span :class="statusBadge(order.status)" class="px-2 py-1 rounded-full text-xs font-bold">{{ order.status }}</span>
              </td>
              <td class="px-4 py-3 text-xs text-gray-500">
                {{ order.rider_id ? getRiderName(order.rider_id) : '—' }}
              </td>
              <td class="px-4 py-3 text-right">
                <button @click="openDetail(order)" class="text-blue-600 hover:underline font-medium text-xs mr-2">View</button>
                <button @click="openAction(order)" class="text-green-600 hover:underline font-medium text-xs">Update</button>
              </td>
            </tr>
            <tr v-if="filteredOrders.length === 0">
              <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                <div class="text-4xl mb-2">📦</div>No orders found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Order Detail Modal -->
    <Transition name="fade">
      <div v-if="detailOrder" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4" @click.self="detailOrder = null">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-y-auto max-h-[90vh]">
          <div class="flex justify-between items-center p-5 border-b">
            <h3 class="text-lg font-bold text-gray-800">Order {{ detailOrder.id }}</h3>
            <button @click="detailOrder = null" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>
          <div class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-3 text-sm">
              <div class="bg-gray-50 p-3 rounded-lg"><p class="text-gray-400 text-xs">Customer</p><p class="font-semibold">{{ detailOrder.customer_name }}</p></div>
              <div class="bg-gray-50 p-3 rounded-lg"><p class="text-gray-400 text-xs">WhatsApp</p><a :href="`https://wa.me/${detailOrder.customer_phone}`" target="_blank" class="font-semibold text-green-600">{{ detailOrder.customer_phone }}</a></div>
              <div class="bg-gray-50 p-3 rounded-lg"><p class="text-gray-400 text-xs">Address</p><p class="font-semibold">{{ detailOrder.delivery_address || '—' }}</p></div>
              <div class="bg-gray-50 p-3 rounded-lg"><p class="text-gray-400 text-xs">Date</p><p class="font-semibold">{{ formatDate(detailOrder.created_at) }}</p></div>
            </div>
            <div class="border border-gray-200 rounded-xl overflow-hidden">
              <div v-for="item in detailOrder.items" :key="item.id || item.product_name" class="flex justify-between px-4 py-2.5 border-b border-gray-100 last:border-0 text-sm">
                <span>{{ item.quantity }}× {{ item.product_name || item.name || 'Item' }}</span>
                <span class="font-bold">{{ parseFloat(item.subtotal || (item.quantity * item.price)).toFixed(2) }} SAR</span>
              </div>
            </div>
            <div class="space-y-1 text-sm">
              <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>{{ parseFloat(detailOrder.subtotal || 0).toFixed(2) }} SAR</span></div>
              <div class="flex justify-between"><span class="text-gray-500">VAT</span><span>{{ parseFloat(detailOrder.vat_amount || 0).toFixed(2) }} SAR</span></div>
              <div class="flex justify-between"><span class="text-gray-500">Delivery</span><span>{{ parseFloat(detailOrder.delivery_fee || 0).toFixed(2) }} SAR</span></div>
              <div v-if="detailOrder.discount_amount && parseFloat(detailOrder.discount_amount) > 0" class="flex justify-between text-red-500"><span>Discount</span><span>-{{ parseFloat(detailOrder.discount_amount).toFixed(2) }} SAR</span></div>
              <div class="flex justify-between font-bold text-base pt-2 border-t"><span>Total</span><span class="text-green-600">{{ parseFloat(detailOrder.total_amount || 0).toFixed(2) }} SAR</span></div>
            </div>
            <div v-if="detailOrder.notes" class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm text-yellow-800">📝 {{ detailOrder.notes }}</div>
            
            <!-- 🖨️ Print Receipt Button -->
            <button @click="printReceipt(detailOrder)" 
                    class="w-full py-3 bg-gray-800 text-white rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-black transition shadow-lg">
              <span>🖨️</span> طباعة الفاتورة (Print Receipt)
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Action / Status Update Modal -->
    <Transition name="fade">
      <div v-if="actionOrder" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4" @click.self="actionOrder = null">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl p-5 space-y-4">
          <h3 class="text-lg font-bold text-gray-800">Update Order {{ actionOrder.id }}</h3>
          <div class="space-y-2">
            <button v-for="s in nextStatuses(actionOrder.status)" :key="s.value" @click="updateStatus(s.value)"
                    class="w-full p-3 rounded-xl font-medium flex justify-between items-center transition"
                    :class="s.class">
              <span>{{ s.label }}</span><span>{{ s.icon }}</span>
            </button>
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700 mb-1.5 block">Assign Rider</label>
            <select v-model="selectedRider" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-green-500 outline-none">
              <option :value="null">— No rider —</option>
              <option v-for="r in riders" :key="r.id" :value="r.id">{{ r.name }} ({{ r.status }})</option>
            </select>
            <button @click="assignRider" class="mt-2 w-full py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">Assign Rider</button>
          </div>
          <button @click="actionOrder = null" class="w-full py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">Close</button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useAppData } from '@/composables/useAppData'
import { printOrderReceipt } from '@/utils/receiptGenerator'

const { orders, updateOrder, staff, settings, loadData } = useAppData()

const isRefreshing = ref(false)
const refreshData = async () => {
  isRefreshing.value = true
  await loadData(true)
  isRefreshing.value = false
}

// 🔊 Sound Notification for New Orders
const playNotificationSound = () => {
  const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3')
  audio.play().catch(e => console.log('Sound blocked by browser'))
}

watch(() => orders.value.length, (newCount, oldCount) => {
  if (newCount > oldCount && oldCount !== 0) {
    playNotificationSound()
    // Optional: browser notification
    if (Notification.permission === 'granted') {
      new Notification('New Order! 🍔', { body: `You have a new order in the queue.` })
    }
  }
})

onMounted(() => {
  if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
    Notification.requestPermission()
  }
})

const printReceipt = (order) => {
  printOrderReceipt(order, settings.value)
}

// ✅ LOW-07 FIX: Include lowercase 'rider' since StaffController now enforces lowercase roles
const riders = computed(() => staff.value.filter(s => ['rider', 'Rider', 'delivery'].includes(s.role)))
const getRiderName = (id) => staff.value.find(s => s.id === id)?.name || '—'

const allStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled']
const dateFilters = [
  { label: 'Today', value: 'today' },
  { label: '7 Days', value: '7days' },
  { label: '30 Days', value: '30days' },
  { label: 'All', value: 'all' },
]
const dateFilter = ref('all')
const statusFilter = ref('all')
const searchPhone = ref('')
const detailOrder = ref(null)
const actionOrder = ref(null)
const selectedRider = ref(null)

const dateFilteredOrders = computed(() => {
  let r = [...orders.value]
  const now = Date.now()
  if (dateFilter.value === 'today') r = r.filter(o => new Date(o.created_at).toDateString() === new Date().toDateString())
  else if (dateFilter.value === '7days') r = r.filter(o => now - new Date(o.created_at) < 7 * 86400000)
  else if (dateFilter.value === '30days') r = r.filter(o => now - new Date(o.created_at) < 30 * 86400000)
  return r
})

const orderStats = computed(() => [
  { label: 'Total', value: dateFilteredOrders.value.length, color: 'text-gray-800' },
  { label: 'New', value: dateFilteredOrders.value.filter(o => o.status === 'pending').length, color: 'text-red-600' },
  { label: 'Preparing', value: dateFilteredOrders.value.filter(o => o.status === 'preparing').length, color: 'text-blue-600' },
  { label: 'Out for Del.', value: dateFilteredOrders.value.filter(o => o.status === 'out_for_delivery').length, color: 'text-orange-600' },
  { label: 'Delivered', value: dateFilteredOrders.value.filter(o => o.status === 'delivered').length, color: 'text-green-600' },
  { label: 'Cancelled', value: dateFilteredOrders.value.filter(o => o.status === 'cancelled').length, color: 'text-gray-400' },
])

const filteredOrders = computed(() => {
  let r = [...dateFilteredOrders.value]
  if (statusFilter.value !== 'all') r = r.filter(o => o.status === statusFilter.value)
  if (searchPhone.value.trim()) {
    const q = searchPhone.value.toLowerCase()
    r = r.filter(o => String(o.id).includes(q) || o.customer_phone?.includes(q) || o.customer_name?.toLowerCase().includes(q))
  }
  return r.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
})

const statusBadge = (s) => {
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

const formatDate = (d) => {
  if (!d) return '—'
  const dt = new Date(d)
  return dt.toLocaleDateString() + ' ' + dt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
}

const nextStatuses = (current) => {
  const flow = [
    { value: 'confirmed', label: 'Confirm Order', icon: '✅', class: 'bg-blue-50 text-blue-700 hover:bg-blue-100' },
    { value: 'preparing', label: 'Mark Preparing', icon: '🔥', class: 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' },
    { value: 'ready', label: 'Mark Ready', icon: '🍽️', class: 'bg-purple-50 text-purple-700 hover:bg-purple-100' },
    { value: 'out_for_delivery', label: 'Out for Delivery', icon: '🛵', class: 'bg-orange-50 text-orange-700 hover:bg-orange-100' },
    { value: 'delivered', label: 'Mark Delivered', icon: '🏠', class: 'bg-green-50 text-green-700 hover:bg-green-100' },
    { value: 'cancelled', label: 'Cancel Order', icon: '🚫', class: 'bg-red-50 text-red-700 hover:bg-red-100' },
  ]
  const idx = allStatuses.indexOf(current)
  return flow.filter(f => allStatuses.indexOf(f.value) > idx || f.value === 'cancelled')
}

const openDetail = (order) => { detailOrder.value = order }
const openAction = (order) => { actionOrder.value = order; selectedRider.value = order.rider_id || null }
const updateStatus = (s) => { updateOrder(actionOrder.value.id, { status: s }); actionOrder.value = null }
const assignRider = () => { updateOrder(actionOrder.value.id, { rider_id: selectedRider.value }); actionOrder.value = null }
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>