<template>
  <header class="fixed top-0 left-0 right-0 z-50 bg-primary text-white">
    <div class="h-safe-top"></div>
    
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between h-14">
        <!-- Logo -->
        <router-link to="/" class="flex items-center gap-2">
          <img v-if="settings?.logo" :src="settings.logo" class="h-8 w-8 object-contain">
          <span v-else class="text-2xl">🍽️</span>
          <span class="font-bold text-lg hidden sm:inline">
            {{ settings?.site_name || $t('home.title') }}
          </span>
        </router-link>
        
        <!-- Location & Search -->
        <div class="flex items-center gap-3">
          <button class="p-2 hover:bg-white/10 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </button>
          
          <button class="p-2 hover:bg-white/10 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </button>

          <!-- Language Toggle -->
          <div class="relative group">
            <button class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center text-[10px] font-black hover:bg-white/20 transition">
              {{ currentLang === 'ar' ? 'AR' : 'EN' }}
            </button>
            <div class="absolute top-full right-0 mt-2 w-32 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition-all z-[200]">
              <button v-for="l in [{c:'en',n:'English (EN)'}, {c:'ar',n:'العربية (AR)'}]" :key="l.c"
                      @click="setLang(l.c)"
                      class="w-full px-4 py-3 text-left text-xs text-gray-700 hover:bg-gray-50 first:rounded-t-xl last:rounded-b-xl border-b last:border-b-0"
                      :class="currentLang === l.c ? 'text-green-600 font-black bg-green-50' : 'font-bold'">
                {{ l.n }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { useAppData } from '@/composables/useAppData'
import { useLanguage } from '@/composables/useLanguage'

const { settings } = useAppData()
const { currentLang, setLang } = useLanguage()
</script>