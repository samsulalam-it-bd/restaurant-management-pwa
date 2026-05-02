<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Promo Codes</h1>
        <p class="text-sm text-gray-500 mt-1">Manage discount codes and offers</p>
      </div>
      <button @click="openModal()" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Promo Code
      </button>
    </div>

    <!-- Promo Codes List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
          <thead class="bg-gray-50 text-xs uppercase font-medium text-gray-500">
            <tr>
              <th class="px-5 py-3">Code</th>
              <th class="px-5 py-3">Discount</th>
              <th class="px-5 py-3">Min. Order</th>
              <th class="px-5 py-3">Usage</th>
              <th class="px-5 py-3">Expiry</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="promo in promoCodes" :key="promo.id" class="hover:bg-gray-50 transition">
              <td class="px-5 py-3">
                <span class="font-mono font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-lg text-sm">{{ promo.code }}</span>
              </td>
              <td class="px-5 py-3 font-bold text-gray-800">
                {{ promo.type === 'percent' ? `${promo.discount}%` : `${promo.discount} SAR` }}
              </td>
              <td class="px-5 py-3 text-gray-500">{{ promo.min_order }} SAR</td>
              <td class="px-5 py-3">
                <div class="flex items-center gap-2">
                  <div class="flex-1 bg-gray-200 rounded-full h-1.5 max-w-20">
                    <div class="bg-green-500 h-1.5 rounded-full" :style="`width: ${Math.min(100, (promo.used_count / (promo.max_usage || 1)) * 100)}%`"></div>
                  </div>
                  <span class="text-xs text-gray-500">{{ promo.used_count }}/{{ promo.max_usage }}</span>
                </div>
              </td>
              <td class="px-5 py-3 text-xs text-gray-500">{{ promo.expiry || 'No expiry' }}</td>
              <td class="px-5 py-3">
                <button @click="togglePromo(promo)" :class="promo.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" class="px-2.5 py-1 rounded-full text-xs font-bold">
                  {{ promo.is_active ? 'Active' : 'Inactive' }}
                </button>
              </td>
              <td class="px-5 py-3 text-right">
                <button @click="openModal(promo)" class="text-blue-600 hover:underline font-medium text-xs mr-3">Edit</button>
                <button @click="removePromo(promo.id)" class="text-red-500 hover:underline font-medium text-xs">Delete</button>
              </td>
            </tr>
            <tr v-if="promoCodes.length === 0">
              <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                <div class="text-4xl mb-2">🎫</div>No promo codes yet.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
          <div class="flex justify-between items-center p-5 border-b">
            <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Promo Code' : 'New Promo Code' }}</h3>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>
          <div class="p-5 space-y-4">
            <div>
              <label class="field-label">Code Name *</label>
              <input v-model="form.code" type="text" class="field-input font-mono uppercase" placeholder="SAVE20" @input="form.code = form.code.toUpperCase()">
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Discount Type</label>
                <select v-model="form.type" class="field-input bg-white">
                  <option value="percent">Percentage (%)</option>
                  <option value="fixed">Fixed Amount (SAR)</option>
                </select>
              </div>
              <div>
                <label class="field-label">Discount Value *</label>
                <div class="flex items-center gap-1">
                  <input v-model.number="form.discount" type="number" step="0.5" min="0" class="field-input">
                  <span class="text-gray-500 font-medium flex-shrink-0">{{ form.type === 'percent' ? '%' : 'SAR' }}</span>
                </div>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Min. Order (SAR)</label>
                <input v-model.number="form.min_order" type="number" step="1" min="0" class="field-input">
              </div>
              <div>
                <label class="field-label">Max Usage</label>
                <input v-model.number="form.max_usage" type="number" step="1" min="1" class="field-input">
              </div>
            </div>
            <div>
              <label class="field-label">Expiry Date</label>
              <input v-model="form.expiry" type="date" class="field-input">
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
              <input type="checkbox" v-model="form.is_active" id="promoActive" class="w-4 h-4 text-green-600 rounded">
              <label for="promoActive" class="text-sm font-medium text-gray-700 cursor-pointer">Active</label>
            </div>
            <div class="flex gap-3">
              <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
              <button @click="savePromo" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow-md">
                {{ isEditing ? 'Update' : 'Create Code' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { promoCodes, addPromoCode, updatePromoCode, deletePromoCode } = useAppData()

const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)

const emptyForm = () => ({ code: '', type: 'percent', discount: 10, min_order: 0, max_usage: 100, expiry: '', is_active: true })
const form = ref(emptyForm())

const openModal = (p = null) => {
  if (p) { isEditing.value = true; editingId.value = p.id; form.value = { ...p } }
  else { isEditing.value = false; editingId.value = null; form.value = emptyForm() }
  showModal.value = true
}
const closeModal = () => { showModal.value = false }

const savePromo = () => {
  if (!form.value.code.trim()) return
  if (isEditing.value) updatePromoCode(editingId.value, { ...form.value })
  else addPromoCode({ ...form.value })
  closeModal()
}
const togglePromo = (p) => updatePromoCode(p.id, { is_active: !p.is_active })
const removePromo = (id) => { if (confirm('Delete this promo code?')) deletePromoCode(id) }
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
