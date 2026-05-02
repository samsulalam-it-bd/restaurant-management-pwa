<template>
  <!-- ✅ Persistent Notification Bar (top) — shows until installed -->
  <Teleport to="body">

    <!-- 1. TOP Sticky Notification Bar -->
    <Transition name="slide-down">
      <div v-if="showNotificationBar && !isInstalled"
           class="fixed top-0 left-0 right-0 z-[999] bg-gradient-to-r from-green-600 to-emerald-500 text-white px-4 py-2.5 flex items-center justify-between gap-3 shadow-lg"
           style="padding-top: max(env(safe-area-inset-top, 0px), 8px)">
        <div class="flex items-center gap-2 flex-1 min-w-0">
          <span class="text-xl flex-shrink-0">📱</span>
          <div class="min-w-0">
            <p class="text-xs font-bold truncate">أضف التطبيق إلى شاشتك الرئيسية!</p>
            <p class="text-[10px] opacity-90 truncate">احصل على كوبون خصم {{ couponDetails.discount }}{{ couponDetails.type === 'percent' ? '%' : ' ر.س' }} مجاناً 🎁</p>
          </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
          <button @click="openInstallModal"
                  class="bg-white text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-green-50 active:scale-95 transition shadow-sm whitespace-nowrap">
            تثبيت الآن
          </button>
          <button @click="dismissBar"
                  class="text-white/80 hover:text-white p-1 rounded-full hover:bg-white/20 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
      </div>
    </Transition>

    <!-- 2. INSTALL MODAL with Coupon -->
    <Transition name="fade-scale">
      <div v-if="showModal"
           class="fixed inset-0 z-[1000] flex items-end justify-center sm:items-center p-4"
           style="background: rgba(0,0,0,0.65); backdrop-filter: blur(8px);"
           @click.self="closeModal">

        <div class="bg-white w-full max-w-sm rounded-3xl overflow-hidden shadow-2xl">
          <!-- Header Gradient -->
          <div class="bg-gradient-to-br from-green-500 via-emerald-500 to-teal-500 p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
              <div class="absolute -top-8 -left-8 w-32 h-32 bg-white rounded-full"></div>
              <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-white rounded-full"></div>
            </div>
            <div class="relative">
              <div class="w-20 h-20 bg-white rounded-2xl shadow-lg mx-auto flex items-center justify-center mb-3">
                <span class="text-4xl">🍔</span>
              </div>
              <h2 class="text-xl font-black text-white">حمّل تطبيقنا!</h2>
              <p class="text-white/90 text-sm mt-1">أسرع، أسهل، أفضل تجربة طعام</p>
            </div>
          </div>

          <!-- Coupon Gift Section -->
          <div class="mx-5 -mt-5 relative z-10">
            <div class="bg-gradient-to-r from-amber-400 to-orange-400 rounded-2xl p-4 shadow-lg text-center">
              <p class="text-white text-xs font-bold uppercase tracking-wider mb-1">🎁 هدية التثبيت</p>
              <div class="bg-white rounded-xl py-3 px-4">
                <p class="text-2xl font-black text-orange-500">
                  {{ couponDetails.discount }}{{ couponDetails.type === 'percent' ? '%' : ' ر.س' }} خصم
                </p>
                <p class="text-xs text-gray-500 mt-0.5">على طلبك القادم بمجرد التثبيت</p>
                <div class="mt-2 bg-orange-50 rounded-lg px-3 py-1.5 border border-orange-200 border-dashed">
                  <p class="text-orange-700 font-black tracking-widest text-sm">{{ couponDetails.code }}</p>
                </div>
                <p v-if="couponDetails.min_order > 0" class="text-[10px] text-gray-400 mt-1">
                  *صالح على الطلبات فوق {{ couponDetails.min_order }} ر.س
                </p>
              </div>
            </div>
          </div>

          <!-- Steps -->
          <div class="p-5 space-y-3 mt-2">
            <!-- Android: Show install button if available -->
            <button v-if="deferredPrompt"
                    @click="installPWA"
                    class="w-full bg-gradient-to-r from-green-600 to-emerald-500 text-white py-4 rounded-2xl font-bold text-base shadow-lg hover:shadow-xl active:scale-[0.98] transition-all flex items-center justify-center gap-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
              </svg>
              تثبيت التطبيق الآن
            </button>

            <!-- iOS / Manual: Show instructions -->
            <div v-else class="space-y-2">
              <p class="text-sm font-bold text-gray-700 text-center mb-3">📱 كيفية التثبيت:</p>
              <div v-for="(step, i) in iosSteps" :key="i"
                   class="flex items-start gap-3 bg-gray-50 p-3 rounded-xl">
                <div class="w-7 h-7 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">{{ i+1 }}</div>
                <div class="flex-1">
                  <p class="text-sm text-gray-700 font-medium">{{ step.text }}</p>
                  <p v-if="step.icon" class="text-lg mt-0.5">{{ step.icon }}</p>
                </div>
              </div>
            </div>

            <!-- Copy coupon button -->
            <button @click="copyCoupon"
                    class="w-full py-3 border-2 border-dashed border-green-400 text-green-700 rounded-2xl font-bold text-sm hover:bg-green-50 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
              {{ copied ? '✅ تم نسخ الكود!' : 'نسخ كود الخصم' }}
            </button>

            <button @click="closeModal" class="w-full py-2.5 text-gray-400 hover:text-gray-600 text-sm transition">
              ربما لاحقاً
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- 3. Install Success Toast -->
    <Transition name="slide-up">
      <div v-if="installSuccess"
           class="fixed bottom-24 left-4 right-4 z-[1001] bg-green-600 text-white py-4 px-5 rounded-2xl shadow-2xl flex items-center gap-3">
        <span class="text-2xl">🎉</span>
        <div>
          <p class="font-bold text-sm">تم التثبيت بنجاح!</p>
          <p class="text-xs opacity-90">كود خصمك: <strong>{{ couponDetails.code }}</strong></p>
        </div>
      </div>
    </Transition>

  </Teleport>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useAppData } from '@/composables/useAppData'

const { promoCodes, settings } = useAppData()

// ─── State ────────────────────────────────────
const deferredPrompt = ref(null)
const isInstalled = ref(false)
const showModal = ref(false)
const showNotificationBar = ref(false)
const installSuccess = ref(false)
const copied = ref(false)

// ─── Coupon Details ───────────────────────────
// Pull the first active install coupon from settings, OR find one from promoCodes
const couponDetails = computed(() => {
  // Try to get PWA-specific coupon from settings
  const pwaCoupon = settings.value?.pwa_install_coupon
  if (pwaCoupon && pwaCoupon.code) return pwaCoupon

  // Fall back to first active promo code
  const activeCode = promoCodes.value.find(p => p.is_active)
  if (activeCode) return { 
    code: activeCode.code, 
    discount: activeCode.discount,
    type: activeCode.type || 'percent',
    min_order: activeCode.min_order || 0
  }

  // Default fallback
  return { code: 'WELCOME10', discount: 10, type: 'percent', min_order: 0 }
})

// ─── iOS Steps ────────────────────────────────
const iosSteps = computed(() => {
  const isIOS = /iPhone|iPad|iPod/.test(navigator.userAgent)
  if (isIOS) {
    return [
      { text: 'اضغط على زر المشاركة في أسفل الشاشة', icon: '⬆️' },
      { text: 'مرر للأسفل واختر "إضافة إلى الشاشة الرئيسية"', icon: '➕' },
      { text: 'اضغط "إضافة" وستظهر أيقونة التطبيق', icon: '✅' },
    ]
  }
  return [
    { text: 'افتح قائمة المتصفح (⋮ أو ···)', icon: '⋮' },
    { text: 'اختر "تثبيت التطبيق" أو "إضافة إلى الشاشة الرئيسية"', icon: '📲' },
    { text: 'اضغط تثبيت وستظهر الأيقونة', icon: '✅' },
  ]
})

// ─── Check Install Status ─────────────────────
const checkInstallStatus = () => {
  // Check if already installed as PWA
  isInstalled.value = window.matchMedia('(display-mode: standalone)').matches || 
                      window.navigator.standalone === true
}

// ─── Show Logic ───────────────────────────────
const shouldShow = () => {
  if (isInstalled.value) return false
  // Don't show if dismissed recently (within 24h)
  const dismissed = localStorage.getItem('pwa_banner_dismissed')
  if (dismissed) {
    const diff = Date.now() - parseInt(dismissed)
    if (diff < 24 * 60 * 60 * 1000) return false // 24 hours
  }
  return true
}

// ─── Actions ─────────────────────────────────
const openInstallModal = () => { showModal.value = true }
const closeModal = () => { showModal.value = false }
const dismissBar = () => {
  showNotificationBar.value = false
  localStorage.setItem('pwa_banner_dismissed', String(Date.now()))
}

const installPWA = async () => {
  if (!deferredPrompt.value) return
  deferredPrompt.value.prompt()
  const { outcome } = await deferredPrompt.value.userChoice
  if (outcome === 'accepted') {
    isInstalled.value = true
    showModal.value = false
    showNotificationBar.value = false
    installSuccess.value = true
    // Auto-copy coupon to localStorage for easy use
    localStorage.setItem('pwa_install_coupon', couponDetails.value.code)
    setTimeout(() => { installSuccess.value = false }, 5000)
  }
  deferredPrompt.value = null
}

const copyCoupon = async () => {
  try {
    await navigator.clipboard.writeText(couponDetails.value.code)
    copied.value = true
    localStorage.setItem('pwa_install_coupon', couponDetails.value.code)
    setTimeout(() => { copied.value = false }, 2000)
  } catch {
    // fallback
    copied.value = true
    setTimeout(() => { copied.value = false }, 2000)
  }
}

// ─── Event Handlers ───────────────────────────
const handleBeforeInstallPrompt = (e) => {
  e.preventDefault()
  deferredPrompt.value = e
}

const handleAppInstalled = () => {
  isInstalled.value = true
  showNotificationBar.value = false
  deferredPrompt.value = null
}

// ─── Lifecycle ───────────────────────────────
onMounted(() => {
  checkInstallStatus()

  window.addEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
  window.addEventListener('appinstalled', handleAppInstalled)

  // Show notification bar after 2 seconds if not installed
  setTimeout(() => {
    if (shouldShow()) {
      showNotificationBar.value = true
      // Auto-open modal after 5 more seconds on first visit
      const hasVisited = localStorage.getItem('pwa_visited')
      if (!hasVisited) {
        localStorage.setItem('pwa_visited', '1')
        setTimeout(() => {
          if (!isInstalled.value) showModal.value = true
        }, 5000)
      }
    }
  }, 2000)
})

onUnmounted(() => {
  window.removeEventListener('beforeinstallprompt', handleBeforeInstallPrompt)
  window.removeEventListener('appinstalled', handleAppInstalled)
})
</script>

<style scoped>
.slide-down-enter-active, .slide-down-leave-active { transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease; }
.slide-down-enter-from, .slide-down-leave-to { transform: translateY(-100%); opacity: 0; }

.fade-scale-enter-active, .fade-scale-leave-active { transition: opacity 0.3s ease; }
.fade-scale-enter-from, .fade-scale-leave-to { opacity: 0; }
.fade-scale-enter-active .bg-white, .fade-scale-leave-active .bg-white {
  transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.fade-scale-enter-from .bg-white, .fade-scale-leave-to .bg-white { transform: scale(0.85) translateY(30px); }

.slide-up-enter-active, .slide-up-leave-active { transition: transform 0.4s ease, opacity 0.3s ease; }
.slide-up-enter-from, .slide-up-leave-to { transform: translateY(20px); opacity: 0; }
</style>
