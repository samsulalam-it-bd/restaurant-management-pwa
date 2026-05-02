<template>
  <div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4 text-center relative overflow-hidden" dir="rtl">
    
    <!-- Background Decorations -->
    <div class="absolute top-10 right-10 text-8xl opacity-10 animate-float-slow">🍔</div>
    <div class="absolute bottom-20 left-10 text-8xl opacity-10 animate-float-slow-delay">🍕</div>
    <div class="absolute top-1/3 left-5 text-6xl opacity-10 animate-float-slow">🥤</div>

    <!-- Main Content -->
    <div class="relative z-10 flex flex-col items-center">
      <!-- 404 Illustration -->
      <div class="relative mb-6">
        <div class="w-32 h-32 bg-green-100 rounded-full flex items-center justify-center shadow-inner">
          <span class="text-7xl">🤷‍️</span>
        </div>
        <div class="absolute -top-2 -right-2 bg-red-500 text-white text-sm font-bold w-8 h-8 flex items-center justify-center rounded-full shadow-lg animate-bounce">!</div>
      </div>

      <!-- Text -->
      <h1 class="text-6xl md:text-8xl font-black text-gray-800 mb-2 tracking-tight">404</h1>
      <h2 class="text-2xl md:text-3xl font-bold text-gray-700 mb-4">عذرًا! الصفحة غير موجودة</h2>
      <p class="text-gray-500 mb-8 max-w-md leading-relaxed">
        يبدو أنك تائه! ربما تم تغيير الرابط أو حذف الصفحة. لا تقلق، يمكنك العودة إلى القائمة باستخدام الزر أدناه.
      </p>

      <!-- Action Buttons -->
      <div class="flex flex-col sm:flex-row gap-4 w-full max-w-xs">
        <button @click="$router.push('/')" 
                class="flex-1 bg-gradient-to-r from-green-600 to-emerald-500 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl hover:from-green-700 hover:to-emerald-600 active:scale-95 transition flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          الصفحة الرئيسية
        </button>
        <button @click="$router.push('/menu')" 
                class="flex-1 bg-white border-2 border-green-600 text-green-600 py-4 rounded-xl font-bold hover:bg-green-50 active:scale-95 transition flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          عرض القائمة
        </button>
      </div>
    </div>

    <!-- Footer Note -->
    <p class="absolute bottom-6 text-xs text-gray-400">© {{ new Date().getFullYear() }} {{ settings?.site_name || 'مطعمنا' }}. All rights reserved.</p>
  </div>
</template>

<script setup>
import { useAppData } from '@/composables/useAppData'

const { settings } = useAppData()
</script>

<style scoped>
@keyframes float-slow {
  0%, 100% { transform: translateY(0px) rotate(0deg); }
  50% { transform: translateY(-20px) rotate(5deg); }
}
.animate-float-slow {
  animation: float-slow 6s ease-in-out infinite;
}
.animate-float-slow-delay {
  animation: float-slow 6s ease-in-out infinite 2s;
}
</style>