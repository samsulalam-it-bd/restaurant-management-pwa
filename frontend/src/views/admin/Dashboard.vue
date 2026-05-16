<template>
  <div class="space-y-6">

    <!-- Loading Skeleton -->
    <div v-if="!loaded" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="n in 4" :key="n" class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 animate-pulse h-24"></div>
    </div>

    <!-- Quick Stats -->
    <div v-else class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="stat in quickStats" :key="stat.label"
           class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex flex-col gap-2 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start">
          <div>
            <p class="text-xs text-gray-500 font-medium">{{ stat.label }}</p>
            <h3 class="text-2xl font-black text-gray-800 mt-1">{{ stat.value }}</h3>
          </div>
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0" :class="stat.bg">{{ stat.icon }}</div>
        </div>
        <p class="text-xs font-medium" :class="stat.changeColor">{{ stat.change }}</p>
      </div>
    </div>

    <!-- Date Filter -->
    <div class="flex gap-2 flex-wrap">
      <button v-for="d in dateFilters" :key="d.value" @click="dateFilter = d.value"
              :class="dateFilter === d.value ? 'bg-green-600 text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200'"
              class="px-4 py-2 rounded-xl text-sm font-medium transition">{{ d.label }}</button>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Sales Line Chart -->
      <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-semibold text-gray-800">📈 Sales Overview</h3>
          <span class="text-xs text-gray-400">{{ filteredOrders.length }} orders in period</span>
        </div>
        <div v-if="!loaded" class="h-44 animate-pulse bg-gray-100 rounded-xl"></div>
        <canvas v-else ref="salesChart" height="180"></canvas>
      </div>

      <!-- Orders by Category Pie -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">🥧 By Category</h3>
        <div v-if="!loaded" class="h-44 animate-pulse bg-gray-100 rounded-xl"></div>
        <canvas v-else ref="pieChart" height="180"></canvas>
      </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      <!-- Top Products -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">🏆 Top Products</h3>
        <div v-if="!loaded" class="space-y-3">
          <div v-for="n in 3" :key="n" class="h-8 bg-gray-100 rounded-lg animate-pulse"></div>
        </div>
        <div v-else-if="topProducts.length === 0" class="text-center py-8">
          <p class="text-4xl mb-2">🍽️</p>
          <p class="text-gray-400 text-sm">No order data yet — orders will show here once placed.</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="(p, i) in topProducts" :key="p.name" class="flex items-center gap-3">
            <span class="w-7 h-7 rounded-full text-xs font-black flex items-center justify-center flex-shrink-0"
                  :class="i === 0 ? 'bg-yellow-400 text-white' : i === 1 ? 'bg-gray-400 text-white' : i === 2 ? 'bg-orange-400 text-white' : 'bg-gray-100 text-gray-500'">
              {{ i + 1 }}
            </span>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-800 truncate">{{ p.name }}</p>
              <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
                <div class="bg-green-500 h-1.5 rounded-full transition-all" :style="`width: ${(p.count / (topProducts[0]?.count || 1)) * 100}%`"></div>
              </div>
            </div>
            <span class="text-sm font-bold text-gray-600 flex-shrink-0">{{ p.count }}x</span>
          </div>
        </div>
      </div>

      <!-- Recent Orders -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex justify-between items-center mb-4">
          <h3 class="font-semibold text-gray-800">🕐 Recent Orders</h3>
          <router-link to="/admin/orders" class="text-xs text-green-600 hover:underline font-medium">View All →</router-link>
        </div>
        <div v-if="!loaded" class="space-y-3">
          <div v-for="n in 4" :key="n" class="h-12 bg-gray-100 rounded-lg animate-pulse"></div>
        </div>
        <div v-else-if="recentOrders.length === 0" class="text-center py-8">
          <p class="text-3xl mb-2">📭</p>
          <p class="text-gray-400 text-sm">No orders yet.</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="order in recentOrders" :key="order.id"
               class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0">
            <div class="w-9 h-9 rounded-full bg-green-50 flex items-center justify-center text-green-600 font-bold text-sm flex-shrink-0">
              {{ (order.customer_name || '?').charAt(0).toUpperCase() }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-800 truncate">{{ order.customer_name || 'Guest' }}</p>
              <p class="text-xs text-gray-400">{{ (order.items?.length || 0) }} items · {{ formatDate(order.created_at) }}</p>
            </div>
            <div class="text-right flex-shrink-0">
              <p class="text-sm font-bold text-gray-800">{{ parseFloat(order.total_amount || 0).toFixed(0) }} SAR</p>
              <span :class="statusBadge(order.status)" class="text-xs px-2 py-0.5 rounded-full font-bold">{{ order.status }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Live Counters -->
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl p-5 text-white shadow-lg">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold">⚡ Live Status</h3>
        <div class="flex items-center gap-2">
          <div class="w-2 h-2 bg-green-300 rounded-full animate-pulse"></div>
          <span class="text-xs text-green-100">Auto-refreshes</span>
        </div>
      </div>
      <div class="grid grid-cols-3 gap-4 text-center">
        <div class="bg-white/10 rounded-xl py-4">
          <p class="text-3xl font-black">{{ liveStats.activeOrders }}</p>
          <p class="text-xs text-green-100 mt-1">Active Orders</p>
        </div>
        <div class="bg-white/10 rounded-xl py-4">
          <p class="text-3xl font-black">{{ liveStats.todayOrders }}</p>
          <p class="text-xs text-green-100 mt-1">Today's Orders</p>
        </div>
        <div class="bg-white/10 rounded-xl py-4">
          <p class="text-3xl font-black">{{ liveStats.onlineRiders }}</p>
          <p class="text-xs text-green-100 mt-1">Online Riders</p>
        </div>
      </div>
      <!-- Today Revenue Bar -->
      <div class="mt-4 bg-white/10 rounded-xl px-4 py-3 flex items-center justify-between">
        <span class="text-sm text-green-100">Today's Revenue</span>
        <span class="text-lg font-black">{{ liveStats.todayRevenue.toFixed(2) }} SAR</span>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue'
import { Chart, registerables } from 'chart.js'
import { useAppData } from '@/composables/useAppData'
Chart.register(...registerables)

const { orders, products, categories, staff, users, loaded, loadData } = useAppData()

const salesChart = ref(null)
const pieChart = ref(null)
let salesChartInstance = null
let pieChartInstance = null

const dateFilters = [
  { label: 'Today', value: 'today' },
  { label: '7 Days', value: '7days' },
  { label: '30 Days', value: '30days' },
]
const dateFilter = ref('today') // ✅ BUG-02 FIX: Default to today so admin sees current data immediately

// ✅ BUG-02 FIX: Robust date comparison using local date string (avoids timezone issues)
const isSameDay = (dateStr, targetDate = new Date()) => {
  if (!dateStr) return false
  const d = new Date(dateStr)
  return (
    d.getFullYear() === targetDate.getFullYear() &&
    d.getMonth() === targetDate.getMonth() &&
    d.getDate() === targetDate.getDate()
  )
}

// ✅ BUG-02 FIX: Use isSameDay for reliable Today filtering
const filteredOrders = computed(() => {
  const now = Date.now()
  const all = orders.value || []
  if (dateFilter.value === 'today') return all.filter(o => isSameDay(o.created_at))
  if (dateFilter.value === '7days') return all.filter(o => now - new Date(o.created_at).getTime() < 7 * 86400000)
  return all.filter(o => now - new Date(o.created_at).getTime() < 30 * 86400000)
})

const todayOrdersList = computed(() =>
  (orders.value || []).filter(o => isSameDay(o.created_at))
)

// ── Quick Stats (fully reactive computed) ──
const quickStats = computed(() => {
  const all = orders.value || []
  const filtered = filteredOrders.value
  const delivered = filtered.filter(o => o.status === 'delivered')
  const revenue = delivered.reduce((s, o) => s + (parseFloat(o.total_amount) || 0), 0)
  const uniqueCustomers = new Set(all.map(o => o.customer_phone).filter(Boolean)).size
  const activeProds = (products.value || []).filter(p => p.is_active).length

  return [
    {
      label: 'Total Orders',
      value: filtered.length,
      icon: '📋',
      bg: 'bg-blue-50',
      change: `${todayOrdersList.value.length} today`,
      changeColor: todayOrdersList.value.length > 0 ? 'text-blue-500' : 'text-gray-400',
    },
    {
      label: 'Revenue',
      value: `${revenue.toFixed(2)} SAR`,
      icon: '💰',
      bg: 'bg-green-50',
      change: `From ${delivered.length} delivered`,
      changeColor: revenue > 0 ? 'text-green-500' : 'text-gray-400',
    },
    {
      label: 'Products',
      value: activeProds,
      icon: '📦',
      bg: 'bg-orange-50',
      change: `${(products.value || []).length} total`,
      changeColor: 'text-orange-400',
    },
    {
      label: 'Customers',
      value: uniqueCustomers || (users.value || []).length,
      icon: '👥',
      bg: 'bg-purple-50',
      change: `Unique users`,
      changeColor: 'text-purple-500',
    },
  ]
})

const recentOrders = computed(() =>
  [...(orders.value || [])].sort((a, b) => new Date(b.created_at) - new Date(a.created_at)).slice(0, 6)
)

const topProducts = computed(() => {
  const map = {}
  ;(orders.value || []).forEach(o => {
    ;(o.items || []).forEach(item => {
      const name = item.product_name || item.name || 'Unknown'
      map[name] = (map[name] || 0) + (item.quantity || 1)
    })
  })
  return Object.entries(map)
    .map(([name, count]) => ({ name, count }))
    .sort((a, b) => b.count - a.count)
    .slice(0, 5)
})

const liveStats = computed(() => {
  const all = orders.value || []
  return {
    activeOrders: all.filter(o => ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery'].includes(o.status)).length,
    todayOrders: all.filter(o => isSameDay(o.created_at)).length,
    onlineRiders: (staff.value || []).filter(s => s.role === 'delivery' && s.is_active).length,
    // ✅ BUG-02 FIX: Count all today's delivered orders for revenue, not just the filtered view
    todayRevenue: all
      .filter(o => o.status === 'delivered' && isSameDay(o.created_at))
      .reduce((s, o) => s + (parseFloat(o.total_amount) || 0), 0),
  }
})

// ── Helpers ──
const statusBadge = (s) => {
  const m = {
    pending: 'bg-red-100 text-red-600',
    confirmed: 'bg-blue-100 text-blue-600',
    preparing: 'bg-yellow-100 text-yellow-600',
    ready: 'bg-purple-100 text-purple-600',
    out_for_delivery: 'bg-orange-100 text-orange-600',
    delivered: 'bg-green-100 text-green-600',
    cancelled: 'bg-gray-100 text-gray-500',
  }
  return m[s] || 'bg-gray-100 text-gray-500'
}

const formatDate = (d) => {
  if (!d) return ''
  const dt = new Date(d)
  return dt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
}

// ── Charts ──
const buildCharts = () => {
  if (!salesChart.value || !pieChart.value) return

  // Sales chart
  const filtered = filteredOrders.value
  const days = dateFilter.value === 'today' ? 24 : dateFilter.value === '7days' ? 7 : 30
  const labels = []
  const data = []
  for (let i = days - 1; i >= 0; i--) {
    const d = new Date()
    if (dateFilter.value === 'today') {
      d.setHours(d.getHours() - i)
      labels.push(`${d.getHours()}:00`)
      data.push(filtered
        .filter(o => {
          const od = new Date(o.created_at)
          return od.getHours() === d.getHours() && od.toDateString() === new Date().toDateString()
        })
        .reduce((s, o) => s + (parseFloat(o.total_amount) || 0), 0))
    } else {
      d.setDate(d.getDate() - i)
      labels.push(d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' }))
      data.push(filtered
        .filter(o => new Date(o.created_at).toDateString() === d.toDateString())
        .reduce((s, o) => s + (parseFloat(o.total_amount) || 0), 0))
    }
  }

  if (salesChartInstance) { salesChartInstance.destroy(); salesChartInstance = null }
  salesChartInstance = new Chart(salesChart.value, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Revenue (SAR)',
        data,
        borderColor: '#16a34a',
        backgroundColor: 'rgba(22,163,74,0.08)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#16a34a',
        pointRadius: 4,
        pointHoverRadius: 6,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { callback: v => v + ' SAR' } },
        x: { grid: { display: false }, ticks: { maxRotation: 45, maxTicksLimit: 8 } }
      }
    }
  })

  // Pie chart by category
  const catCounts = {}
  ;(orders.value || []).forEach(o => {
    ;(o.items || []).forEach(item => {
      const itemName = item.product_name || item.name || ''
      const prod = (products.value || []).find(p =>
        p.name_en === itemName || p.name_ar === itemName || p.id == item.product_id
      )
      const catName = prod
        ? ((categories.value || []).find(c => c.id === prod.category_id)?.name_en || 'Other')
        : 'Other'
      catCounts[catName] = (catCounts[catName] || 0) + (item.quantity || 1)
    })
  })
  const pieLabels = Object.keys(catCounts)
  const pieData = Object.values(catCounts)
  const colors = ['#16a34a', '#3b82f6', '#f97316', '#a855f7', '#ec4899', '#eab308', '#14b8a6']

  if (pieChartInstance) { pieChartInstance.destroy(); pieChartInstance = null }
  pieChartInstance = new Chart(pieChart.value, {
    type: 'doughnut',
    data: {
      labels: pieLabels.length ? pieLabels : ['No Data'],
      datasets: [{
        data: pieData.length ? pieData : [1],
        backgroundColor: colors,
        borderWidth: 2,
        borderColor: '#fff'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } } }
    }
  })
}

// Rebuild charts whenever data or filter changes
watch([dateFilter, loaded, () => (orders.value || []).length], async () => {
  if (loaded.value) {
    await nextTick()
    buildCharts()
  }
}, { immediate: false })

onMounted(async () => {
  // Force refresh data when Dashboard mounts
  await loadData(true)
  await nextTick()
  buildCharts()
  // ✅ BUG-02 FIX: No local interval needed — useAppData already polls every 15 seconds
})

onUnmounted(() => {
  salesChartInstance?.destroy()
  pieChartInstance?.destroy()
})
</script>