<template>
  <div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Slider Management</h1>
        <p class="text-sm text-gray-500 mt-1">Manage homepage hero sliders — drag to reorder</p>
      </div>
      <button @click="openModal()"
              class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Slider
      </button>
    </div>

    <!-- Sliders List -->
    <div class="space-y-4">
      <div v-if="sliders.length === 0" class="bg-white rounded-xl border border-dashed border-gray-300 p-12 text-center text-gray-400">
        <div class="text-5xl mb-3">🖼️</div>
        <p>No sliders yet. Add your first slider!</p>
      </div>

      <div v-for="(slider, idx) in sliders" :key="slider.id"
           class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Preview Bar -->
        <div class="h-24 relative flex items-center px-6"
             :style="sliderBg(slider)">
          <img v-if="slider.image" :src="slider.image" class="absolute inset-0 w-full h-full object-cover opacity-40">
          <div class="relative z-10">
            <p class="text-white font-bold text-lg drop-shadow">{{ slider.title_en || 'Untitled Slider' }}</p>
            <p class="text-white/80 text-sm">{{ slider.description_en }}</p>
          </div>
          <span class="absolute top-3 right-3 text-xs px-2 py-1 rounded-full font-bold"
                :class="slider.is_active ? 'bg-green-400/90 text-white' : 'bg-gray-400/90 text-white'">
            {{ slider.is_active ? 'Active' : 'Inactive' }}
          </span>
        </div>

        <!-- Controls -->
        <div class="flex items-center gap-3 px-4 py-3 border-t border-gray-100 flex-wrap">
          <span class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-1 rounded">#{{ idx + 1 }}</span>

          <!-- Reorder Buttons -->
          <div class="flex gap-1">
            <button @click="moveSlider(idx, -1)" :disabled="idx === 0"
                    class="w-7 h-7 flex items-center justify-center rounded border border-gray-200 hover:bg-gray-100 disabled:opacity-30 text-gray-600 transition text-xs">↑</button>
            <button @click="moveSlider(idx, 1)" :disabled="idx === sliders.length - 1"
                    class="w-7 h-7 flex items-center justify-center rounded border border-gray-200 hover:bg-gray-100 disabled:opacity-30 text-gray-600 transition text-xs">↓</button>
          </div>

          <!-- Toggle Active -->
          <button @click="toggleSlider(slider)"
                  :class="slider.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                  class="text-xs px-3 py-1.5 rounded-lg font-medium transition hover:opacity-80">
            {{ slider.is_active ? '✓ Active' : '○ Inactive' }}
          </button>

          <!-- Preview -->
          <button @click="previewSlider = slider"
                  class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 font-medium hover:bg-blue-100 transition">
            👁 Preview
          </button>

          <div class="ml-auto flex gap-2">
            <button @click="openModal(slider)"
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium hover:underline">Edit</button>
            <button @click="deleteSlider(slider.id)"
                    class="text-red-500 hover:text-red-700 text-sm font-medium hover:underline">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-y-auto max-h-[90vh]">
          <div class="flex justify-between items-center p-6 border-b sticky top-0 bg-white z-10">
            <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Slider' : 'Add New Slider' }}</h3>
            <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500 transition text-xl">&times;</button>
          </div>

          <div class="p-6 space-y-5">
            <!-- Image Upload -->
            <div>
              <label class="field-label">Slider Image</label>
              <div class="border-2 border-dashed border-gray-300 rounded-xl text-center cursor-pointer hover:border-green-400 transition overflow-hidden relative"
                   @click="$refs.sliderImg.click()" @dragover.prevent @drop.prevent="handleImgDrop">
                <img v-if="form.image" :src="form.image" class="w-full h-40 object-cover">
                <div v-else class="py-10 text-gray-400">
                  <div class="text-4xl mb-2">🖼️</div>
                  <p class="text-sm">Drag & drop or <span class="text-green-600">click to upload</span></p>
                  <p class="text-xs mt-1">Recommended: 1200×500px</p>
                </div>
                <input ref="sliderImg" type="file" accept="image/*" class="hidden" @change="handleImgUpload">
              </div>
              <button v-if="form.image" @click="form.image = null" class="text-xs text-red-500 mt-1 hover:underline">Remove image</button>
            </div>

            <!-- Bilingual Title -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Title (English)</label>
                <input v-model="form.title_en" type="text" class="field-input" placeholder="Special Burger">
              </div>
              <div>
                <label class="field-label">العنوان (عربي)</label>
                <input v-model="form.title_ar" type="text" class="field-input text-right" dir="rtl" placeholder="برجر سبيشل">
              </div>
            </div>

            <!-- Bilingual Description -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Description (EN)</label>
                <textarea v-model="form.description_en" rows="2" class="field-input resize-none" placeholder="Fresh Angus beef..."></textarea>
              </div>
              <div>
                <label class="field-label">الوصف (AR)</label>
                <textarea v-model="form.description_ar" rows="2" class="field-input resize-none text-right" dir="rtl" placeholder="لحم أنجوس طازج..."></textarea>
              </div>
            </div>

            <!-- Button & Link Logic -->
            <div class="space-y-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="field-label">Button Text</label>
                  <input v-model="form.button_text" type="text" class="field-input" placeholder="Order Now">
                </div>
                <div>
                  <label class="field-label">Link Action Type</label>
                  <select v-model="form.link_type" class="field-input bg-white">
                    <option value="none">No Action</option>
                    <option value="product">Link to Product</option>
                    <option value="category">Link to Category</option>
                    <option value="external">External / Custom Link</option>
                  </select>
                </div>
              </div>

              <!-- Conditional Selection based on Link Type -->
              <div v-if="form.link_type === 'product'">
                <label class="field-label">Select Product</label>
                <select v-model="form.link_id" class="field-input bg-white">
                  <option value="">-- Choose Product --</option>
                  <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name_en }} ({{ p.regular_price }} SAR)</option>
                </select>
              </div>

              <div v-if="form.link_type === 'category'">
                <label class="field-label">Select Category</label>
                <select v-model="form.link_id" class="field-input bg-white">
                  <option value="">-- Choose Category --</option>
                  <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name_en }}</option>
                </select>
              </div>

              <div v-if="form.link_type === 'external'">
                <label class="field-label">Custom Link (URL)</label>
                <input v-model="form.button_link" type="text" class="field-input" placeholder="https://example.com or /promo">
              </div>
            </div>

            <!-- BG Gradient -->
            <div>
              <label class="field-label">Background Gradient</label>
              <div class="grid grid-cols-3 gap-2">
                <button v-for="g in gradients" :key="g.value" @click="form.bg_gradient = g.value"
                        :class="[`bg-gradient-to-br ${g.value}`, form.bg_gradient === g.value ? 'ring-2 ring-offset-2 ring-gray-800' : '']"
                        class="h-10 rounded-lg transition"></button>
              </div>
            </div>

            <!-- Active Toggle -->
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
              <input type="checkbox" v-model="form.is_active" id="sliderActive" class="w-4 h-4 text-green-600 rounded border-gray-300 focus:ring-green-500 cursor-pointer">
              <label for="sliderActive" class="text-sm text-gray-700 font-medium cursor-pointer">Active (visible to users)</label>
            </div>

            <div class="flex gap-3 pt-2">
              <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
              <button @click="saveSlider" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 active:scale-95 transition shadow-md">
                {{ isEditing ? 'Update Slider' : 'Add Slider' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Preview Modal -->
    <Transition name="fade">
      <div v-if="previewSlider" class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" @click.self="previewSlider = null">
        <div class="bg-white rounded-2xl overflow-hidden w-full max-w-3xl shadow-2xl">
          <div class="flex justify-between items-center px-5 py-3 border-b">
            <h4 class="font-bold text-gray-800">Preview</h4>
            <button @click="previewSlider = null" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>
          <div class="relative h-64 flex items-center overflow-hidden"
               :style="sliderBg(previewSlider)">
            <img v-if="previewSlider.image" :src="previewSlider.image" class="absolute inset-0 w-full h-full object-cover opacity-50">
            <div class="relative z-10 px-10">
              <h2 class="text-white text-3xl font-black drop-shadow-lg">{{ previewSlider.title_en }}</h2>
              <p class="text-white/90 mt-2 text-lg">{{ previewSlider.description_en }}</p>
              <button class="mt-4 bg-white text-gray-800 font-bold px-6 py-2 rounded-xl shadow-lg hover:scale-105 transition text-sm">
                {{ previewSlider.button_text || 'Order Now' }}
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

const { 
  sliders, products, categories, 
  addSlider, updateSlider, deleteSlider: removeSlider 
} = useAppData()

const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)
const previewSlider = ref(null)

const gradients = [
  { value: 'from-red-600 via-red-500 to-orange-500' },
  { value: 'from-green-600 via-green-500 to-teal-500' },
  { value: 'from-blue-600 via-blue-500 to-cyan-500' },
  { value: 'from-purple-600 via-purple-500 to-pink-500' },
  { value: 'from-yellow-500 via-orange-500 to-red-500' },
  { value: 'from-gray-800 via-gray-700 to-gray-600' },
]

const emptyForm = () => ({
  image: null, title_en: '', title_ar: '', description_en: '', description_ar: '',
  button_text: 'Order Now', button_link: '/', link_type: 'none', link_id: null,
  bg_gradient: gradients[0].value, is_active: true,
})

const form = ref(emptyForm())

const sliderBg = (s) => {
  if (s.image) return { background: '#1a1a2e' }
  const map = {
    'from-red-600 via-red-500 to-orange-500': 'linear-gradient(135deg,#dc2626,#ef4444,#f97316)',
    'from-green-600 via-green-500 to-teal-500': 'linear-gradient(135deg,#16a34a,#22c55e,#14b8a6)',
    'from-blue-600 via-blue-500 to-cyan-500': 'linear-gradient(135deg,#2563eb,#3b82f6,#06b6d4)',
    'from-purple-600 via-purple-500 to-pink-500': 'linear-gradient(135deg,#9333ea,#a855f7,#ec4899)',
    'from-yellow-500 via-orange-500 to-red-500': 'linear-gradient(135deg,#eab308,#f97316,#ef4444)',
    'from-gray-800 via-gray-700 to-gray-600': 'linear-gradient(135deg,#1f2937,#374151,#4b5563)',
  }
  return { background: map[s.bg_gradient] || '#16a34a' }
}

const handleFileAsBase64 = (file, cb) => {
  const r = new FileReader()
  r.onload = e => cb(e.target.result)
  r.readAsDataURL(file)
}
const handleImgUpload = (e) => {
  const f = e.target.files[0]
  if (f) handleFileAsBase64(f, b64 => { form.value.image = b64 })
}
const handleImgDrop = (e) => {
  const f = e.dataTransfer.files[0]
  if (f && f.type.startsWith('image/')) handleFileAsBase64(f, b64 => { form.value.image = b64 })
}

const openModal = (slider = null) => {
  if (slider) {
    isEditing.value = true
    editingId.value = slider.id
    form.value = { ...slider }
  } else {
    isEditing.value = false
    editingId.value = null
    form.value = emptyForm()
  }
  showModal.value = true
}

const closeModal = () => { showModal.value = false }

const saveSlider = () => {
  if (isEditing.value) {
    updateSlider(editingId.value, { ...form.value })
  } else {
    addSlider({ ...form.value })
  }
  closeModal()
}

const toggleSlider = (slider) => {
  updateSlider(slider.id, { is_active: !slider.is_active })
}

const deleteSlider = (id) => {
  if (confirm('Delete this slider?')) removeSlider(id)
}

const moveSlider = (idx, dir) => {
  const arr = [...sliders.value]
  const target = idx + dir
  if (target < 0 || target >= arr.length) return
  ;[arr[idx], arr[target]] = [arr[target], arr[idx]]
  arr.forEach((s, i) => { s.order = i + 1 })
  sliders.value = arr
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
