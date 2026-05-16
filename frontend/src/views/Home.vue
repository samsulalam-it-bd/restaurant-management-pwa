<template>
  <div class="min-h-screen bg-gray-50 pb-24">
    
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 transition-all duration-300">
      <div v-if="settings.banner_active" class="bg-green-600 text-white text-center py-1.5 text-[10px] font-bold px-4">
        {{ settings.banner_text }}
      </div>
      <div class="h-safe-top"></div>
      
      <div class="flex items-center justify-center py-3 px-4">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg overflow-hidden border border-gray-100">
            <img v-if="settings.logo" :src="settings.logo" class="w-full h-full object-contain" alt="Logo">
            <span v-else class="text-2xl">🍽️</span>
          </div>
          <div class="text-center">
            <h1 class="text-lg font-bold text-gray-800 leading-tight">{{ settings.site_name || t('home') }}</h1>
            <p class="text-[10px] text-gray-500 opacity-70">{{ currentLang === 'ar' ? 'أشهى المأكولات' : 'Delicious Food' }}</p>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between px-4 pb-3">
        <div class="flex items-center gap-3">
          <div class="relative z-[100] flex-shrink-0">
            <NotificationBell />
          </div>

          <div class="flex items-center gap-2 cursor-pointer flex-shrink-0" @click="detectLocation">
            <span class="text-xl text-green-600">📍</span>
            <div class="flex flex-col text-right">
              <span class="text-[10px] text-gray-500">{{ t('delivery_to') }}</span>
              <span class="text-sm font-bold text-gray-800 flex items-center gap-1 truncate max-w-[120px]">
                {{ locationText }}
                <svg v-if="!isLocating" class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </span>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
          <button @click="showSearch = !showSearch" class="p-2.5 bg-gray-100 rounded-full hover:bg-gray-200 transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </button>
          <button @click="cart.toggleOverlay()" class="p-2.5 bg-green-600 text-white rounded-full hover:bg-green-700 transition relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span v-if="cart.cartCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white">
              {{ cart.cartCount }}
            </span>
          </button>
        </div>
      </div>

      <Transition name="slide-down">
        <div v-if="showSearch" class="px-4 pb-3 border-t border-gray-100 pt-3">
          <div class="relative">
            <input v-model="searchQuery" type="text" :placeholder="t('search')" 
                   class="w-full p-3 pr-12 bg-gray-100 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white transition text-sm" ref="searchInput">
            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <button v-if="searchQuery" @click="searchQuery = ''" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
        </div>
      </Transition>
      
      <!-- Store Closed Banner -->
      <div v-if="settings.store_status === 'closed'" 
           class="bg-red-600 text-white text-center py-2 text-xs font-bold px-4 flex items-center justify-center gap-2">
        <span>🚫</span>
        <span>{{ currentLang === 'ar' ? 'المطعم مغلق حالياً - لا نستقبل طلبات جديدة' : 'Store is currently closed - No new orders' }}</span>
      </div>
    </header>

    <div :style="{ height: (showSearch ? (settings.banner_active ? 230 : 198) : (settings.banner_active ? 155 : 125)) + 'px' }" class="transition-all duration-300"></div>

    <section class="px-0 mt-2 mb-4 overflow-hidden">
      <div class="relative h-96 md:h-[460px]">
        <div class="relative h-full overflow-hidden">
          <TransitionGroup name="slide-fade" tag="div" class="absolute inset-0">
            <div v-for="(slide, index) in activeSliders" :key="slide.id" 
                 v-show="currentSlide === index"
                 class="absolute inset-0 w-full h-full flex flex-col items-center justify-center px-4"
                 :class="slide.gradient || 'bg-gradient-to-br from-green-600 via-emerald-500 to-teal-500'">
              <div class="absolute inset-0 overflow-hidden z-10 pointer-events-none opacity-20" :style="slide.image ? `background-image: url(${slide.image}); background-size: cover; background-position: center;` : ''"></div>
              <div class="relative z-20 w-full flex flex-col items-center justify-center px-4">
                <div class="text-white font-bold text-lg tracking-wider opacity-90 drop-shadow-md mb-2">
                  {{ settings.site_name || 'مطعمنا' }}
                </div>
                <div class="relative w-52 h-52 md:w-64 md:h-64 mb-4">
                  <div class="absolute inset-0 rounded-full bg-white/25 blur-3xl animate-pulse"></div>
                  <div class="relative w-full h-full rounded-full bg-white/15 backdrop-blur-sm flex items-center justify-center text-7xl md:text-8xl shadow-2xl transform hover:scale-105 transition-transform duration-500 border-4 border-white/20 overflow-hidden">
                    <!-- ✅ Slider Image: Lazy loading যুক্ত করা হয়েছে -->
                    <img v-if="slide.image" :src="slide.image" class="w-full h-full object-cover" loading="lazy" alt="Slider Image">
                    <span v-else>🍽️</span>
                  </div>
                </div>
                <div class="text-center mb-4">
                  <h2 class="text-4xl md:text-6xl font-black text-white mb-2 transform -rotate-2 drop-shadow-2xl tracking-tight">
                    {{ slide.title_ar }}
                  </h2>
                  <p class="text-white/90 text-sm md:text-base font-medium max-w-md mx-auto leading-relaxed drop-shadow-md">
                    {{ slide.description_ar }}
                  </p>
                </div>
                <div class="flex gap-4 z-30 mb-16">
                  <button @click="handleSliderClick(slide)" 
                          class="px-7 py-2.5 bg-white text-gray-800 rounded-full font-bold hover:bg-gray-100 transition-all shadow-lg flex items-center gap-2 active:scale-95 text-sm">
                    <span>{{ slide.button_text_ar || slide.button_text || (currentLang === 'ar' ? 'اطلب الآن' : 'Order Now') }}</span>
                  </button>
                </div>
              </div>
            </div>
          </TransitionGroup>
        </div>
        <button @click="prevSlide" class="absolute left-4 top-1/2 -translate-y-1/2 z-40 w-10 h-10 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all hover:scale-110 border border-white/30">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="nextSlide" class="absolute right-4 top-1/2 -translate-y-1/2 z-40 w-10 h-10 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all hover:scale-110 border border-white/30">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-40 flex gap-2">
          <button v-for="(slide, index) in activeSliders" :key="slide.id"
                  @click="currentSlide = index"
                  :class="currentSlide === index ? 'w-8 bg-white' : 'w-2 bg-white/50'"
                  class="h-2 rounded-full transition-all duration-300">
          </button>
        </div>
      </div>
    </section>

    <section v-if="wishlist.items.length > 0" class="px-4 mb-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
          <span class="text-red-500">❤️</span> {{ t('wishlist') }}
        </h3>
        <button @click="$router.push('/wishlist')" class="text-xs text-green-600 font-bold">{{ currentLang === 'ar' ? 'عرض الكل' : 'View All' }}</button>
      </div>
      
      <div class="flex overflow-x-auto gap-4 pb-2 scrollbar-hide snap-x pt-1">
        <div v-for="item in wishlist.items" :key="item.id" 
             class="snap-center shrink-0 w-28 flex flex-col items-center group cursor-pointer"
             @click="$router.push(`/product/${item.id}`)">
          
          <div class="relative w-24 h-24 mb-2">
            <button @click.stop="wishlist.removeItem(item.id)" 
                    class="absolute top-0 right-0 z-20 w-7 h-7 bg-red-500 text-white border-[2px] border-white rounded-full flex items-center justify-center shadow-md hover:scale-110 active:scale-90 transition hover:bg-red-600">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
            <div class="w-full h-full rounded-full bg-white shadow-md border-2 border-gray-100 flex items-center justify-center text-4xl overflow-hidden group-hover:border-green-500 group-hover:shadow-lg transition-all duration-300">
              <img v-if="item.image" :src="item.image" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" alt="Wishlist Item">
              <span v-else class="group-hover:scale-110 transition-transform duration-300">🍔</span>
            </div>
          </div>

          <h4 class="text-xs font-bold text-gray-800 text-center truncate w-full px-1">{{ item.name }}</h4>
          <p class="text-xs text-green-600 font-bold mt-0.5">{{ item.price }} ر.س</p>
          <button @click.stop="addToCart(item)" 
                  class="mt-2 w-7 h-7 bg-green-600 text-white rounded-full flex items-center justify-center shadow-sm hover:bg-green-700 active:scale-90 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          </button>
        </div>
      </div>
    </section>

    <section :class="showSearch ? 'top-[198px]' : 'top-[125px]'" 
             class="sticky z-40 bg-gray-50/95 backdrop-blur-sm py-3 px-4 border-b border-gray-100"
             style="transform: translateZ(0); -webkit-transform: translateZ(0); backface-visibility: hidden;">
      <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-bold text-gray-800">{{ t('categories') }}</h3>
      </div>
      <div class="flex overflow-x-auto gap-2 scrollbar-hide">
        <button @click="selectedCategory = 'all'"
                :class="selectedCategory === 'all' ? 'bg-green-600 text-white shadow-md scale-105' : 'bg-white text-gray-600 border border-gray-200'"
                class="snap-center shrink-0 flex flex-col items-center justify-center w-16 h-16 rounded-xl transition-all">
          <span class="text-xl mb-0.5">🍽️</span>
          <span class="text-[10px] font-bold">{{ currentLang === 'en' ? 'All' : 'الكل' }}</span>
        </button>
        <button v-for="cat in activeCategories" :key="cat.id"
                @click="selectedCategory = cat.id"
                :class="selectedCategory === cat.id ? 'bg-green-600 text-white shadow-md scale-105' : 'bg-white text-gray-600 border border-gray-200'"
                class="snap-center shrink-0 flex flex-col items-center justify-center w-16 h-16 rounded-xl transition-all">
          <img v-if="cat.image" :src="cat.image" loading="lazy" class="w-6 h-6 object-cover rounded-full mb-0.5" alt="Category Icon">
          <span v-else class="text-xl mb-0.5">{{ cat.icon }}</span>
          <span class="text-[10px] font-bold">{{ cat.name }}</span>
        </button>
      </div>
    </section>

    <section class="px-4 py-4">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">
          {{ searchQuery ? t('search_results') : (selectedCategory === 'all' ? t('all_items') : categories.find(c => c.id === selectedCategory)?.name || t('categories')) }}
        </h3>
        <span class="text-xs text-gray-500">{{ filteredProducts.length }} {{ t('items') }}</span>
      </div>

      <div v-if="loading" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div v-for="n in 6" :key="n" class="bg-white h-56 rounded-2xl animate-pulse"></div>
      </div>

      <div v-else-if="filteredProducts.length > 0">
        <!-- Layout Sections (When 'All' is selected and sections exist) -->
        <template v-if="selectedCategory === 'all' && !searchQuery && settings.menu_layout?.length > 0">
          <div v-for="section in settings.menu_layout" :key="section.id" class="mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <span class="w-1.5 h-6 bg-green-600 rounded-full"></span>
              {{ section.title_ar }}
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
              <div v-for="product in (
                section.type === 'featured' ? products.filter(p => p.is_featured && p.is_active) :
                section.type === 'all' ? products.filter(p => p.is_active) :
                products.filter(p => section.categories?.includes(p.category_id) && p.is_active)
              )" :key="product.id"
                   class="bg-white rounded-2xl p-3 shadow-sm hover:shadow-md transition cursor-pointer group relative"
                   @click="$router.push(`/product/${product.id}`)">
                
                <button @click.stop="wishlist.toggleWishlist(product)" 
                        class="absolute top-2 left-2 z-10 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm hover:scale-110 active:scale-90 transition">
                  <svg class="w-4 h-4" :class="wishlist.isInWishlist(product.id) ? 'text-red-500 fill-red-500' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                  </svg>
                </button>

                <div class="relative h-32 bg-gray-100 rounded-xl mb-3 overflow-hidden">
                  <span v-if="product.sale_price" class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-10">
                    خصم {{ Math.round(((product.regular_price - product.sale_price)/product.regular_price)*100) }}٪
                  </span>
                  <div v-if="!product.in_stock" class="absolute inset-0 bg-black/60 backdrop-blur-md z-20 flex flex-col items-center justify-center p-2 text-center">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 border border-white/30">
                      <span class="text-xl">🚫</span>
                    </div>
                    <span class="text-white px-3 py-1 rounded-lg font-black text-xs shadow-2xl uppercase tracking-wider">{{ t('out_of_stock') }}</span>
                  </div>
                  
                  <!-- ✅ Layout Section: Image Logic Updated -->
                  <div v-if="product.primary_image || (product.images && product.images.length > 0)" class="w-full h-full">
                    <img :src="product.primary_image || product.images[0]" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                         :class="!product.in_stock ? 'grayscale opacity-50' : ''" 
                         loading="lazy" 
                         alt="Product Image">
                  </div>
                  <div v-else class="w-full h-full flex items-center justify-center text-4xl bg-gray-50 group-hover:scale-105 transition-transform duration-300">🍔</div>
                </div>

                <h4 class="font-bold text-sm text-gray-800 mb-1 truncate">{{ product.name }}</h4>
                <div class="flex justify-between items-center mt-1">
                  <span class="text-green-600 font-bold text-sm">{{ product.sale_price || product.regular_price }} ر.س</span>
                  <button @click.stop="product.in_stock && addToCart(product, $event)" 
                          :class="!product.in_stock ? 'bg-gray-300 cursor-not-allowed' : 'bg-green-600 active:scale-90 shadow-md'"
                          class="text-white w-8 h-8 rounded-full flex items-center justify-center transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </template>

        <!-- Default Grid (When a category is selected OR searching OR no sections) -->
        <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div v-for="product in filteredProducts" :key="product.id"
               class="bg-white rounded-2xl p-3 shadow-sm hover:shadow-md transition cursor-pointer group relative"
               @click="$router.push(`/product/${product.id}`)">
            
            <button @click.stop="wishlist.toggleWishlist(product)" 
                    class="absolute top-2 left-2 z-10 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-sm hover:scale-110 active:scale-90 transition">
              <svg class="w-4 h-4" :class="wishlist.isInWishlist(product.id) ? 'text-red-500 fill-red-500' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </button>

            <div class="relative h-32 bg-gray-100 rounded-xl mb-3 overflow-hidden">
              <span v-if="product.sale_price" class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-10">
                خصم {{ Math.round(((product.regular_price - product.sale_price)/product.regular_price)*100) }}٪
              </span>
              <div v-if="!product.in_stock" class="absolute inset-0 bg-black/60 backdrop-blur-md z-20 flex flex-col items-center justify-center p-2 text-center">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 border border-white/30">
                  <span class="text-xl">🚫</span>
                </div>
                <span class="text-white px-3 py-1 rounded-lg font-black text-xs shadow-2xl uppercase tracking-wider">{{ t('out_of_stock') }}</span>
              </div>
              <button @click.stop="product.in_stock && addToCart(product, $event)" 
                      :class="!product.in_stock ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 opacity-0 group-hover:opacity-100 shadow-lg active:scale-90'"
                      class="absolute bottom-2 left-2 w-8 h-8 text-white rounded-full flex items-center justify-center transition-all z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              </button>

              <!-- ✅ Default Grid Section: Image Logic Updated -->
              <div v-if="product.primary_image || (product.images && product.images.length > 0)" class="w-full h-full">
                <img :src="product.primary_image || product.images[0]" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                     :class="!product.in_stock ? 'grayscale opacity-50' : ''" 
                     loading="lazy" 
                     alt="Product Image">
              </div>
              <div v-else class="w-full h-full flex items-center justify-center text-4xl bg-gray-50 group-hover:scale-105 transition-transform duration-300">🍔</div>
            </div>

            <h4 class="font-bold text-sm text-gray-800 mb-1 truncate">{{ product.name }}</h4>
            <div class="flex items-center gap-1 mb-2">
              <span class="text-yellow-400 text-xs">⭐</span>
              <span class="text-xs text-gray-500">{{ product.rating || '4.8' }}</span>
              <span class="text-gray-300">|</span>
              <span class="text-xs text-gray-500">{{ product.time || '20 د' }}</span>
            </div>

            <div class="flex justify-between items-center mt-1">
              <div class="flex flex-col">
                <span class="text-green-600 font-bold text-sm">{{ product.sale_price || product.regular_price }} ر.س</span>
                <span v-if="product.sale_price" class="text-[10px] text-gray-400 line-through">{{ product.regular_price }} ر.س</span>
              </div>
              <button @click.stop="product.in_stock && addToCart(product, $event)" 
                      :class="!product.in_stock ? 'bg-gray-300 cursor-not-allowed' : 'bg-green-600 active:scale-90 shadow-md'"
                      class="md:hidden text-white w-8 h-8 rounded-full flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div v-else-if="searchQuery" class="text-center py-12">
        <div class="text-6xl mb-3">🔍</div>
        <p class="text-gray-500 font-bold mb-1">لم نجد نتائج لـ "{{ searchQuery }}"</p>
        <p class="text-sm text-gray-400">جرب البحث بكلمات أخرى</p>
      </div>
      <div v-else class="text-center py-12">
        <span class="text-4xl mb-3 block">🍽️</span>
        <p class="text-gray-500">لا توجد منتجات في هذا القسم حالياً</p>
      </div>
    </section>

    <section class="px-4 pb-6" v-if="!searchQuery">
      <h3 class="text-lg font-bold text-gray-800 mb-3">عروض الكومبو 🔥</h3>
      <div class="flex overflow-x-auto gap-3 pb-2 scrollbar-hide">
        <div v-for="combo in comboOffers" :key="combo.id" class="shrink-0 w-64 bg-gradient-to-br from-orange-50 to-white rounded-2xl p-4 border border-orange-100">
          <div class="flex justify-between items-start mb-2">
            <span class="bg-orange-100 text-orange-700 text-[10px] font-bold px-2 py-1 rounded-full">وفر ٢٠٪</span>
            <span class="text-2xl">🎁</span>
          </div>
          <div class="relative h-32 bg-gray-100 rounded-xl mb-3 overflow-hidden">
            <img v-if="combo.image" :src="combo.image" class="w-full h-full object-cover" loading="lazy" alt="Combo Image">
            <div v-else class="w-full h-full flex items-center justify-center text-5xl bg-gray-50">🎁</div>
          </div>
          <h4 class="font-bold text-sm mb-1">{{ combo.name_ar }}</h4>
          <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ combo.description_ar }}</p>
          <div class="flex justify-between items-center">
            <span class="text-green-600 font-bold text-sm">{{ combo.combo_price }} ر.س</span>
            <button class="text-xs bg-green-600 text-white px-3 py-1.5 rounded-lg font-bold" @click="addToCart(combo, null)">اطلب الآن</button>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'
import { useAppData } from '@/composables/useAppData'
import { useLanguage } from '@/composables/useLanguage'
import NotificationBell from '@/components/NotificationBell.vue'

const { products, categories, combos: comboOffers, sliders, settings } = useAppData()
const { t, currentLang, setLang } = useLanguage()
const cart = useCartStore()
const wishlist = useWishlistStore()
const currentSlide = ref(0)
const selectedCategory = ref('all')
const loading = ref(false)
const showSearch = ref(false)
const searchQuery = ref('')
const searchInput = ref(null)
const isLocating = ref(false)
const locationText = ref('جاري التحديد...')
let slideInterval = null

const loadFavorites = () => {}
const isFavorited = (id) => {}
const toggleFavorite = (id) => {}
const removeFromFavorites = (id) => {}
const addToCartFromFavorites = (item) => {}

// Data
const activeCategories = computed(() => categories.value.filter(c => c.is_active))
const activeSliders = computed(() => sliders.value.filter(s => s.is_active))

const filteredProducts = computed(() => {
  let result = products.value.filter(p => p.is_active)
  if (selectedCategory.value !== 'all') result = result.filter(p => p.category_id === selectedCategory.value)
  if (searchQuery.value.trim()) {
    const query = searchQuery.value.trim().toLowerCase()
    result = result.filter(p => 
      (p.name_ar && p.name_ar.toLowerCase().includes(query)) || 
      (p.name_en && p.name_en.toLowerCase().includes(query)) ||
      (p.name && p.name.toLowerCase().includes(query))
    )
  }
  return result
})

watch(showSearch, (val) => { if (val) nextTick(() => { if (searchInput.value) searchInput.value.focus() }) })

const detectLocation = () => {
  if (!navigator.geolocation) { locationText.value = 'المتصفح لا يدعم الموقع'; return }
  isLocating.value = true; locationText.value = 'جاري التحديد...'
  navigator.geolocation.getCurrentPosition(
    async (position) => {
      const { latitude: lat, longitude: lng } = position.coords
      try {
        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=ar`)
        const data = await res.json()
        const addr = data.address || {}
        const city = addr.city || addr.town || addr.village || 'الرياض'
        const district = addr.suburb || addr.neighbourhood || addr.city_district || ''
        locationText.value = district ? `${district}, ${city}` : city
        localStorage.setItem('userLocation', JSON.stringify({ lat, lng, city, district, full: data.display_name }))
      } catch { locationText.value = 'الرياض' }
      finally { isLocating.value = false }
    },
    () => {
      const saved = localStorage.getItem('userLocation')
      if (saved) { try { const l = JSON.parse(saved); locationText.value = l.district ? `${l.district}, ${l.city}` : l.city } catch { locationText.value = 'الرياض' } }
      else locationText.value = 'الرياض'
      isLocating.value = false
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 }
  )
}

const addToCart = (product, event) => {
  if (settings.value.store_status === 'closed') {
    alert(currentLang.value === 'ar' ? 'المطعم مغلق حالياً' : 'Store is closed')
    return
  }
  const price = product.combo_price || product.sale_price || product.regular_price || 0
  const name = product.name_ar || product.name || 'محصول'
  const image = product.image || product.primary_image || null
  
  cart.addItem({ 
    id: product.id, 
    name: name, 
    price: price, 
    image: image, 
    quantity: 1,
    type: product.combo_price ? 'combo' : 'product'
  })
  
  if (event) createFlyingAnimation(event.target)
  if (navigator.vibrate) navigator.vibrate(30)
}

const createFlyingAnimation = (from) => {
  const el = document.createElement('div')
  el.className = 'fixed z-[10000] pointer-events-none text-2xl opacity-50'
  el.textContent = '🍔'
  el.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)'
  const r = from.getBoundingClientRect()
  el.style.left = r.left + 'px'; el.style.top = r.top + 'px'
  document.body.appendChild(el)
  setTimeout(() => {
    const t = document.querySelector('[class*="fixed bottom-6 right-4"]')
    if (t) { const tr = t.getBoundingClientRect(); el.style.left = tr.left + 'px'; el.style.top = tr.top + 'px'; el.style.transform = 'scale(0.3)'; el.style.opacity = '0' }
  }, 50)
  setTimeout(() => el.remove(), 650)
}

const quickAdd = (id) => { const p = products.value.find(x => x.id === id); if (p) addToCart(p, null) }
const router = useRouter()
const handleSliderClick = (slide) => {
  if (!slide.link_type || slide.link_type === 'none') return

  if (slide.link_type === 'product' && slide.link_id) {
    router.push(`/product/${slide.link_id}`)
  } else if (slide.link_type === 'category' && slide.link_id) {
    selectedCategory.value = Number(slide.link_id)
    // Scroll to products section
    const el = document.querySelector('.sticky.z-40')
    if (el) el.scrollIntoView({ behavior: 'smooth' })
  } else if (slide.link_type === 'external' && slide.button_link) {
    if (slide.button_link.startsWith('http')) {
      window.open(slide.button_link, '_blank')
    } else {
      router.push(slide.button_link)
    }
  }
}

const prevSlide = () => { currentSlide.value = currentSlide.value === 0 ? activeSliders.value.length - 1 : currentSlide.value - 1 }
const nextSlide = () => { currentSlide.value = (currentSlide.value + 1) % activeSliders.value.length }

onMounted(() => {
  loadFavorites()
  window.addEventListener('storage', loadFavorites)
  detectLocation()
  slideInterval = setInterval(() => { 
    if (activeSliders.value.length > 0) {
      currentSlide.value = (currentSlide.value + 1) % activeSliders.value.length 
    }
  }, 5000)
})

onUnmounted(() => {
  window.removeEventListener('storage', loadFavorites)
  if (slideInterval) clearInterval(slideInterval)
})
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
.truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.h-safe-top { height: env(safe-area-inset-top, 0); }
.slide-down-enter-active, .slide-down-leave-active { transition: all 0.3s ease; }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-10px); }
.slide-fade-enter-active { transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
.slide-fade-leave-active { transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
.slide-fade-enter-from { opacity: 0; transform: translateX(80px) scale(0.95); }
.slide-fade-leave-to { opacity: 0; transform: translateX(-80px) scale(0.95); }
@keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-15px) rotate(4deg); } }
.animate-float { animation: float 4s ease-in-out infinite; }
</style>