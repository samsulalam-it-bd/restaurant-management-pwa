<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Staff & Riders</h1>
        <p class="text-sm text-gray-500 mt-1">{{ staff.length }} team members — manage roles and access</p>
      </div>
      <button @click="openModal()" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Staff
      </button>
    </div>

    <!-- Role Filter Tabs -->
    <div class="flex gap-2 flex-wrap">
      <button v-for="r in ['All', ...roles]" :key="r" @click="roleFilter = r"
              :class="roleFilter === r ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 border border-gray-200'"
              class="px-4 py-2 rounded-xl text-sm font-medium transition">{{ r }}</button>
    </div>

    <!-- Staff Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="member in filteredStaff" :key="member.id"
           class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white text-xl font-black flex-shrink-0 overflow-hidden">
            <img v-if="member.photo" :src="member.photo" class="w-full h-full object-cover">
            <span v-else>{{ member.name.charAt(0) }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <h3 class="font-bold text-gray-800 truncate">{{ member.name }}</h3>
            <p class="text-sm text-gray-500">{{ member.phone }}</p>
            <div class="flex items-center gap-2 mt-2">
              <span :class="roleBadge(member.role)" class="text-xs px-2 py-0.5 rounded-full font-bold">{{ member.role }}</span>
              <span v-if="member.role === 'Rider'" :class="statusBadge(member.status)" class="text-xs px-2 py-0.5 rounded-full font-bold">{{ member.status }}</span>
            </div>
          </div>
        </div>

        <!-- Rider Status Toggle -->
        <div v-if="member.role === 'Rider'" class="mt-4 flex gap-1.5">
          <button v-for="s in ['Online', 'Offline', 'Busy']" :key="s"
                  @click="updateStaff(member.id, { status: s })"
                  :class="member.status === s ? statusBadge(s) : 'bg-gray-100 text-gray-400'"
                  class="flex-1 py-1.5 text-xs font-medium rounded-lg transition">{{ s }}</button>
        </div>

        <div class="flex gap-2 mt-4">
          <button @click="openModal(member)" class="flex-1 py-2 bg-blue-50 text-blue-600 text-xs font-medium rounded-lg hover:bg-blue-100 transition">Edit</button>
          <button @click="removeMember(member.id)" class="flex-1 py-2 bg-red-50 text-red-500 text-xs font-medium rounded-lg hover:bg-red-100 transition">Remove</button>
        </div>
      </div>

      <div v-if="filteredStaff.length === 0" class="col-span-full bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center text-gray-400">
        <div class="text-5xl mb-3">👨‍💼</div>
        <p>No staff members found.</p>
      </div>
    </div>

    <!-- Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
          <div class="flex justify-between items-center p-5 border-b">
            <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Staff' : 'Add Staff Member' }}</h3>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>
          <div class="p-5 space-y-4">
            <!-- Photo -->
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center overflow-hidden cursor-pointer border-2 border-dashed border-gray-300 hover:border-green-400 transition"
                   @click="$refs.staffPhoto.click()">
                <img v-if="form.photo" :src="form.photo" class="w-full h-full object-cover">
                <span v-else class="text-gray-400 text-2xl">📷</span>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-700">Profile Photo</p>
                <p class="text-xs text-gray-400">Click to upload</p>
              </div>
              <input ref="staffPhoto" type="file" accept="image/*" class="hidden" @change="handlePhoto">
            </div>

            <div>
              <label class="field-label">Full Name *</label>
              <input v-model="form.name" type="text" class="field-input" placeholder="Ahmed Ali">
            </div>
            <div>
              <label class="field-label">Phone Number *</label>
              <input v-model="form.phone" type="tel" class="field-input" placeholder="0501234567">
            </div>
            <div>
              <label class="field-label">Email Address *</label>
              <input v-model="form.email" type="email" class="field-input" placeholder="rider@restaurant.sa">
            </div>
            <div v-if="!isEditing">
              <label class="field-label">Password *</label>
              <input v-model="form.password" type="password" class="field-input" placeholder="••••••••">
            </div>
            <div>
              <label class="field-label">Role *</label>
              <select v-model="form.role" class="field-input bg-white">
                <option v-for="r in roles" :key="r" :value="r">{{ r }}</option>
              </select>
            </div>

            <div class="flex gap-3">
              <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
              <button @click="saveMember" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow-md">
                {{ isEditing ? 'Update' : 'Add Member' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { staff, addStaff, updateStaff, deleteStaff } = useAppData()

const roles = ['Mother Admin', 'Manager', 'Order Acceptor', 'Rider', 'Marketing']
const roleFilter = ref('All')
const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)

const filteredStaff = computed(() => roleFilter.value === 'All' ? staff.value : staff.value.filter(s => s.role === roleFilter.value))

const roleBadge = (role) => {
  const m = { 'Mother Admin': 'bg-purple-100 text-purple-700', Manager: 'bg-blue-100 text-blue-700', 'Order Acceptor': 'bg-yellow-100 text-yellow-700', Rider: 'bg-green-100 text-green-700', Marketing: 'bg-pink-100 text-pink-700' }
  return m[role] || 'bg-gray-100 text-gray-500'
}
const statusBadge = (s) => {
  const m = { Online: 'bg-green-500 text-white', Offline: 'bg-gray-400 text-white', Busy: 'bg-yellow-500 text-white' }
  return m[s] || 'bg-gray-100 text-gray-500'
}

const emptyForm = () => ({ name: '', email: '', phone: '', password: '', photo: null, role: 'Rider', status: 'Online' })
const form = ref(emptyForm())

const handlePhoto = (e) => {
  const f = e.target.files[0]; if (!f) return
  const r = new FileReader(); r.onload = ev => { form.value.photo = ev.target.result }; r.readAsDataURL(f)
}

const openModal = (m = null) => {
  if (m) { isEditing.value = true; editingId.value = m.id; form.value = { ...m } }
  else { isEditing.value = false; editingId.value = null; form.value = emptyForm() }
  showModal.value = true
}
const closeModal = () => { showModal.value = false }

const saveMember = () => {
  if (!form.value.name.trim()) return
  if (isEditing.value) updateStaff(editingId.value, { ...form.value })
  else addStaff({ ...form.value })
  closeModal()
}
const removeMember = (id) => { if (confirm('Remove this team member?')) deleteStaff(id) }
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
