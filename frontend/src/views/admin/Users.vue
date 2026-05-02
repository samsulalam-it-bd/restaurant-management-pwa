<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">User Management</h1>
        <p class="text-sm text-gray-500 mt-1">{{ users.length }} registered users</p>
      </div>
      <div class="flex gap-2">
        <button @click="exportCSV" class="bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl hover:bg-gray-50 transition text-sm font-medium flex items-center gap-2">
          📥 Export CSV
        </button>
      </div>
    </div>

    <!-- Search -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-3">
      <div class="relative flex-1">
        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input v-model="search" type="text" placeholder="Search by name, email, or phone..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm">
      </div>
      <div class="text-sm text-gray-500 self-center">{{ selected.length }} selected</div>
    </div>

    <!-- Bulk Actions -->
    <div v-if="selected.length > 0" class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3 flex-wrap">
      <span class="text-sm font-medium text-blue-700">{{ selected.length }} users selected</span>
      <button @click="bulkWhatsApp" class="px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition">💬 WhatsApp Selected</button>
      <button @click="selected = []" class="px-3 py-1.5 bg-white border border-blue-200 text-blue-600 text-xs font-medium rounded-lg hover:bg-blue-50 transition">Clear selection</button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
          <thead class="bg-gray-50 text-xs uppercase font-medium text-gray-500">
            <tr>
              <th class="px-4 py-3">
                <input type="checkbox" @change="toggleAll" :checked="selected.length === filteredUsers.length && filteredUsers.length > 0" class="w-4 h-4 rounded">
              </th>
              <th class="px-4 py-3">Customer</th>
              <th class="px-4 py-3">Phone / WhatsApp</th>
              <th class="px-4 py-3">Orders</th>
              <th class="px-4 py-3">Total Spent</th>
              <th class="px-4 py-3">Joined</th>
              <th class="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50 transition">
              <td class="px-4 py-3">
                <input type="checkbox" :value="user.id" v-model="selected" class="w-4 h-4 rounded text-green-600">
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ user.name?.charAt(0) || '?' }}
                  </div>
                  <div>
                    <p class="font-medium text-gray-800 flex items-center gap-1">
                      {{ user.name }}
                      <span v-if="user.is_special" title="Special Customer">⭐</span>
                    </p>
                    <p class="text-xs text-gray-400">{{ user.email || 'No email' }}</p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3">
                <a :href="`https://wa.me/${user.phone}`" target="_blank" class="text-green-600 hover:underline text-sm">{{ user.phone }}</a>
              </td>
              <td class="px-4 py-3 text-center font-bold text-gray-700">{{ user.total_orders || 0 }}</td>
              <td class="px-4 py-3 font-bold text-green-600">{{ Number(user.total_spent || 0).toFixed(2) }} SAR</td>
              <td class="px-4 py-3 text-xs text-gray-400">{{ formatDate(user.created_at) }}</td>
              <td class="px-4 py-3">
                <button @click="toggleSpecial(user)" :class="user.is_special ? 'text-yellow-500' : 'text-gray-300'" class="mr-2 text-lg hover:scale-110 transition" title="Mark special">⭐</button>
                <a :href="`https://wa.me/${user.phone}`" target="_blank" class="text-green-600 hover:underline text-xs font-medium mr-2">Chat</a>
              </td>
            </tr>
            <tr v-if="filteredUsers.length === 0">
              <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                <div class="text-4xl mb-2">👤</div>No users found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { users } = useAppData()

const search = ref('')
const selected = ref([])

const filteredUsers = computed(() => {
  const allUsers = users.value || []
  if (!search.value.trim()) return allUsers
  const q = search.value.toLowerCase()
  return allUsers.filter(u => 
    (u.name && u.name.toLowerCase().includes(q)) || 
    (u.email && u.email.toLowerCase().includes(q)) || 
    (u.phone && u.phone.includes(q))
  )
})

const formatDate = (d) => d ? new Date(d).toLocaleDateString() : '—'

const toggleAll = (e) => {
  selected.value = e.target.checked ? filteredUsers.value.map(u => u.id) : []
}

const toggleSpecial = (user) => {
  const idx = users.value.findIndex(u => u.id === user.id)
  if (idx !== -1) users.value[idx].is_special = !users.value[idx].is_special
}

const bulkWhatsApp = () => {
  const nums = selected.value.map(id => users.value.find(u => u.id === id)?.phone).filter(Boolean)
  if (nums.length > 0) {
    alert(`WhatsApp numbers selected:\n${nums.join('\n')}\n\nUse WhatsApp Marketing page to send bulk messages.`)
  }
}

const exportCSV = () => {
  const rows = [['Name', 'Email', 'Phone', 'Orders', 'Total Spent', 'Joined']]
  users.value.forEach(u => rows.push([
    u.name || '',
    u.email || '',
    u.phone || '',
    u.total_orders || 0,
    Number(u.total_spent || 0).toFixed(2),
    u.created_at ? new Date(u.created_at).toLocaleDateString() : ''
  ]))
  const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n')
  const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a'); a.href = url; a.download = 'customers.csv'; a.click()
  URL.revokeObjectURL(url)
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
