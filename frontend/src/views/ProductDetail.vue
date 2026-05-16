<template>
  <!-- ✅ Loading / Not Found Fallback -->
  <div v-if="!product" class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-10 text-center">
    <div class="text-6xl mb-4">🍽️</div>
    <h2 class="text-xl font-bold text-gray-700 mb-2">Product not found</h2>
    <p class="text-sm text-gray-400 mb-6">The product may have been removed or hasn't loaded yet.</p>
    <button @click="$router.back()" class="bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition">
      ← Go Back
    </button>
  </div>

  <div v-else class="min-h-screen bg-gray-50 pb-44 pt-16">
    
    <header class="fixed top-0 left-0 right-0 z-40 px-4 py-3 flex items-center justify-between bg-gradient-to-b from-black/40 to-transparent">
      <button @click="$router.back()" class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-lg hover:scale-105 transition active:scale-95">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      
      <button @click="toggleWishlist" 
              :class="isInWishlist ? 'text-red-500 bg-red-50/90' : 'text-gray-400 bg-white/90'"
              class="w-10 h-10 backdrop-blur rounded-full flex items-center justify-center shadow-lg hover:scale-105 transition active:scale-95 relative">
        <svg class="w-5 h-5 transition-transform" :class="isInWishlist ? 'scale-110' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <span v-if="justAdded" class="absolute inset-0 rounded-full bg-red-500/20 animate-ping"></span>
      </button>
    </header>

    <section class="relative bg-gray-100 mb-4">
      <div ref="galleryRef" @scroll="handleGalleryScroll" class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide h-80">
        <!-- Video Slide -->
        <div v-if="product?.video_url" class="snap-center shrink-0 w-full h-full relative bg-black flex items-center justify-center">
          <iframe v-if="youtubeId" :src="`https://www.youtube.com/embed/${youtubeId}`" 
                  class="w-full h-full" frameborder="0" allowfullscreen></iframe>
          <video v-else-if="isVideoDirect" :src="product.video_url" 
                 class="w-full h-full object-contain" controls></video>
          <div class="absolute top-4 left-4 bg-red-600 text-white text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider animate-pulse">Live Video</div>
        </div>

        <!-- Image Slides -->
        <div v-for="(img, idx) in product?.images || []" :key="idx" 
             @click="openImageViewer(idx)"
             class="snap-center shrink-0 w-full h-full relative cursor-pointer group">
          <img :src="img" :alt="product?.name" class="w-full h-full object-cover transition-transform group-hover:scale-105" loading="lazy">
          <div class="absolute top-4 left-4 bg-black/50 text-white text-xs px-3 py-1.5 rounded-full backdrop-blur-sm font-medium">
            {{ product?.video_url ? idx + 2 : idx + 1 }} / {{ (product?.images?.length || 0) + (product?.video_url ? 1 : 0) }}
          </div>
          <div class="absolute inset-0 flex items-center justify-center bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity">
            <svg class="w-10 h-10 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
          </div>
        </div>
      </div>
      <div class="absolute bottom-3 left-0 right-0 flex justify-center gap-2">
        <button v-for="(img, idx) in ((product?.images?.length || 0) + (product?.video_url ? 1 : 0))" :key="idx" @click.stop="scrollToSlide(idx)"
                :class="currentSlide === idx ? 'w-6 bg-white shadow-md' : 'w-2 bg-white/60'"
                class="h-2 rounded-full transition-all duration-300"></button>
      </div>
    </section>

    <Transition name="fade">
      <div v-if="imageViewerOpen" @click="closeImageViewer" class="fixed inset-0 z-[9999] bg-black/95 flex items-center justify-center p-4">
        <button @click.stop="closeImageViewer" class="absolute top-4 right-4 w-10 h-10 bg-white/20 text-white rounded-full flex items-center justify-center hover:bg-white/30 transition">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="relative max-w-4xl w-full">
          <img :src="product?.images[viewerIndex]" :alt="product?.name" class="w-full max-h-[80vh] object-contain rounded-lg shadow-2xl">
          <div class="flex justify-between items-center mt-4">
            <button @click.stop="prevImage" class="w-10 h-10 bg-white/20 text-white rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
            <span class="text-white text-sm font-medium">{{ viewerIndex + 1 }} / {{ product?.images?.length || 1 }}</span>
            <button @click.stop="nextImage" class="w-10 h-10 bg-white/20 text-white rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <section v-if="product" class="bg-white rounded-t-3xl -mt-6 relative px-5 py-6 shadow-sm z-10">
      <div class="flex justify-between items-start mb-3 gap-2">
        <h1 class="text-xl font-bold text-gray-800 leading-tight flex-1">{{ product?.name }}</h1>
        
        <div class="flex items-center gap-2 shrink-0">
          <button @click="toggleWishlist" 
                  class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center shadow-sm border border-gray-100 hover:scale-110 active:scale-90 transition-all">
            <svg class="w-5 h-5 transition-colors" 
                 :class="isInWishlist ? 'text-red-500 fill-red-500' : 'text-gray-400'" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </button>

          <div class="flex items-center gap-1.5 bg-yellow-50 px-2.5 py-1.5 rounded-lg border border-yellow-100">
            <span class="text-yellow-500 text-sm">⭐</span>
            <span class="font-bold text-sm text-gray-700">{{ product?.rating || '4.8' }}</span>
            <span class="text-xs text-gray-400">({{ product?.reviews || '12' }})</span>
          </div>
        </div>
      </div>
      
      <p class="text-gray-500 text-sm leading-relaxed mb-4">{{ product?.description }}</p>
      <div class="flex gap-5 text-sm text-gray-600 flex-wrap">
        <div class="flex items-center gap-1.5">
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span>{{ product?.prep_time || '20' }} {{ currentLang === 'ar' ? 'دقيقة تحضير' : 'min prep' }}</span>
        </div>
        <div class="flex items-center gap-1.5">
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
          <span>{{ product?.calories || '450' }} {{ currentLang === 'ar' ? 'سعرة حرارية' : 'kcal' }}</span>
        </div>
      </div>
    </section>

    <section class="px-5 py-5 space-y-6">
      <div>
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2"><span class="w-1 h-5 bg-green-600 rounded-full"></span> {{ currentLang === 'ar' ? 'اختر الحجم' : 'Choose Size' }}</h3>
        <div class="grid grid-cols-3 gap-3">
          <button v-for="(size, index) in product?.sizes || []" :key="index" @click="selectedSize = index"
                  :class="selectedSize === index ? 'bg-green-600 text-white border-green-600 shadow-md scale-[1.02]' : 'bg-white text-gray-600 border-gray-200 hover:border-green-400'"
                  class="py-3.5 px-2 rounded-xl border-2 transition-all text-center active:scale-95">
            <div class="font-bold text-sm">{{ size.name_en && currentLang === 'en' ? size.name_en : size.name_ar }}</div>
            <div class="text-xs mt-1 opacity-90">{{ (size.price_modifier || size.extra_price) > 0 ? `+${size.price_modifier || size.extra_price}` : 'بدون زيادة' }} ر.س</div>
          </button>
        </div>
      </div>

      <div>
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2"><span class="w-1 h-5 bg-orange-500 rounded-full"></span> {{ currentLang === 'ar' ? 'إضافات مقترحة' : 'Suggested Add-ons' }}</h3>
        <div class="space-y-2.5">
          <label v-for="(addon, index) in product?.addons || []" :key="index"
                 class="flex items-center justify-between p-3.5 bg-white border border-gray-100 rounded-xl cursor-pointer hover:border-green-300 hover:shadow-sm transition-all active:scale-[0.98]">
            <div class="flex items-center gap-3">
              <input type="checkbox" :value="index" v-model="selectedAddons" class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500 focus:ring-offset-0">
              <span class="text-sm font-medium text-gray-700">{{ addon.name_en && currentLang === 'en' ? addon.name_en : addon.name_ar }}</span>
            </div>
            <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">+{{ addon.price_modifier || addon.extra_price }} ر.س</span>
          </label>
        </div>
      </div>

      <div>
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2"><span class="w-1 h-5 bg-blue-500 rounded-full"></span> {{ currentLang === 'ar' ? 'ملاحظات للشيف' : 'Chef Notes' }}</h3>
        <textarea v-model="specialNotes" rows="3" class="w-full p-4 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none transition" placeholder="مثال: بدون بصل، صوص إضافي، إلخ..."></textarea>
      </div>

      <!-- Dynamic Suggestions Section -->
      <div v-if="suggestedDrinks.length > 0 || suggestedProducts.length > 0" class="mt-4 mb-2">
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full"></span> {{ currentLang === 'ar' ? 'مشروبات وعروض مقترحة' : 'Suggested Drinks & Offers' }}
        </h3>
        <div class="flex overflow-x-auto gap-3 pb-4 pt-2 scrollbar-hide snap-x snap-mandatory">
          <div v-for="item in [...suggestedDrinks, ...suggestedProducts]" :key="item.id" class="snap-center shrink-0 w-28 group">
            <div class="bg-white rounded-2xl p-3 shadow-sm border border-gray-100 
                        group-hover:shadow-lg group-hover:border-green-200 group-hover:-translate-y-1 
                        transition-all duration-300 ease-out flex flex-col items-center text-center relative h-full">
              
              <div class="w-14 h-14 rounded-full bg-gray-50 flex items-center justify-center overflow-hidden mb-2 border border-gray-100">
                <img v-if="item.primary_image || item.images?.[0]" :src="item.primary_image || item.images[0]" class="w-full h-full object-cover">
                <span v-else class="text-2xl">🍽️</span>
              </div>

              <span class="text-[10px] font-bold text-gray-800 line-clamp-1 mb-1 px-1">
                {{ currentLang === 'ar' ? item.name_ar : item.name_en }}
              </span>
              <span class="text-xs font-black text-green-600 mb-2">
                {{ item.sale_price || item.regular_price }} <span class="text-[8px]">ر.স</span>
              </span>
              
              <button @click.stop="addSuggestedItem(item)" 
                      class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center shadow-md 
                             hover:bg-green-700 hover:shadow-lg hover:scale-105 active:scale-95 transition-all absolute -bottom-2 left-1/2 -translate-x-1/2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="h-6"></div>

    <div class="fixed bottom-20 left-4 right-4 z-50 safe-pb">
      <div class="bg-white/95 backdrop-blur-xl rounded-2xl p-2 shadow-[0_10px_40px_rgba(0,0,0,0.15)] border border-gray-100 flex items-center gap-2">
        
        <div class="w-20 bg-gray-50 rounded-xl h-12 flex items-center justify-between px-1 border border-gray-200 shrink-0">
          <button @click="quantity > 1 && quantity--" class="w-7 h-7 flex items-center justify-center text-gray-500 hover:bg-white hover:text-red-500 rounded-lg transition active:scale-90">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
          </button>
          <span class="font-bold text-gray-800 text-sm select-none w-6 text-center">{{ quantity }}</span>
          <button @click="quantity++" class="w-7 h-7 flex items-center justify-center text-green-600 hover:bg-white hover:text-green-700 rounded-lg transition active:scale-90">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          </button>
        </div>

        <button @click="handleAddToCart" 
                class="w-12 h-12 bg-green-50 border-2 border-green-600 text-green-600 rounded-xl flex items-center justify-center hover:bg-green-100 active:scale-95 transition shadow-sm shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </button>

        <button @click="handleCheckout" 
                class="flex-1 bg-gradient-to-r from-green-600 to-emerald-500 text-white h-12 rounded-xl flex items-center justify-between px-3 hover:shadow-lg hover:from-green-700 hover:to-emerald-600 active:scale-[0.98] transition-all shadow-md relative overflow-hidden">
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full hover:translate-x-full transition-transform duration-700"></div>
          
          <div class="flex flex-col items-start leading-tight relative z-10">
            <span class="text-[9px] opacity-80 font-medium tracking-wide">{{ t('checkout') }}</span>
            <span class="text-lg font-bold transition-all duration-300">{{ totalPrice }} <span class="text-[10px] font-medium opacity-90">{{ currentLang === 'ar' ? 'ر.س' : 'SAR' }}</span></span>
          </div>
          
          <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center relative z-10">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </div>
        </button>

      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useAppData } from '@/composables/useAppData'
import { useLanguage } from '@/composables/useLanguage'

const route = useRoute()
const router = useRouter()
const cart = useCartStore()
const { products, settings } = useAppData()
const { t, currentLang } = useLanguage()

// ✅ Find product by ID only — no fallback to products[0]
const product = computed(() => products.value.find(p => p.id === Number(route.params.id)) || null)

const suggestedDrinks = computed(() => {
  if (!product.value?.suggested_drinks || !Array.isArray(product.value.suggested_drinks)) return []
  return products.value.filter(p => product.value.suggested_drinks.includes(p.category_id))
})

const suggestedProducts = computed(() => {
  if (!product.value?.suggested_products || !Array.isArray(product.value.suggested_products)) return []
  return products.value.filter(p => product.value.suggested_products.includes(p.id))
})

const selectedSize = ref(0)
const selectedAddons = ref([])
const specialNotes = ref('')
const quantity = ref(1)
const currentSlide = ref(0)
const galleryRef = ref(null)
const imageViewerOpen = ref(false)
const viewerIndex = ref(0)

// ✅ SEO & Metadata
watch(() => product.value, (newProd) => {
  if (newProd) {
    document.title = `${newProd.name_ar || newProd.name_en || newProd.name} | ${settings.value?.site_name || 'Restaurant App'}`
    const metaDesc = document.querySelector('meta[name="description"]')
    if (metaDesc) metaDesc.setAttribute('content', newProd.description_ar || newProd.description_en || 'أفضل الوجبات في مطعمنا')
  }
}, { immediate: true })

// ✅ Video Helper
const getYoutubeId = (url) => {
  if (!url) return null
  // Supports watch?v=, .be/, embed/, and shorts/
  const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=|shorts\/)([^#&?]*).*/
  const match = url.match(regExp)
  return (match && match[2].length === 11) ? match[2] : null
}

const isVideoDirect = computed(() => {
  if (!product.value?.video_url) return false
  return product.value.video_url.match(/\.(mp4|webm|ogg)$/) !== null
})

const youtubeId = computed(() => getYoutubeId(product.value?.video_url))

// ✅ Wishlist State
const isInWishlist = ref(false)
const justAdded = ref(false)

// ✅ Toggle Wishlist Function
const toggleWishlist = () => {
  const saved = JSON.parse(localStorage.getItem('wishlist_items') || '[]')
  const exists = saved.find(i => i.id === product.value.id)
  
  if (exists) {
    // Remove from wishlist
    const updated = saved.filter(i => i.id !== product.value.id)
    localStorage.setItem('wishlist_items', JSON.stringify(updated))
    isInWishlist.value = false
  } else {
    // Add to wishlist
    saved.push({ 
      id: product.value.id, 
      name: product.value.name_ar || product.value.name_en, 
      price: product.value.sale_price || product.value.regular_price, 
      rating: product.value.rating || '4.8',
      image: (product.value.images && product.value.images.length > 0) ? product.value.images[0] : null
    })
    localStorage.setItem('wishlist_items', JSON.stringify(saved))
    isInWishlist.value = true
    
    // Visual feedback
    justAdded.value = true
    setTimeout(() => { justAdded.value = false }, 1000)
    
    if (navigator.vibrate) navigator.vibrate(20)
  }
}

// ✅ LIVE PRICE CALCULATION
const totalPrice = computed(() => {
  if (!product.value) return 0
  
  let base = Number(product.value.sale_price) || Number(product.value.regular_price) || 0
  
  if (product.value.sizes && product.value.sizes[selectedSize.value]) {
    base += (Number(product.value.sizes[selectedSize.value].price_modifier || product.value.sizes[selectedSize.value].extra_price) || 0)
  }
  
  selectedAddons.value.forEach(index => {
    if (product.value.addons && product.value.addons[index]) {
      base += (Number(product.value.addons[index].price_modifier || product.value.addons[index].extra_price) || 0)
    }
  })
  
  const total = base * (Number(quantity.value) || 1)
  return total.toFixed(2)
})

// ✅ MED-10 FIX: Removed console.log from production — no information disclosure
// Price updates are reactive via computed, no watch needed

const handleGalleryScroll = () => {
  if (!galleryRef.value) return
  currentSlide.value = Math.round(galleryRef.value.scrollLeft / galleryRef.value.clientWidth)
}

const scrollToSlide = (index) => {
  if (!galleryRef.value) return
  galleryRef.value.scrollTo({ left: index * galleryRef.value.clientWidth, behavior: 'smooth' })
}

const openImageViewer = (index) => { 
  viewerIndex.value = index
  imageViewerOpen.value = true 
  document.body.style.overflow = 'hidden' 
}

const closeImageViewer = () => { 
  imageViewerOpen.value = false 
  document.body.style.overflow = '' 
}

const prevImage = () => { 
  if (!product.value?.images?.length) return
  viewerIndex.value = viewerIndex.value > 0 ? viewerIndex.value - 1 : product.value.images.length - 1 
}

const nextImage = () => { 
  if (!product.value?.images?.length) return
  viewerIndex.value = viewerIndex.value < product.value.images.length - 1 ? viewerIndex.value + 1 : 0 
}

const addSuggestedItem = (item) => {
  cart.addItem({
    id: item.id, // ✅ MED-11 FIX: Use stable product ID for proper cart deduplication
    productId: item.id,
    name: currentLang.value === 'ar' ? item.name_ar : item.name_en,
    price: parseFloat(item.sale_price || item.regular_price),
    image: (item.images && item.images.length > 0) ? item.images[0] : (item.primary_image || null),
    quantity: 1,
    type: 'product'
  })
  if (navigator.vibrate) navigator.vibrate(20)
}

const addItemToStore = () => {
  if (!product.value) return
  const unitPrice = parseFloat(totalPrice.value) / quantity.value
  const addonsIds = selectedAddons.value.sort().join(',')
  const cartId = `${product.value.id}-s${selectedSize.value}-a${addonsIds}`
  
  cart.addItem({
    id: cartId,
    productId: product.value.id,
    name: product.value.name,
    price: unitPrice,
    image: (product.value.images && product.value.images.length > 0) ? product.value.images[0] : (product.value.primary_image || null),
    quantity: quantity.value,
    size: product.value.sizes && product.value.sizes[selectedSize.value] ? (product.value.sizes[selectedSize.value].name_ar || product.value.sizes[selectedSize.value].name_en) : null,
    addons: selectedAddons.value.map(index => product.value.addons && product.value.addons[index] ? (product.value.addons[index].name_ar || product.value.addons[index].name_en) : null).filter(Boolean),
    notes: specialNotes.value,
    type: 'product'
  })
}

const handleAddToCart = () => {
  addItemToStore()
  if (navigator.vibrate) navigator.vibrate(40)
  setTimeout(() => cart.toggleOverlay(), 400)
}

const handleCheckout = () => {
  addItemToStore()
  if (navigator.vibrate) navigator.vibrate(40)
  router.push('/checkout')
}

// ✅ Load wishlist status on mount
// ✅ Watch product load and check wishlist status safely
watch(product, (newProd) => {
  if (newProd) {
    const saved = JSON.parse(localStorage.getItem('wishlist_items') || '[]')
    isInWishlist.value = saved.some(i => i.id === newProd.id)
  }
}, { immediate: true })
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
.safe-pb { padding-bottom: env(safe-area-inset-bottom, 20px); }

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>