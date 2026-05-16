<template>
  <div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Category Management</h1>
        <p class="text-sm text-gray-500 mt-1">{{ categories.length }} categories — manage your menu sections</p>
      </div>
      <button @click="openModal()"
              class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Category
      </button>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
      <!-- Skeleton Loading -->
      <template v-if="!loaded && categories.length === 0">
        <div v-for="i in 5" :key="i" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <Skeleton width="100%" height="200px" className="aspect-square rounded-none"/>
          <div class="p-3 space-y-2">
            <Skeleton width="80%"/>
            <Skeleton width="40%" className="ml-auto"/>
          </div>
          <div class="flex border-t border-gray-100 p-2 gap-2">
            <Skeleton width="30%" height="1.5rem"/>
            <Skeleton width="30%" height="1.5rem"/>
            <Skeleton width="30%" height="1.5rem"/>
          </div>
        </div>
      </template>

      <div v-else v-for="(cat, idx) in categories" :key="cat.id"
           class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group transition hover:shadow-md"
           :class="!cat.is_active ? 'opacity-50' : ''">

        <!-- Image / Icon -->
        <div class="aspect-square bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center relative overflow-hidden">
          <img v-if="cat.image" :src="cat.image" class="w-full h-full object-cover" loading="lazy">
          <span v-else class="text-5xl">{{ cat.icon || '🍽️' }}</span>
          <!-- Order badge -->
          <span class="absolute top-2 left-2 text-xs bg-white/90 text-gray-600 rounded-full px-2 py-0.5 font-bold shadow">#{{ idx + 1 }}</span>
          <!-- Active badge -->
          <span class="absolute top-2 right-2 text-xs rounded-full px-2 py-0.5 font-bold"
                :class="cat.is_active ? 'bg-green-500 text-white' : 'bg-gray-400 text-white'">
            {{ cat.is_active ? '✓' : '✕' }}
          </span>
        </div>

        <!-- Info -->
        <div class="p-3">
          <p class="font-semibold text-gray-800 text-sm truncate">{{ cat.name_en }}</p>
          <p class="text-xs text-gray-500 text-right" dir="rtl">{{ cat.name_ar }}</p>
        </div>

        <!-- Actions -->
        <div class="flex border-t border-gray-100">
          <button @click="toggleCategory(cat)"
                  :class="cat.is_active ? 'text-green-600 hover:bg-green-50' : 'text-gray-400 hover:bg-gray-50'"
                  class="flex-1 py-2 text-xs font-medium transition">
            {{ cat.is_active ? 'Active' : 'Inactive' }}
          </button>
          <button @click="openModal(cat)" class="flex-1 py-2 text-xs font-medium text-blue-600 hover:bg-blue-50 transition border-x border-gray-100">Edit</button>
          <button @click="deleteCat(cat.id)" class="flex-1 py-2 text-xs font-medium text-red-500 hover:bg-red-50 transition">Delete</button>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="categories.length === 0" class="col-span-full bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center text-gray-400">
        <div class="text-5xl mb-3">🏷️</div>
        <p>No categories yet. Add your first one!</p>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
          <div class="flex justify-between items-center p-6 border-b">
            <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Category' : 'Add Category' }}</h3>
            <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500 text-xl">&times;</button>
          </div>

          <div class="p-6 space-y-4">
            <!-- Image Upload -->
            <div>
              <label class="field-label">Category Image (Optional)</label>
              <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer hover:border-green-400 transition overflow-hidden bg-gray-50 relative group"
                     @click="!form.image && $refs.catImg.click()">
                  <img v-if="form.image" :src="form.image" class="w-full h-full object-cover">
                  <span v-else-if="form.icon" class="text-3xl">{{ form.icon }}</span>
                  <span v-else class="text-gray-400 text-2xl">📷</span>
                  <!-- Remove image overlay -->
                  <div v-if="form.image" @click.stop="form.image = null" 
                       class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">
                    Remove
                  </div>
                </div>
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-700 mb-2">Upload or use emoji icon</p>
                  <input v-model="form.icon" type="text" class="field-input" placeholder="e.g. 🍔">
                  <input ref="catImg" type="file" accept="image/*" class="hidden" @change="handleCatImg">
                </div>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Name (English) *</label>
                <input v-model="form.name_en" type="text" required class="field-input" placeholder="Burger">
              </div>
              <div>
                <label class="field-label">الاسم (عربي) *</label>
                <input v-model="form.name_ar" type="text" required dir="rtl" class="field-input text-right" placeholder="برجر">
              </div>
            </div>

            <div>
              <label class="field-label">Display Order</label>
              <input v-model.number="form.order" type="number" min="1" class="field-input">
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
              <input type="checkbox" v-model="form.is_active" id="catActive" class="w-4 h-4 text-green-600 rounded cursor-pointer">
              <label for="catActive" class="text-sm text-gray-700 font-medium cursor-pointer">Active (show in menu)</label>
            </div>

            <div class="flex gap-3 pt-2">
              <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
              <button @click="saveCategory" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 active:scale-95 transition shadow-md">
                {{ isEditing ? 'Update' : 'Add Category' }}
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
import Skeleton from '@/components/Skeleton.vue'

const { categories, addCategory, updateCategory, deleteCategory: removeCategory, loaded } = useAppData()

const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)

const emptyForm = () => ({
  name_en: '', name_ar: '', icon: '🍽️', image: null, order: categories.value.length + 1, is_active: true
})
const form = ref(emptyForm())

const handleCatImg = (e) => {
  const f = e.target.files[0]
  if (!f) return
  const r = new FileReader()
  r.onload = ev => { form.value.image = ev.target.result }
  r.readAsDataURL(f)
}

const openModal = (cat = null) => {
  if (cat) {
    isEditing.value = true
    editingId.value = cat.id
    form.value = { ...cat }
  } else {
    isEditing.value = false
    editingId.value = null
    form.value = emptyForm()
  }
  showModal.value = true
}

const closeModal = () => { showModal.value = false }

const saveCategory = () => {
  if (!form.value.name_en.trim()) return
  if (isEditing.value) {
    updateCategory(editingId.value, { ...form.value })
  } else {
    addCategory({ ...form.value })
  }
  closeModal()
}

const toggleCategory = (cat) => {
  updateCategory(cat.id, { is_active: !cat.is_active })
}

const deleteCat = (id) => {
  if (confirm('Delete this category? Products in this category will be deactivated.')) {
    removeCategory(id)
  }
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
