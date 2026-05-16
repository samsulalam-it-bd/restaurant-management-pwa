<template>
  <div class="min-h-screen bg-gray-50 pb-24 pt-20" dir="rtl">
    
    <!-- Page Title -->
    <div class="px-4 mb-4">
      <h1 class="text-2xl font-bold text-gray-800">قائمة الطعام</h1>
      <p class="text-sm text-gray-500 mt-1">اختر من أشهى الأطباق لدينا</p>
    </div>

    <!-- ١. Sticky Category Filter -->
    <section class="sticky top-20 z-40 bg-gray-50/95 backdrop-blur-sm py-3 mb-2 border-b border-gray-200">
      <div class="flex overflow-x-auto gap-3 px-4 scrollbar-hide snap-x">
        <button @click="selectedCategory = 'all'"
                :class="selectedCategory === 'all' ? 'bg-green-600 text-white shadow-md scale-105' : 'bg-white text-gray-600 border border-gray-200'"
                class="snap-center shrink-0 flex items-center gap-2 px-4 py-2 rounded-full transition-all text-sm font-bold whitespace-nowrap">
          <span>🍽️</span> الكل
        </button>
        <button v-for="cat in activeCategories" :key="cat.id"
                @click="selectedCategory = cat.id"
                :class="selectedCategory === cat.id ? 'bg-green-600 text-white shadow-md scale-105' : 'bg-white text-gray-600 border border-gray-200'"
                class="snap-center shrink-0 flex items-center gap-2 px-4 py-2 rounded-full transition-all text-sm font-bold whitespace-nowrap">
          <img v-if="cat.image" :src="cat.image" loading="lazy" class="w-4 h-4 object-cover rounded-full">
          <span v-else>{{ cat.icon }}</span> {{ cat.name }}
        </button>
      </div>
    </section>

    <!-- ٢. Menu Items List with ❤️ Button -->
    <main class="px-4 py-4 space-y-5">
      
      <div v-if="loading" class="grid grid-cols-1 gap-5">
        <div v-for="n in 4" :key="n" class="bg-white h-32 rounded-2xl animate-pulse"></div>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div v-for="product in filteredProducts" :key="product.id"
             class="bg-white rounded-2xl p-3 shadow-sm border border-gray-100 hover:shadow-md transition-all flex gap-4 items-center group cursor-pointer relative"
             @click="$router.push(`/product/${product.id}`)">
          
          <!-- ❤️ Favorite Button -->
          <button @click.stop="toggleFavorite(product.id)" 
                  class="absolute top-3 left-3 z-10 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm hover:scale-110 active:scale-90 transition">
            <svg class="w-4 h-4" :class="isFavorited(product.id) ? 'text-red-500 fill-red-500' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </button>
          
          <!-- Product Image -->
          <div class="relative w-24 h-24 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
            <span v-if="product.sale_price" class="absolute top-1 left-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md z-10">
              خصم
            </span>
            <img v-if="product.primary_image" :src="product.primary_image" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
            <div v-else class="w-full h-full flex items-center justify-center text-4xl bg-gray-50 group-hover:scale-110 transition-transform duration-300">🍔</div>
          </div>

          <!-- Product Info -->
          <div class="flex-1 flex flex-col justify-between h-20 py-1">
            <div>
              <h3 class="font-bold text-gray-800 text-base leading-tight mb-1 group-hover:text-green-600 transition-colors">{{ product.name }}</h3>
              <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                <span class="flex items-center gap-1"><span class="text-yellow-400">⭐</span> {{ product.rating }}</span>
                <span class="text-gray-300">|</span>
                <span>{{ product.time }}</span>
              </div>
            </div>
            
            <!-- Price & Add Button -->
            <div class="flex items-center justify-between mt-auto">
              <div class="flex flex-col">
                <span class="text-green-600 font-bold text-lg">{{ product.sale_price || product.regular_price }} <span class="text-xs font-normal text-gray-500">ر.س</span></span>
                <span v-if="product.sale_price" class="text-[10px] text-gray-400 line-through">{{ product.regular_price }} ر.س</span>
              </div>
              
              <button @click.stop="addToCart(product, $event)" 
                      class="w-9 h-9 bg-green-600 text-white rounded-full flex items-center justify-center shadow-sm hover:bg-green-700 active:scale-90 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              </button>
            </div>
          </div>

        </div>
      </div>
      
      <div v-if="filteredProducts.length === 0 && !loading" class="text-center py-12">
        <span class="text-4xl mb-3 block">🍽️</span>
        <p class="text-gray-500">لا توجد منتجات في هذا القسم حالياً</p>
      </div>

    </main>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useCartStore } from '@/stores/cart'
import { useAppData } from '@/composables/useAppData'

const { products, categories } = useAppData()
const cart = useCartStore()
const selectedCategory = ref('all')
const loading = ref(false)
const favorites = ref([])

// Load Favorites
const loadFavorites = () => {
  const saved = localStorage.getItem('wishlist_items')
  favorites.value = saved ? JSON.parse(saved) : []
}

const isFavorited = (id) => {
  return favorites.value.some(i => i.id === id)
}

const toggleFavorite = (id) => {
  const saved = JSON.parse(localStorage.getItem('wishlist_items') || '[]')
  const exists = saved.find(i => i.id === id)
  
  if (exists) {
    const updated = saved.filter(i => i.id !== id)
    localStorage.setItem('wishlist_items', JSON.stringify(updated))
  } else {
    const product = products.value.find(p => p.id === id)
    if (product) {
      saved.push({ 
        id: product.id, 
        name: product.name, 
        price: product.sale_price || product.regular_price, 
        rating: product.rating,
        image: null
      })
      localStorage.setItem('wishlist_items', JSON.stringify(saved))
      if (navigator.vibrate) navigator.vibrate(20)
    }
  }
  loadFavorites()
}

const addToCart = (product, event) => {
  cart.addItem({
    id: product.id,
    name: product.name,
    price: product.sale_price || product.regular_price,
    image: null,
    quantity: 1
  })
  if (navigator.vibrate) navigator.vibrate(30)
}

const activeCategories = computed(() => categories.value.filter(c => c.is_active))

const filteredProducts = computed(() => {
  let result = products.value.filter(p => p.is_active)
  if (selectedCategory.value !== 'all') {
    result = result.filter(p => p.category_id === selectedCategory.value)
  }
  return result
})

onMounted(() => {
  loadFavorites()
  window.addEventListener('storage', loadFavorites)
})
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>