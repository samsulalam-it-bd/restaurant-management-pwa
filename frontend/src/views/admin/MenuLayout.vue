<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Home Menu Layout</h1>
        <p class="text-sm text-gray-500 mt-1">Configure sections and their order on the homepage</p>
      </div>
      <div class="flex gap-3">
        <button @click="openModal()" 
                class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Add Section
        </button>
        <button @click="saveLayout" 
                class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 active:scale-95 transition flex items-center gap-2 shadow-md">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          Save Layout
        </button>
      </div>
    </div>

    <!-- Layout Preview / List -->
    <div class="space-y-4">
      <div v-if="localSections.length === 0" class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-12 text-center text-gray-400">
        <div class="text-5xl mb-4">🏠</div>
        <p class="text-lg font-medium">No sections configured yet.</p>
        <p class="text-sm">Add sections to define how products are displayed on your homepage.</p>
      </div>

      <div v-for="(section, idx) in localSections" :key="section.id" 
           class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-all duration-300">
        <div class="p-5 flex items-center gap-4">
          <!-- Reorder Handles -->
          <div class="flex flex-col gap-1">
            <button @click="moveSection(idx, -1)" :disabled="idx === 0" 
                    class="p-1 rounded hover:bg-gray-100 disabled:opacity-30 text-gray-400 hover:text-green-600 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
            </button>
            <button @click="moveSection(idx, 1)" :disabled="idx === localSections.length - 1"
                    class="p-1 rounded hover:bg-gray-100 disabled:opacity-30 text-gray-400 hover:text-green-600 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
          </div>

          <!-- Section Info -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                    :class="section.type === 'featured' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700'">
                {{ section.type }}
              </span>
              <span class="text-xs text-gray-400 font-mono">ID: {{ section.id }}</span>
            </div>
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
              {{ section.title_en }}
              <span class="text-gray-300">|</span>
              <span class="text-gray-500 font-medium" dir="rtl">{{ section.title_ar }}</span>
            </h3>
            <p class="text-xs text-gray-400 mt-1">
              <span v-if="section.type === 'featured'">Shows all active products marked as Featured.</span>
              <span v-else-if="section.categories?.length">
                Shows products from: {{ getCategoryNames(section.categories) }}
              </span>
              <span v-else class="text-red-400 italic">No categories selected for this section.</span>
            </p>
          </div>

          <!-- Actions -->
          <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
            <button @click="openModal(section)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Section">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </button>
            <button @click="deleteSection(idx)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Remove Section">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Transition name="fade">
      <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden flex flex-col">
          <div class="p-6 border-b flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">{{ editingIdx !== null ? 'Edit Section' : 'Add New Section' }}</h3>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
          </div>

          <div class="p-6 space-y-5 overflow-y-auto flex-1">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="field-label">Section Title (EN)</label>
                <input v-model="form.title_en" type="text" class="field-input" placeholder="Our Special Menu">
              </div>
              <div>
                <label class="field-label">العنوان (عربي)</label>
                <input v-model="form.title_ar" type="text" class="field-input text-right" dir="rtl" placeholder="قائمتنا الخاصة">
              </div>
            </div>

            <div>
              <label class="field-label">Display Type</label>
              <div class="grid grid-cols-3 gap-3">
                <button @click="form.type = 'featured'" 
                        :class="form.type === 'featured' ? 'bg-amber-50 border-amber-200 text-amber-700 ring-2 ring-amber-500' : 'bg-gray-50 border-gray-200 text-gray-600'"
                        class="p-4 rounded-xl border text-center transition">
                  <div class="text-2xl mb-1">⭐</div>
                  <p class="font-bold text-sm">Featured</p>
                  <p class="text-[10px] opacity-70">Manual featured</p>
                </button>
                <button @click="form.type = 'category'" 
                        :class="form.type === 'category' ? 'bg-blue-50 border-blue-200 text-blue-700 ring-2 ring-blue-500' : 'bg-gray-50 border-gray-200 text-gray-600'"
                        class="p-4 rounded-xl border text-center transition">
                  <div class="text-2xl mb-1">📁</div>
                  <p class="font-bold text-sm">Categories</p>
                  <p class="text-[10px] opacity-70">Specific categories</p>
                </button>
                <button @click="form.type = 'all'" 
                        :class="form.type === 'all' ? 'bg-green-50 border-green-200 text-green-700 ring-2 ring-green-500' : 'bg-gray-50 border-gray-200 text-gray-600'"
                        class="p-4 rounded-xl border text-center transition">
                  <div class="text-2xl mb-1">📦</div>
                  <p class="font-bold text-sm">All</p>
                  <p class="text-[10px] opacity-70">Everything</p>
                </button>
              </div>
            </div>

            <div v-if="form.type === 'category'">
              <label class="field-label">Select Categories</label>
              <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto p-2 border rounded-xl bg-gray-50">
                <label v-for="cat in categories" :key="cat.id" 
                       class="flex items-center gap-2 p-2 rounded-lg bg-white border border-gray-100 cursor-pointer hover:border-blue-300 transition">
                  <input type="checkbox" :value="cat.id" v-model="form.categories" class="w-4 h-4 text-blue-600 rounded">
                  <span class="text-xs truncate">{{ cat.icon }} {{ cat.name_en }}</span>
                </label>
              </div>
            </div>
          </div>

          <div class="p-6 border-t bg-gray-50 flex gap-3">
            <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-white transition">Cancel</button>
            <button @click="saveToLocal" class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 active:scale-95 transition shadow-md">
              {{ editingIdx !== null ? 'Update Section' : 'Add Section' }}
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Save Toast -->
    <Transition name="fade">
      <div v-if="saved" class="fixed bottom-6 right-6 bg-green-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-2 z-50 font-medium">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Menu layout saved successfully!
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { settings, categories, updateSettings, loaded } = useAppData()

const localSections = ref([])
const showModal = ref(false)
const editingIdx = ref(null)
const saved = ref(false)
const saving = ref(false)

const form = ref({
  id: Date.now(),
  title_en: '',
  title_ar: '',
  type: 'category',
  categories: []
})

const initializeSections = () => {
  if (settings.value?.menu_layout && Array.isArray(settings.value.menu_layout)) {
    localSections.value = JSON.parse(JSON.stringify(settings.value.menu_layout))
  } else {
    localSections.value = [
      { id: 1, title_en: 'Featured Today', title_ar: 'مميز اليوم', type: 'featured', categories: [] },
      { id: 2, title_en: 'Our Menu', title_ar: 'قائمتنا', type: 'all', categories: [] },
    ]
  }
}

onMounted(() => {
  if (loaded.value) initializeSections()
})

watch(loaded, (isLoaded) => {
  if (isLoaded) initializeSections()
}, { immediate: true })

const getCategoryNames = (ids) => {
  if (!ids || !ids.length) return 'None'
  return categories.value
    .filter(c => ids.includes(c.id))
    .map(c => c.name_en)
    .join(', ') || 'Unknown'
}

const openModal = (section = null) => {
  if (section) {
    editingIdx.value = localSections.value.indexOf(section)
    form.value = JSON.parse(JSON.stringify(section))
    if (!form.value.categories) form.value.categories = []
  } else {
    editingIdx.value = null
    form.value = {
      id: Date.now(),
      title_en: '',
      title_ar: '',
      type: 'category',
      categories: []
    }
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
}

const saveToLocal = () => {
  if (!form.value.title_en.trim() || !form.value.title_ar.trim()) {
    alert('Please provide titles in both languages.')
    return
  }
  
  if (editingIdx.value !== null) {
    localSections.value[editingIdx.value] = { ...form.value }
  } else {
    localSections.value.push({ ...form.value })
  }
  closeModal()
}

const deleteSection = (idx) => {
  if (confirm('Are you sure you want to remove this section?')) {
    localSections.value.splice(idx, 1)
  }
}

const moveSection = (idx, dir) => {
  const target = idx + dir
  if (target < 0 || target >= localSections.value.length) return
  const temp = localSections.value[idx]
  localSections.value[idx] = localSections.value[target]
  localSections.value[target] = temp
}

const saveLayout = async () => {
  saving.value = true
  try {
    const updatedSettings = { ...settings.value, menu_layout: localSections.value }
    await updateSettings(updatedSettings)
    saved.value = true
    setTimeout(() => { saved.value = false }, 3000)
  } catch (e) {
    alert('Failed to save layout: ' + e.message)
  } finally {
    saving.value = false
  }
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease, transform 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(10px); }
</style>
