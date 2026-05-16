<template>
<div class="space-y-6">
<!-- Header -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
  <div>
    <h1 class="text-2xl font-bold text-gray-800">Products Management</h1>
    <p class="text-sm text-gray-500 mt-1">{{ products.length }} products — manage your menu items</p>
  </div>
  <button @click="openModal()" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Add Product
  </button>
</div>

<!-- Search & Filter -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-3">
  <div class="relative flex-1">
    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <input v-model="search" type="text" placeholder="Search products..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 outline-none text-sm">
  </div>
  <select v-model="filterCat" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none bg-white">
    <option value="all">All Categories</option>
    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name_en }}</option>
  </select>
  <select v-model="filterStatus" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none bg-white">
    <option value="all">All Status</option>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>
</div>

<!-- Products Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
      <thead class="bg-gray-50 text-xs uppercase font-medium text-gray-500">
        <tr>
          <th class="px-5 py-3">Product</th>
          <th class="px-5 py-3">Category</th>
          <th class="px-5 py-3">Price</th>
          <th class="px-5 py-3">Sizes</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <!-- Skeleton Loading -->
        <template v-if="!loaded && filteredProducts.length === 0">
          <tr v-for="i in 5" :key="i">
            <td class="px-5 py-3"><div class="flex items-center gap-3"><Skeleton width="40px" height="40px" className="rounded-lg"/><div class="space-y-2"><Skeleton width="120px"/><Skeleton width="80px" height="0.6rem"/></div></div></td>
            <td class="px-5 py-3"><Skeleton width="80px"/></td>
            <td class="px-5 py-3"><Skeleton width="60px"/></td>
            <td class="px-5 py-3"><Skeleton width="50px"/></td>
            <td class="px-5 py-3"><Skeleton width="70px" height="1.5rem" className="rounded-full"/></td>
            <td class="px-5 py-3 text-right"><Skeleton width="80px" className="ml-auto"/></td>
          </tr>
        </template>
        
        <tr v-else v-for="p in filteredProducts" :key="p.id" class="hover:bg-gray-50 transition" :class="!p.is_active ? 'opacity-60' : ''">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-xl overflow-hidden flex-shrink-0">
                <img v-if="p.primary_image || p.images?.[0]" :src="p.primary_image || p.images[0]" class="w-full h-full object-cover" loading="lazy">
                <span v-else>{{ getCatIcon(p.category_id) }}</span>
              </div>
              <div>
                <p class="font-semibold text-gray-800 leading-tight">{{ p.name_en }}</p>
                <p class="text-xs text-gray-400 line-clamp-1" dir="rtl">{{ p.name_ar }}</p>
              </div>
            </div>
          </td>
          <td class="px-5 py-3">
            <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded-lg text-xs font-medium">{{ getCatName(p.category_id) }}</span>
          </td>
          <td class="px-5 py-3">
            <div>
              <span class="font-bold text-gray-800">{{ p.sale_price || p.regular_price }} SAR</span>
              <span v-if="p.sale_price && p.sale_price < p.regular_price" class="text-xs text-gray-400 line-through ml-1">{{ p.regular_price }}</span>
            </div>
            <span v-if="p.sale_price && p.sale_price < p.regular_price" class="text-xs text-red-500 font-bold">
              -{{ Math.round((1 - p.sale_price / p.regular_price) * 100) }}%
            </span>
          </td>
          <td class="px-5 py-3 text-xs text-gray-500">
            <span v-if="p.sizes?.length">{{ p.sizes.length }} sizes</span>
            <span v-else class="text-gray-300">—</span>
          </td>
          <td class="px-4 py-3 flex flex-col gap-1">
            <span :class="p.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" class="px-2 py-0.5 rounded-full text-[10px] font-bold text-center">{{ p.is_active ? 'Active' : 'Hidden' }}</span>
            <span :class="p.in_stock ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700'" class="px-2 py-0.5 rounded-full text-[10px] font-bold text-center">{{ p.in_stock ? 'In Stock' : 'Out of Stock' }}</span>
          </td>
          <td class="px-5 py-3 text-right">
            <button @click="openModal(p)" class="text-blue-600 hover:underline font-medium mr-3 text-xs">Edit</button>
            <button @click="removeProduct(p.id)" class="text-red-500 hover:underline font-medium text-xs">Delete</button>
          </td>
        </tr>
        <tr v-if="filteredProducts.length === 0">
          <td colspan="6" class="px-5 py-10 text-center text-gray-400">
            <div class="text-4xl mb-2">📦</div>No products found.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<Transition name="fade">
  <div v-if="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="closeModal()">
    <div class="bg-white rounded-2xl w-full max-w-3xl shadow-2xl flex flex-col max-h-[92vh]">
      <!-- Modal Header -->
      <div class="flex justify-between items-center p-5 border-b flex-shrink-0">
        <h3 class="text-xl font-bold text-gray-800">{{ isEditing ? 'Edit Product' : 'Add New Product' }}</h3>
        <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500 text-xl">&times;</button>
      </div>

      <!-- Tabs -->
      <div class="flex border-b px-5 flex-shrink-0 overflow-x-auto">
        <button v-for="t in modalTabs" :key="t.id" @click="modalTab = t.id"
               :class="modalTab === t.id ? 'border-b-2 border-green-600 text-green-600 font-semibold' : 'text-gray-500'"
               class="px-4 py-3 text-sm whitespace-nowrap transition">{{ t.label }}</button>
      </div>

      <!-- Modal Body -->
      <div class="flex-1 overflow-y-auto p-5 custom-scrollbar relative">
        <!-- ✅ Draft Restore Banner -->
        <div v-if="hasDraft && !isEditing" class="mb-4 bg-blue-50 border border-blue-200 rounded-xl p-3 flex items-center justify-between shadow-sm animate-pulse">
          <div class="flex items-center gap-2">
            <span class="text-xl">📝</span>
            <span class="text-xs font-medium text-blue-800">{{ $t('admin.draftFound') }}</span>
          </div>
          <div class="flex gap-2">
            <button @click="restoreDraft" class="bg-blue-600 text-white px-3 py-1 rounded-lg text-[10px] font-bold hover:bg-blue-700 transition">{{ $t('admin.restore') }}</button>
            <button @click="clearDraft" class="bg-white text-gray-400 px-3 py-1 rounded-lg text-[10px] font-bold border border-gray-200 hover:text-red-500 transition">{{ $t('admin.discard') }}</button>
          </div>
        </div>
        
        <!-- Tab: Basic Info -->
        <div v-if="modalTab === 'basic'" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="field-label">Name (English) *</label>
              <input v-model="form.name_en" type="text" class="field-input" placeholder="Special Beef Burger" required>
            </div>
            <div>
              <label class="field-label">الاسم (عربي) *</label>
              <input v-model="form.name_ar" type="text" dir="rtl" class="field-input text-right" placeholder="برجر لحم سبيشل">
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="field-label">Description (EN)</label>
              <textarea v-model="form.description_en" rows="2" class="field-input resize-none" placeholder="Double patty with..."></textarea>
            </div>
            <div>
              <label class="field-label">الوصف (AR)</label>
              <textarea v-model="form.description_ar" rows="2" dir="rtl" class="field-input resize-none text-right" placeholder="قطعتان من لحم..."></textarea>
            </div>
          </div>
          <div>
            <label class="field-label">Video URL (YouTube or Direct Link)</label>
            <input v-model="form.video_url" type="text" class="field-input" placeholder="https://www.youtube.com/watch?v=...">
          </div>
          <div class="grid grid-cols-3 gap-4">
            <div>
              <label class="field-label">Category *</label>
              <select v-model="form.category_id" class="field-input bg-white">
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name_en }}</option>
              </select>
            </div>
            <div>
              <label class="field-label">Calories (kcal)</label>
              <input v-model.number="form.calories" type="number" min="0" class="field-input" placeholder="650">
            </div>
            <div>
              <label class="field-label">Prep Time (min)</label>
              <input v-model.number="form.prep_time" type="number" min="1" class="field-input" placeholder="20">
            </div>
          </div>
           <div class="flex items-center gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="form.is_active" class="w-4 h-4 text-green-600 rounded">
              <span class="text-sm font-medium text-gray-700">Active (visible)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="form.in_stock" class="w-4 h-4 text-blue-600 rounded">
              <span class="text-sm font-medium text-gray-700">In Stock</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="form.is_featured" class="w-4 h-4 text-yellow-500 rounded">
              <span class="text-sm font-medium text-gray-700">⭐ Featured</span>
            </label>
          </div>
        </div>

        <!-- Tab: Pricing -->
        <div v-if="modalTab === 'pricing'" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="field-label">Regular Price (SAR) *</label>
              <input v-model.number="form.regular_price" type="number" step="0.5" min="0" class="field-input" placeholder="38">
            </div>
            <div>
              <label class="field-label">Sale / Discount Price (SAR)</label>
              <input v-model.number="form.sale_price" type="number" step="0.5" min="0" class="field-input" placeholder="Leave empty if no sale">
            </div>
          </div>
          <div v-if="form.sale_price && form.regular_price && form.sale_price < form.regular_price"
              class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
            <p class="text-sm text-red-600">Discount applied:</p>
            <p class="text-3xl font-black text-red-600">-{{ Math.round((1 - form.sale_price / form.regular_price) * 100) }}%</p>
            <p class="text-xs text-red-400 mt-1">Saves {{ (form.regular_price - form.sale_price).toFixed(2) }} SAR</p>
          </div>
        </div>

        <!-- Tab: Media -->
        <div v-if="modalTab === 'media'" class="space-y-4">
          <label class="field-label">Product Images (drag & drop)</label>
          <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-green-400 transition"
              @click="$refs.prodImages.click()" @dragover.prevent @drop.prevent="handleImgsDrop">
            <div class="text-gray-400">
              <div class="text-3xl mb-2">📸</div>
              <p class="text-sm">Click or drop images here</p>
              <p class="text-xs text-gray-400 mt-1">Multiple files supported</p>
            </div>
            <input ref="prodImages" type="file" accept="image/*" multiple class="hidden" @change="handleImgsUpload">
          </div>
          <div v-if="form.images?.length" class="grid grid-cols-4 gap-3">
            <div v-for="(img, i) in form.images" :key="i" class="relative group">
              <img :src="img" class="w-full aspect-square object-cover rounded-lg border-2"
                  :class="form.primary_image === img ? 'border-green-500' : 'border-transparent'">
              <button @click="form.primary_image = img" class="absolute bottom-1 left-1 text-xs bg-white/90 px-1.5 py-0.5 rounded font-medium" :class="form.primary_image === img ? 'text-green-600' : 'text-gray-500'">
               {{ form.primary_image === img ? '⭐ Main' : 'Set main' }}
              </button>
              <button @click="removeImg(i)" class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition">&times;</button>
            </div>
          </div>
        </div>

        <!-- Tab: Sizes -->
        <div v-if="modalTab === 'sizes'" class="space-y-3">
          <div class="flex justify-between items-center">
            <label class="field-label mb-0">Product Sizes</label>
            <button @click="addSize" class="text-sm text-green-600 font-medium flex items-center gap-1 hover:underline">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
             Add Size
            </button>
          </div>
          <div v-for="(size, i) in form.sizes" :key="i" class="flex gap-3 items-center bg-gray-50 p-3 rounded-lg">
            <input v-model="size.name_en" type="text" placeholder="Size (EN)" class="field-input flex-1">
            <input v-model="size.name_ar" type="text" placeholder="الحجم (AR)" dir="rtl" class="field-input flex-1 text-right">
            <div class="flex items-center gap-1">
              <span class="text-xs text-gray-500">+</span>
              <!-- ✅ price_modifier ফিক্সড -->
              <input v-model.number="size.price_modifier" type="number" step="0.5" min="0" placeholder="0" class="field-input w-20 text-center">
              <span class="text-xs text-gray-500">SAR</span>
            </div>
            <button @click="form.sizes.splice(i, 1)" class="text-red-500 hover:text-red-700 flex-shrink-0 text-lg">&times;</button>
          </div>
          <p v-if="!form.sizes.length" class="text-sm text-gray-400 text-center py-4">No sizes — click Add Size to start</p>
        </div>

        <!-- Tab: Add-ons -->
        <div v-if="modalTab === 'addons'" class="space-y-3">
          <div class="flex justify-between items-center">
            <label class="field-label mb-0">Add-ons / Toppings</label>
            <button @click="addAddon" class="text-sm text-green-600 font-medium flex items-center gap-1 hover:underline">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
             Add Addon
            </button>
          </div>
          <div v-for="(addon, i) in form.addons" :key="i" class="flex gap-3 items-center bg-gray-50 p-3 rounded-lg">
            <input v-model="addon.name_en" type="text" placeholder="Addon (EN)" class="field-input flex-1">
            <input v-model="addon.name_ar" type="text" placeholder="الإضافة (AR)" dir="rtl" class="field-input flex-1 text-right">
            <div class="flex items-center gap-1">
              <span class="text-xs text-gray-500">+</span>
              <!-- ✅ price_modifier ফিক্সড -->
              <input v-model.number="addon.price_modifier" type="number" step="0.5" min="0" placeholder="0" class="field-input w-20 text-center">
              <span class="text-xs text-gray-500">SAR</span>
            </div>
            <button @click="form.addons.splice(i, 1)" class="text-red-500 hover:text-red-700 flex-shrink-0 text-lg">&times;</button>
          </div>
          <p v-if="!form.addons.length" class="text-sm text-gray-400 text-center py-4">No add-ons yet</p>
        </div>

        <!-- Tab: Suggestions -->
        <div v-if="modalTab === 'suggestions'" class="space-y-4">
          <div>
            <label class="field-label">Suggested Drinks (select categories)</label>
            <div class="grid grid-cols-3 gap-2">
              <label v-for="c in categories" :key="c.id" class="flex items-center gap-2 cursor-pointer p-2 rounded-lg hover:bg-gray-50 border border-gray-100">
                <input type="checkbox" :value="c.id" v-model="form.suggested_drinks" class="w-4 h-4 text-green-600 rounded">
                <div class="flex items-center gap-2">
                  <img v-if="c.image" :src="c.image" :alt="c.name_en" class="w-6 h-6 object-cover rounded-full border border-gray-200">
                  <span v-else class="text-xl">{{ c.icon }}</span>
                  <span class="text-sm font-medium">{{ c.name_en }}</span>
                </div>
              </label>
            </div>
          </div>
          <div>
            <label class="field-label">Suggested Products (combo suggestions)</label>
            <div class="max-h-40 overflow-y-auto space-y-1 border border-gray-200 rounded-lg p-2">
              <label v-for="p in products.filter(p2 => p2.id !== form.id)" :key="p.id" class="flex items-center gap-2 cursor-pointer p-2 rounded hover:bg-gray-50">
                <input type="checkbox" :value="p.id" v-model="form.suggested_products" class="w-4 h-4 text-green-600 rounded">
                <span class="text-sm">{{ p.name_en }}</span>
                <span class="text-xs text-gray-400">{{ p.regular_price }} SAR</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex gap-3 p-5 border-t flex-shrink-0">
        <button @click="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">Cancel</button>
        <button @click="saveProduct" :disabled="saving"
               class="flex-1 px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 active:scale-95 transition shadow-md disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2">
          <svg v-if="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
         {{ saving ? 'Saving...' : isEditing ? 'Update Product' : 'Save Product' }}
        </button>
      </div>
    </div>
  </div>
</Transition>
</div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useAppData } from '@/composables/useAppData'
import Skeleton from '@/components/Skeleton.vue'
import { debounce } from '@/utils/helpers'

const { products, categories, addProduct, updateProduct, deleteProduct, loaded } = useAppData()

const search = ref('')
const debouncedSearch = ref('')
const filterCat = ref('all')
const filterStatus = ref('all')

const updateSearch = debounce((val) => {
  debouncedSearch.value = val
}, 300)

watch(search, (val) => {
  updateSearch(val)
})
const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)
const modalTab = ref('basic')
const saving = ref(false)

const modalTabs = [
  { id: 'basic', label: '📋 Basic Info' },
  { id: 'pricing', label: '💰 Pricing' },
  { id: 'media', label: '📸 Media' },
  { id: 'sizes', label: '📏 Sizes' },
  { id: 'addons', label: '➕ Add-ons' },
  { id: 'suggestions', label: '💡 Suggestions' },
]

const emptyForm = () => ({
  name_en: '', name_ar: '', description_en: '', description_ar: '', video_url: '',
  category_id: categories.value[0]?.id || null,
  regular_price: 0, sale_price: null,
  calories: null, prep_time: null,
  images: [], primary_image: null,
  // ✅ sizes ও addons-এ price_modifier ফিল্ড নিশ্চিত করা
  sizes: [], 
  addons: [],
  suggested_drinks: [], suggested_products: [],
  is_active: true, in_stock: true, is_featured: false,
})
const form = ref(emptyForm())

const getCatName = (id) => categories.value.find(c => c.id === id)?.name_en || '—'
const getCatIcon = (id) => categories.value.find(c => c.id === id)?.icon || '🍽️'

const filteredProducts = computed(() => {
  let r = [...products.value]
  if (filterCat.value !== 'all') r = r.filter(p => p.category_id === filterCat.value)
  if (filterStatus.value === 'active') r = r.filter(p => p.is_active)
  if (filterStatus.value === 'inactive') r = r.filter(p => !p.is_active)
  if (debouncedSearch.value.trim()) {
    const q = debouncedSearch.value.toLowerCase()
    r = r.filter(p => p.name_en?.toLowerCase().includes(q) || p.name_ar?.includes(q))
  }
  return r
})

const openModal = (p = null) => {
  modalTab.value = 'basic'
  if (p) { 
    isEditing.value = true; 
    editingId.value = p.id; 
    // ✅ sizes ও addons ক্লোন করার সময় price_modifier নিশ্চিত করা
    form.value = { 
      ...p, 
      sizes: (p.sizes || []).map(s => ({ ...s, price_modifier: s.price_modifier ?? s.price ?? 0 })), 
      addons: (p.addons || []).map(a => ({ ...a, price_modifier: a.price_modifier ?? a.price ?? 0 })), 
      images: [...(p.images || [])], 
      suggested_drinks: [...(p.suggested_drinks || [])], 
      suggested_products: [...(p.suggested_products || [])] 
    } 
  } else { 
    isEditing.value = false; 
    editingId.value = null; 
    form.value = emptyForm() 
  }
  showModal.value = true
}
const closeModal = () => { showModal.value = false }

const handleFileAsBase64 = (file, cb) => { const r = new FileReader(); r.onload = e => cb(e.target.result); r.readAsDataURL(file) }

const handleImgsUpload = (e) => {
  Array.from(e.target.files).forEach(f => {
    handleFileAsBase64(f, b64 => {
      form.value.images.push(b64)
      if (!form.value.primary_image) form.value.primary_image = b64
    })
  })
}
const handleImgsDrop = (e) => {
  Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/')).forEach(f => {
    handleFileAsBase64(f, b64 => { form.value.images.push(b64); if (!form.value.primary_image) form.value.primary_image = b64 })
  })
}
const removeImg = (i) => {
  const removedImg = form.value.images[i]
  form.value.images.splice(i, 1)
  if (form.value.primary_image === removedImg) {
    form.value.primary_image = form.value.images.length > 0 ? form.value.images[0] : null
  }
}

const addSize = () => form.value.sizes.push({ name_en: '', name_ar: '', price_modifier: 0 })
const addAddon = () => form.value.addons.push({ name_en: '', name_ar: '', price_modifier: 0 })

const saveProduct = async () => {
  if (!form.value.name_en.trim()) return
  saving.value = true
  try {
    // ✅ payload তৈরির সময় price_modifier নিশ্চিত করা
    const payload = {
      ...form.value,
      sizes: (form.value.sizes || []).map(s => ({
        ...s,
        price_modifier: s.price_modifier ?? s.price ?? 0
      })),
      addons: (form.value.addons || []).map(a => ({
        ...a,
        price_modifier: a.price_modifier ?? a.price ?? 0
      }))
    }
    
    if (isEditing.value) {
      await updateProduct(editingId.value, payload)
    } else {
      await addProduct(payload)
      clearDraft() // ✅ ড্রাফট ক্লিয়ার করা
    }
    closeModal()
  } catch (e) {
    console.error('Failed to save product:', e)
    alert('Failed to save product: ' + (e.response?.data?.message || e.message))
  } finally {
    saving.value = false
  }
}

// ✅ Draft Management Logic
const hasDraft = ref(false)
const checkDraft = () => {
  const d = localStorage.getItem('product_creation_draft')
  hasDraft.value = !!d
}

const restoreDraft = () => {
  const d = localStorage.getItem('product_creation_draft')
  if (d) {
    try {
      form.value = JSON.parse(d)
      hasDraft.value = false
    } catch (e) { console.error('Restore draft failed', e) }
  }
}

const clearDraft = () => {
  localStorage.removeItem('product_creation_draft')
  hasDraft.value = false
}

// Watch for form changes to save draft
watch(form, (newVal) => {
  if (!isEditing.value && showModal.value) {
    const isDirty = newVal.name_en || newVal.name_ar || newVal.regular_price > 0 || newVal.images.length > 0
    if (isDirty) {
      localStorage.setItem('product_creation_draft', JSON.stringify(newVal))
      hasDraft.value = true
    }
  }
}, { deep: true })

onMounted(() => {
  checkDraft()
})
const toggleProduct = (p) => updateProduct(p.id, { is_active: !p.is_active })
const removeProduct = (id) => { if (confirm('Delete this product?')) deleteProduct(id) }
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>