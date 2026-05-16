<template>
  <Transition name="fade">
    <div v-if="!loaded" class="fixed inset-0 z-[10000] bg-white flex flex-col items-center justify-center p-6 text-center">
      <!-- Pulsing Logo Container -->
      <div class="relative w-24 h-24 mb-6">
        <div class="absolute inset-0 bg-green-500/10 rounded-full animate-ping"></div>
        <div class="relative bg-white rounded-full p-2 shadow-xl border border-gray-100 flex items-center justify-center w-full h-full">
          <img v-if="settings?.logo" :src="settings.logo" class="w-16 h-16 object-contain animate-pulse" alt="Logo">
          <span v-else class="text-4xl animate-bounce">🍔</span>
        </div>
      </div>

      <!-- Loading Text -->
      <h2 class="text-xl font-bold text-gray-800 mb-2">{{ settings?.site_name || 'Restaurant App' }}</h2>
      <div class="flex items-center gap-1.5">
        <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-bounce"></div>
        <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-bounce [animation-delay:0.2s]"></div>
        <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-bounce [animation-delay:0.4s]"></div>
      </div>
      
      <p class="mt-4 text-xs text-gray-400 uppercase tracking-widest font-medium">Loading deliciousness...</p>
    </div>
  </Transition>
</template>

<script setup>
import { useAppData } from '@/composables/useAppData'

const { settings, loaded } = useAppData()
</script>

<style scoped>
.fade-leave-active {
  transition: opacity 0.8s ease-in-out;
}
.fade-leave-to {
  opacity: 0;
}
</style>
