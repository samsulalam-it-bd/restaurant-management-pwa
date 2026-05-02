<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Combo Offers</h1>
        <p class="text-sm text-gray-500 mt-1">Create meal deals & bundle discounts</p>
      </div>
      <button @click="openModal()" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Combo
      </button>
    </div>

    <!-- Combos Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="combo in combos" :key="combo.id"
           class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"
           :class="!combo.is_active ? 'opacity-60' : ''">
        <div class="h-36 bg-gradient-to-br from-amber-400 to-orange-500 relative flex items-center justify-center overflow-hidden">
          <img v-if="combo.image" :src="combo.image" class="absolute inset-0 w-full h-full object-cover opacity-60">
          <div class="relative text-center text-white">
            <p class="text-4xl mb-1">🎁</p>
            <p class="font-black text-xl">{{ combo.name_en }}</p>
          </div>
          <span class="absolute top-3 right-3 text-xs px-2 py-1 rounded-full font-bold"
                :class="combo.is_active ? 'bg-green-400/90 text-white' : 'bg-gray-400/90 text-white'">
            {{ combo.is_active ? 'Active' : 'Inactive' }}
          </span>
        </div>
        <div class="p-4">
          <p class="text-sm text-gray-600 mb-3">{{ combo.description_en }}</p>
          <div class="flex items-baseline gap-2 mb-3">
            <span class="text-2xl font-black text-green-600">{{ combo.combo_price }} SAR</span>
            <span class="text-sm text-gray-400 line-through">{{ combo.regular_total }} SAR</span>
            <span v-if="combo.regular_total > combo.combo_price" class="text-xs text-red-500 font-bold">
              -{{ Math.round((1 - combo.combo_price / combo.regular_total) * 100) }}%
            </span>
          </div>
          <div class="text-xs text-gray-500 mb-4">
            Products: {{ combo.product_ids?.length || 0 }} items
          </div>
          <div class="flex gap-2">
            <button @click="toggleCombo(combo)" :class="combo.is_active ? 'bg-green-50 text-green-600' : 'bg-gray-50 text-gray-500'" class="flex-1 py-2 text-xs font-medium rounded-lg transition">
              {{ combo.is_active ? '✓ Active' : '○ Inactive' }}
            </button>
            <button @click="openModal(combo)" class="flex-1 py-2 text-xs font-medium bg-blue-50 text-blue-600 rounded-lg transition hover:bg-blue-100">Edit</button>
            <button @click="removeCombo(combo.id)" class="flex-1 py-2 text-xs font-medium bg-red-50 text-red-500 rounded-lg transition hover:bg-red-100">Delete</button>
          </div>
        </div>
      </div>

      <div v-if="combos.length === 0" class="col-span-full bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center text-gray-400">
        <div class="text-5xl mb-3">🎁</div>
        <p>No combos yet. Create your first bundle deal!</p>
      </div>
    </div>

    <!-- Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-y-auto max-h-[90vh]">
          <div class="flex justify-between items-center p-5 border-b">
            <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Combo' : 'Add Combo' }}</h3>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>
          <div class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Name (EN) *</label>
                <input v-model="form.name_en" type="text" class="field-input" placeholder="Family Meal">
              </div>
              <div>
                <label class="field-label">الاسم (AR)</label>
                <input v-model="form.name_ar" type="text" dir="rtl" class="field-input text-right" placeholder="وجبة العائلة">
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Description (EN)</label>
                <input v-model="form.description_en" type="text" class="field-input" placeholder="Burger + Pizza + Drinks">
              </div>
              <div>
                <label class="field-label">الوصف (AR)</label>
                <input v-model="form.description_ar" type="text" dir="rtl" class="field-input text-right">
              </div>
            </div>

            <!-- Image -->
            <div>
              <label class="field-label">Combo Image (Optional)</label>
              <div class="border-2 border-dashed border-gray-300 rounded-xl text-center cursor-pointer hover:border-green-400 transition overflow-hidden"
                   @click="$refs.comboImg.click()">
                <img v-if="form.image" :src="form.image" class="w-full h-28 object-cover">
                <div v-else class="py-6 text-gray-400 text-sm">📸 Click to upload</div>
                <input ref="comboImg" type="file" accept="image/*" class="hidden" @change="handleComboImg">
              </div>
            </div>

            <!-- Select Products -->
            <div>
              <label class="field-label">Select Products *</label>
              <div class="max-h-48 overflow-y-auto border border-gray-200 rounded-xl divide-y divide-gray-100">
                <label v-for="p in products" :key="p.id" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 cursor-pointer">
                  <input type="checkbox" :value="p.id" v-model="form.product_ids" class="w-4 h-4 text-green-600 rounded" @change="calcTotal">
                  <span class="flex-1 text-sm">{{ p.name_en }}</span>
                  <span class="text-xs font-bold text-gray-500">{{ p.sale_price || p.regular_price }} SAR</span>
                </label>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Regular Total (SAR)</label>
                <input v-model.number="form.regular_total" type="number" step="0.5" class="field-input bg-gray-50" readonly>
                <p class="text-xs text-gray-400 mt-1">Auto-calculated from selected products</p>
              </div>
              <div>
                <label class="field-label">Combo Price (SAR) *</label>
                <input v-model.number="form.combo_price" type="number" step="0.5" min="0" class="field-input">
              </div>
            </div>

            <div v-if="form.regular_total > 0 && form.combo_price < form.regular_total" class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
              <p class="text-green-700 font-bold">Customer saves: {{ (form.regular_total - form.combo_price).toFixed(2) }} SAR ({{ Math.round((1 - form.combo_price / form.regular_total) * 100) }}% off)</p>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
              <input type="checkbox" v-model="form.is_active" id="comboActive" class="w-4 h-4 text-green-600 rounded cursor-pointer">
              <label for="comboActive" class="text-sm text-gray-700 font-medium cursor-pointer">Active</label>
            </div>

            <div class="flex gap-3">
              <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
              <button @click="saveCombo" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow-md">
                {{ isEditing ? 'Update' : 'Add Combo' }}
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

const { combos, products, addCombo, updateCombo, deleteCombo } = useAppData()

const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)

const emptyForm = () => ({ name_en: '', name_ar: '', description_en: '', description_ar: '', image: null, product_ids: [], combo_price: 0, regular_total: 0, is_active: true })
const form = ref(emptyForm())

const handleComboImg = (e) => {
  const f = e.target.files[0]; if (!f) return
  const r = new FileReader(); r.onload = ev => { form.value.image = ev.target.result }; r.readAsDataURL(f)
}

const calcTotal = () => {
  form.value.regular_total = form.value.product_ids.reduce((sum, id) => {
    const p = products.value.find(p => p.id === id)
    return sum + (p ? (parseFloat(p.sale_price || p.regular_price)) : 0)
  }, 0)
}

const openModal = (c = null) => {
  if (c) { isEditing.value = true; editingId.value = c.id; form.value = { ...c, product_ids: [...(c.product_ids || [])] } }
  else { isEditing.value = false; editingId.value = null; form.value = emptyForm() }
  showModal.value = true
}
const closeModal = () => { showModal.value = false }

const saveCombo = () => {
  if (!form.value.name_en.trim()) return
  if (isEditing.value) updateCombo(editingId.value, { ...form.value })
  else addCombo({ ...form.value })
  closeModal()
}
const toggleCombo = (c) => updateCombo(c.id, { is_active: !c.is_active })
const removeCombo = (id) => { if (confirm('Delete this combo?')) deleteCombo(id) }
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
