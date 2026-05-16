<template>
  <div class="min-h-screen bg-gray-50 pb-40">
    
    <div class="bg-white shadow-sm sticky top-0 z-50">
      <div class="h-safe-top"></div>
      <div class="flex items-center justify-between px-4 py-3">
        <button @click="$router.back()" class="flex items-center gap-2 text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          <span class="font-bold">رجوع</span>
        </button>
        <h1 class="text-lg font-bold text-gray-800">إتمام الطلب</h1>
        <div class="w-16"></div>
      </div>
    </div>

    <div class="px-4 py-6 space-y-6">
      
      <div v-if="cart.items.length > 0" class="bg-white rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            عناصر الطلب ({{ cart.items.length }})
          </h2>
          <button @click="$router.push('/')" class="text-xs text-green-600 font-bold hover:text-green-700 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            إضافة المزيد
          </button>
        </div>

        <div class="space-y-3">
          <div v-for="item in cart.items" :key="item.id" class="flex items-center gap-3 bg-gray-50 rounded-xl p-3 border border-gray-100">
            <div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center overflow-hidden border border-gray-100 flex-shrink-0">
              <img v-if="item.image" :src="item.image" class="w-full h-full object-cover">
              <span v-else class="text-2xl">🍔</span>
            </div>
            <div class="flex-1 min-w-0">
              <h4 class="font-bold text-sm text-gray-800 truncate">{{ item.name }}</h4>
              <p class="text-xs text-gray-500 mt-1">الكمية: {{ item.quantity }}</p>
              <p class="text-green-600 font-bold text-sm mt-1">{{ (item.price * item.quantity).toFixed(2) }} ر.س</p>
            </div>
            <button @click="removeItem(item.id)" class="w-8 h-8 bg-red-50 text-red-600 rounded-full flex items-center justify-center hover:bg-red-100 transition flex-shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
        </div>
      </div>

      <div v-else class="bg-white rounded-2xl p-8 shadow-sm text-center">
        <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <h3 class="text-lg font-bold text-gray-700 mb-2">السلة فارغة حالياً</h3>
        <p class="text-sm text-gray-500 mb-4">أضف بعض المنتجات اللذيذة من القائمة لمتابعة الطلب</p>
        <button @click="$router.push('/')" class="bg-green-600 text-white px-6 py-2 rounded-xl font-bold text-sm hover:bg-green-700 transition">
          تصفح القائمة
        </button>
      </div>

      <div class="bg-white rounded-2xl p-4 shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            <h2 class="font-bold text-gray-800">عنوان التوصيل</h2>
          </div>
          <button @click="getLocation" :disabled="loadingLocation"
                  class="text-xs bg-green-50 text-green-600 px-3 py-1.5 rounded-lg font-bold flex items-center gap-1 hover:bg-green-100 transition">
            <svg v-if="!loadingLocation" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            <svg v-else class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
            📍 موقعي
          </button>
        </div>

        <div id="map" class="w-full h-64 rounded-xl border-2 border-gray-200 mb-3 cursor-crosshair relative overflow-hidden">
          <div v-if="!mapLoaded" class="absolute inset-0 flex items-center justify-center bg-gray-100">
            <div class="text-center">
              <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.447-.894L15 7m0 13V7"/></svg>
              <p class="text-sm text-gray-500">جارٍ تحميل الخريطة...</p>
            </div>
          </div>
          <div v-if="userLocation" class="absolute top-2 right-2 bg-green-600 text-white text-xs px-3 py-1.5 rounded-lg font-bold shadow-lg z-10">
            📍 تم تحديد الموقع
          </div>
        </div>
        <p class="text-xs text-gray-500 mb-3 text-center">👆 اضغط على الخريطة لتحديد موقعك أو اسحب العلامة لضبط الموقع</p>

        <div class="mb-3">
          <select id="field-district" v-model="address.district" 
                  :class="errors.district ? 'border-red-400 focus:ring-red-500' : 'border-gray-200 focus:ring-green-500'"
                  class="w-full p-3 border rounded-xl focus:ring-2 transition">
            <option value="">اختر الحي *</option>
            <option value="olaya">العليا</option>
            <option value="malaz">الملز</option>
            <option value="batha">البطحة</option>
            <option value="naseem">النسيم</option>
            <option value="rawdah">الروضة</option>
            <option value="aziziyah">العزيزية</option>
            <option value="sharafiyah">الشرفية</option>
          </select>
          <p v-if="errors.district" class="text-red-500 text-xs mt-1 font-medium">⚠️ {{ errors.district }}</p>
        </div>

        <div class="mb-3">
          <input id="field-street" v-model="address.street" type="text" placeholder="اسم الشارع *" 
                 :class="errors.street ? 'border-red-400 focus:ring-red-500' : 'border-gray-200 focus:ring-green-500'"
                 class="w-full p-3 border rounded-xl focus:ring-2 transition">
          <p v-if="errors.street" class="text-red-500 text-xs mt-1 font-medium">⚠️ {{ errors.street }}</p>
        </div>

        <div class="grid grid-cols-2 gap-3 mb-3">
          <input v-model="address.building" type="text" placeholder="رقم العمارة" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500">
          <input v-model="address.apartment" type="text" placeholder="رقم الشقة" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500">
        </div>

        <textarea v-model="address.notes" rows="2" placeholder="ملاحظات إضافية (دور، لون الباب، إلخ)" 
                  class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 mb-3"></textarea>

        <div v-if="userLocation" class="bg-green-50 border border-green-200 rounded-xl p-3 flex items-start gap-2">
          <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
          <div class="flex-1 min-w-0">
            <p class="text-xs text-green-800 font-bold mb-1">📍 الموقع المحدد:</p>
            <p class="text-xs text-green-700 mb-2 break-words">{{ userLocation.address }}</p>
            <a :href="userLocation.mapLink" target="_blank" class="text-xs text-green-600 underline font-bold inline-block hover:text-green-700">
              🗺️ عرض على الخريطة
            </a>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-2xl p-4 shadow-sm">
        <h2 class="font-bold text-gray-800 mb-2">معلومات التواصل</h2>
        <div class="mb-3">
          <label class="block text-sm text-gray-600 mb-1">الاسم الكامل *</label>
          <input id="field-name" v-model="contact.name" type="text" placeholder="محمد أحمد" 
                 :class="errors.name ? 'border-red-400 focus:ring-red-500' : 'border-gray-200 focus:ring-green-500'"
                 class="w-full p-3 border rounded-xl focus:ring-2 transition">
          <p v-if="errors.name" class="text-red-500 text-xs mt-1 font-medium">⚠️ {{ errors.name }}</p>
        </div>
        <div class="mb-3">
          <label class="block text-sm text-gray-600 mb-1">رقم الجوال (اختياري)</label>
          <input id="field-phone" v-model="contact.phone" type="tel" placeholder="05xxxxxxxx" 
                 :class="errors.phone ? 'border-red-400 focus:ring-red-500' : 'border-gray-200 focus:ring-green-500'"
                 class="w-full p-3 border rounded-xl focus:ring-2 transition" dir="ltr">
        </div>
      </div>

      <!-- 💳 Payment Method Section -->
      <div class="bg-white rounded-2xl p-4 shadow-sm border-2 border-green-200">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
          <span class="text-xl">💳</span> طريقة الدفع
        </h2>
        <div class="space-y-3">
          <!-- Cash on Delivery - always visible -->
          <label :class="paymentMethod === 'cod' ? 'border-green-600 bg-green-50' : 'border-gray-200 bg-white'"
                 class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all">
            <div class="flex items-center gap-3">
              <input type="radio" value="cod" v-model="paymentMethod" class="w-5 h-5 text-green-600">
              <span class="text-2xl">💵</span>
              <div>
                <div class="font-bold text-sm">الدفع عند الاستلام</div>
                <div class="text-xs text-gray-500">نقداً أو بالشبكة عند الاستلام</div>
              </div>
            </div>
            <span v-if="paymentMethod === 'cod'" class="bg-green-600 text-white text-[10px] font-bold px-2 py-1 rounded-full">✓ مختار</span>
          </label>

          <!-- Online Payment - only if admin enabled -->
          <template v-if="settings?.enable_online_payment">
            <!-- Mada -->
            <label :class="paymentMethod === 'mada' ? 'border-blue-600 bg-blue-50' : 'border-gray-200 bg-white'"
                   class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all">
              <div class="flex items-center gap-3">
                <input type="radio" value="mada" v-model="paymentMethod" class="w-5 h-5 text-blue-600">
                <div class="w-10 h-10 bg-white rounded-lg border border-gray-200 flex items-center justify-center shadow-sm">
                  <span class="font-black text-blue-700 text-xs">mada</span>
                </div>
                <div>
                  <div class="font-bold text-sm">بطاقة مدى</div>
                  <div class="text-xs text-gray-500">بطاقات البنوك السعودية</div>
                </div>
              </div>
              <span v-if="paymentMethod === 'mada'" class="bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded-full">✓ مختار</span>
            </label>

            <!-- STC Pay -->
            <label :class="paymentMethod === 'stc_pay' ? 'border-purple-600 bg-purple-50' : 'border-gray-200 bg-white'"
                   class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all">
              <div class="flex items-center gap-3">
                <input type="radio" value="stc_pay" v-model="paymentMethod" class="w-5 h-5 text-purple-600">
                <div class="w-10 h-10 bg-purple-700 rounded-lg flex items-center justify-center shadow-sm">
                  <span class="font-black text-white text-[9px] leading-tight text-center">STC<br>Pay</span>
                </div>
                <div>
                  <div class="font-bold text-sm">STC Pay</div>
                  <div class="text-xs text-gray-500">الدفع عبر محفظة STC Pay</div>
                </div>
              </div>
              <span v-if="paymentMethod === 'stc_pay'" class="bg-purple-600 text-white text-[10px] font-bold px-2 py-1 rounded-full">✓ مختار</span>
            </label>

            <!-- Apple Pay -->
            <label :class="paymentMethod === 'apple_pay' ? 'border-gray-900 bg-gray-900' : 'border-gray-200 bg-white'"
                   class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all">
              <div class="flex items-center gap-3">
                <input type="radio" value="apple_pay" v-model="paymentMethod" class="w-5 h-5" :class="paymentMethod==='apple_pay'?'text-white':'text-gray-600'">
                <div class="w-10 h-10 rounded-lg border flex items-center justify-center shadow-sm"
                     :class="paymentMethod==='apple_pay'?'bg-white border-gray-700':'bg-black border-gray-300'">
                  <svg class="w-6 h-5" :class="paymentMethod==='apple_pay'?'text-black':'text-white'" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                </div>
                <div>
                  <div class="font-bold text-sm" :class="paymentMethod==='apple_pay'?'text-white':'text-gray-800'">Apple Pay</div>
                  <div class="text-xs" :class="paymentMethod==='apple_pay'?'text-gray-300':'text-gray-500'">الدفع السريع</div>
                </div>
              </div>
              <span v-if="paymentMethod === 'apple_pay'" class="bg-white text-gray-900 text-[10px] font-bold px-2 py-1 rounded-full">✓ مختار</span>
            </label>
          </template>
        </div>
      </div>

      <!-- 🛡️ Mock Saudi Payment Modal -->
      <Teleport to="body">
        <Transition name="modal">
          <div v-if="showPaymentModal" class="fixed inset-0 z-[999] flex items-end sm:items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click.self="showPaymentModal = false">
            <div class="bg-white rounded-3xl w-full max-w-sm shadow-2xl overflow-hidden" dir="rtl">
              <!-- Header -->
              <div class="p-5 border-b border-gray-100">
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-bold text-gray-900 text-lg">إتمام الدفع الآمن</h3>
                    <p class="text-xs text-gray-400 mt-0.5">🔒 مشفر بـ TLS 256-bit</p>
                  </div>
                  <div class="text-left">
                    <p class="text-xs text-gray-500">المبلغ الإجمالي</p>
                    <p class="text-xl font-black text-green-600">{{ finalTotal.toFixed(2) }} <span class="text-sm">ر.س</span></p>
                  </div>
                </div>
              </div>

              <div class="p-5 space-y-4">
                <!-- STC Pay flow -->
                <template v-if="paymentMethod === 'stc_pay'">
                  <div class="bg-purple-50 border border-purple-200 rounded-2xl p-4 text-center">
                    <div class="w-16 h-16 bg-purple-700 rounded-2xl flex items-center justify-center mx-auto mb-3">
                      <span class="font-black text-white text-sm">STC Pay</span>
                    </div>
                    <p class="text-sm font-bold text-gray-700 mb-3">أدخل رقم جوالك المرتبط بـ STC Pay</p>
                    <input v-model="card.stcPhone" type="tel" placeholder="05xxxxxxxx" maxlength="10"
                           class="w-full text-center text-xl font-mono tracking-widest border-2 border-purple-300 rounded-xl py-3 px-4 focus:border-purple-600 focus:ring-0 outline-none" dir="ltr">
                    <p class="text-xs text-gray-400 mt-2">سيتم إرسال رمز التحقق إلى هاتفك</p>
                  </div>
                </template>

                <!-- Apple Pay flow -->
                <template v-else-if="paymentMethod === 'apple_pay'">
                  <div class="bg-black rounded-2xl p-6 text-center">
                    <svg class="w-12 h-12 text-white mx-auto mb-3" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                    <p class="text-white font-bold mb-1">Apple Pay</p>
                    <p class="text-gray-400 text-xs">اضغط على زر الدفع واتبع التعليمات</p>
                  </div>
                </template>

                <!-- Mada / Card flow -->
                <template v-else>
                  <div>
                    <label class="text-xs font-bold text-gray-600 mb-1.5 block">رقم البطاقة</label>
                    <div class="relative">
                      <input v-model="card.number" type="text" placeholder="•••• •••• •••• ••••" maxlength="19"
                             @input="formatCardNumber"
                             class="w-full border-2 border-gray-200 rounded-xl py-3 px-4 font-mono text-lg tracking-widest focus:border-blue-500 outline-none" dir="ltr">
                      <div class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] font-black text-blue-700 bg-white border border-gray-200 rounded px-1">mada</div>
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <label class="text-xs font-bold text-gray-600 mb-1.5 block">تاريخ الانتهاء</label>
                      <input v-model="card.expiry" type="text" placeholder="MM/YY" maxlength="5" @input="formatExpiry"
                             class="w-full border-2 border-gray-200 rounded-xl py-3 px-4 font-mono text-center focus:border-blue-500 outline-none" dir="ltr">
                    </div>
                    <div>
                      <label class="text-xs font-bold text-gray-600 mb-1.5 block">CVV</label>
                      <input v-model="card.cvv" type="password" placeholder="•••" maxlength="4"
                             class="w-full border-2 border-gray-200 rounded-xl py-3 px-4 font-mono text-center focus:border-blue-500 outline-none" dir="ltr">
                    </div>
                  </div>
                  <div>
                    <label class="text-xs font-bold text-gray-600 mb-1.5 block">اسم حامل البطاقة</label>
                    <input v-model="card.name" type="text" placeholder="AHMED MOHAMMED" @input="card.name = card.name.toUpperCase()"
                           class="w-full border-2 border-gray-200 rounded-xl py-3 px-4 font-mono uppercase focus:border-blue-500 outline-none" dir="ltr">
                  </div>
                </template>

                <!-- Pay Button -->
                <button @click="processOnlinePayment" :disabled="paymentProcessing"
                        class="w-full py-4 rounded-2xl font-black text-base shadow-lg transition-all active:scale-[0.98] text-white"
                        :class="paymentMethod === 'apple_pay' ? 'bg-black' : paymentMethod === 'stc_pay' ? 'bg-purple-700' : 'bg-blue-700'">
                  <span v-if="paymentProcessing" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-5 h-5" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    جارٍ معالجة الدفع...
                  </span>
                  <span v-else>
                    {{ paymentMethod === 'apple_pay' ? '   الدفع بـ Apple Pay' : paymentMethod === 'stc_pay' ? 'دفع بـ STC Pay' : `دفع ${finalTotal.toFixed(2)} ر.س` }}
                  </span>
                </button>
                <p class="text-center text-xs text-gray-400">🔒 معاملاتك محمية ومشفرة بالكامل</p>
              </div>
            </div>
          </div>
        </Transition>
      </Teleport>

      <!-- 💎 Loyalty Points Section -->
      <div v-if="customerPoints > 0" class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-4 shadow-lg text-white">
        <div class="flex items-center justify-between mb-3">
          <div class="flex items-center gap-2">
            <span class="text-2xl">💎</span>
            <div>
              <h3 class="font-bold text-sm">نقاط الولاء</h3>
              <p class="text-[10px] opacity-80">لديك {{ customerPoints }} نقطة</p>
            </div>
          </div>
          <button @click="togglePointsRedemption" 
                  class="px-3 py-1.5 bg-white text-purple-600 rounded-lg text-xs font-bold shadow-sm active:scale-95 transition">
            {{ isRedeemingPoints ? 'إلغاء' : 'استبدال النقاط' }}
          </button>
        </div>
        <div v-if="isRedeemingPoints" class="bg-white/10 rounded-xl p-3 border border-white/20">
          <div class="flex justify-between items-center text-xs mb-2">
            <span>خصم النقاط:</span>
            <span class="font-bold">{{ pointsDiscountAmount.toFixed(2) }} ر.س</span>
          </div>
          <p class="text-[9px] opacity-70">* سيتم خصم {{ pointsToRedeem }} نقطة من رصيدك</p>
        </div>
      </div>

      <div v-if="cart.items.length > 0" class="bg-white rounded-2xl p-4 shadow-sm">
        <h2 class="font-bold text-gray-800 mb-4">ملخص الطلب</h2>
        
        <div class="mb-5">
          <CouponInput />
        </div>

        <div class="space-y-2 mb-4">
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">المجموع</span>
            <span class="font-medium">{{ cart.subtotal.toFixed(2) }} ر.س</span>
          </div>
          
          <div v-if="discountAmount > 0" class="flex justify-between text-sm font-bold text-green-600 bg-green-50 p-2 rounded-lg">
            <span>الخصم (كوبون)</span>
            <span>-{{ discountAmount.toFixed(2) }} ر.س</span>
          </div>

          <div class="flex justify-between text-sm">
            <span class="text-gray-600">ضريبة القيمة المضافة ({{ settings?.tax_percentage || '15' }}٪)</span>
            <span class="font-medium">{{ cart.vat.toFixed(2) }} ر.س</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">رسوم التوصيل</span>
            <span class="font-medium">{{ cart.deliveryFee === 0 ? 'مجاني' : cart.deliveryFee.toFixed(2) + ' ر.س' }}</span>
          </div>
          <div v-if="pointsDiscountAmount > 0" class="flex justify-between text-sm font-bold text-purple-600 bg-purple-50 p-2 rounded-lg border border-purple-100">
            <span>خصم النقاط 💎</span>
            <span>-{{ pointsDiscountAmount.toFixed(2) }} ر.س</span>
          </div>
        </div>
        <div class="border-t pt-4 flex justify-between items-center bg-green-50 rounded-xl p-3">
          <span class="font-bold text-lg">الإجمالي</span>
          <span class="font-bold text-2xl text-green-600">{{ finalTotal.toFixed(2) }} ر.س</span>
        </div>
      </div>

    </div>

    <div class="fixed bottom-20 left-0 right-0 z-40 bg-white border-t border-gray-200 p-4 shadow-2xl safe-pb">
      <!-- Online Payment Button -->
      <button v-if="paymentMethod !== 'cod'" @click="handleSendOrder"
              :disabled="!isFormValid || loading"
              :class="[
                !isFormValid || loading ? 'bg-gray-300 cursor-not-allowed' : '',
                paymentMethod === 'stc_pay' && isFormValid ? 'bg-gradient-to-r from-purple-700 to-purple-600 active:scale-[0.98]' : '',
                paymentMethod === 'apple_pay' && isFormValid ? 'bg-black active:scale-[0.98]' : '',
                paymentMethod === 'mada' && isFormValid ? 'bg-gradient-to-r from-blue-700 to-blue-600 active:scale-[0.98]' : '',
              ]"
              class="w-full text-white py-4 rounded-xl font-bold text-base shadow-lg transition-all flex items-center justify-center gap-3">
        <span class="text-xl">{{ paymentMethod === 'apple_pay' ? '🍎' : paymentMethod === 'stc_pay' ? '📱' : '💳' }}</span>
        {{ paymentMethod === 'apple_pay' ? 'الدفع بـ Apple Pay' : paymentMethod === 'stc_pay' ? 'الدفع بـ STC Pay' : `الدفع بـ مدى — ${finalTotal.toFixed(2)} ر.س` }}
      </button>

      <!-- WhatsApp COD Button -->
      <button v-else @click="handleSendOrder"
              :disabled="!isFormValid || loading"
              :class="isFormValid && !loading ? 'bg-gradient-to-r from-green-600 to-green-500 hover:shadow-xl active:scale-[0.98]' : 'bg-gray-300 cursor-not-allowed'"
              class="w-full text-white py-4 rounded-xl font-bold text-base shadow-lg transition-all flex items-center justify-center gap-3">
        <span v-if="loading" class="flex items-center gap-2">
          <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          جاري الإرسال...
        </span>
        <span v-else class="flex items-center gap-2">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
          إرسال الطلب عبر واتساب
        </span>
      </button>

      <p v-if="cart.items.length === 0" class="text-center text-xs text-red-500 mt-2 font-bold">⚠️ السلة فارغة، أضف منتجات أولاً</p>
      <p v-else-if="!isFormValid" class="text-center text-xs text-orange-500 mt-2 font-bold">⚠️ يرجى إكمال الحقول المطلوبة (الحي، الشارع، الاسم)</p>
      <p v-else-if="paymentMethod === 'cod'" class="text-center text-xs text-gray-500 mt-2">سيتم تحويلك إلى واتساب مع تفاصيل الطلب</p>
      <p v-else class="text-center text-xs text-gray-500 mt-2">🔒 دفع إلكتروني آمن ومشفر</p>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

// ✅ Imports for Coupon
import CouponInput from '@/components/CouponInput.vue'
import { useCoupon } from '@/composables/useCoupon'
import { useAppData } from '@/composables/useAppData'

const router = useRouter()
const cart = useCartStore()
const { settings, addOrder } = useAppData()

// ✅ Use Coupon Composable
const { appliedCoupon, calculateDiscount } = useCoupon()

// 💎 Loyalty Points State
const customerPoints = ref(0)
const isRedeemingPoints = ref(false)
const pointsToRedeem = computed(() => customerPoints.value)
const pointsDiscountAmount = computed(() => {
  if (!isRedeemingPoints.value) return 0
  const pointValue = settings.value?.loyalty_point_value || 0.1
  return pointsToRedeem.value * pointValue
})

// Calculate dynamic discount and final total
const discountAmount = computed(() => calculateDiscount(cart.subtotal))
const finalTotal = computed(() => cart.subtotal - discountAmount.value - pointsDiscountAmount.value + cart.vat + cart.deliveryFee)

const togglePointsRedemption = () => {
  isRedeemingPoints.value = !isRedeemingPoints.value
}

const address = ref({ district: '', street: '', building: '', apartment: '', notes: '' })
const contact = ref({ name: '', phone: '' })
const paymentMethod = ref('cod')
const loading = ref(false)
const loadingLocation = ref(false)
const userLocation = ref(null)
const errors = ref({ district: '', street: '', name: '', phone: '' })
const mapLoaded = ref(false)
let map = null
let marker = null

// 💳 Saudi Online Payment State
const showPaymentModal = ref(false)
const paymentProcessing = ref(false)
const card = ref({ number: '', expiry: '', cvv: '', name: '', stcPhone: '' })

const formatCardNumber = () => {
  card.value.number = card.value.number.replace(/\D/g, '').replace(/(\d{4})/g, '$1 ').trim().slice(0, 19)
}
const formatExpiry = () => {
  card.value.expiry = card.value.expiry.replace(/\D/g, '').replace(/(\d{2})(\d)/, '$1/$2').slice(0, 5)
}

// Default location (Riyadh center)
const defaultLat = 24.7136
const defaultLng = 46.6753

// ✅ Real-time validation state
const isFormValid = computed(() => {
  return cart.items.length > 0 &&
         address.value.district &&
         address.value.street.trim().length > 0 &&
         contact.value.name.trim().length > 0
})

const removeItem = (id) => { cart.removeItem(id) }

// ✅ Initialize Map
onMounted(async () => {
  await nextTick()
  try {
    // Fix Leaflet icon issue
    delete L.Icon.Default.prototype._getIconUrl
    L.Icon.Default.mergeOptions({
      iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
      iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
      shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
    })

    // Initialize map
    map = L.map('map', {
      center: [defaultLat, defaultLng],
      zoom: 13,
      zoomControl: false
    })

    // Add tile layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap',
      maxZoom: 19
    }).addTo(map)

    // Add zoom control to top-right
    L.control.zoom({ position: 'topright' }).addTo(map)

    // Add click event to map
    map.on('click', async function(e) {
      const { lat, lng } = e.latlng
      await updateLocationFromCoords(lat, lng)
    })

    mapLoaded.value = true
    
    // Try to get user location on load
    getLocation()
  } catch (error) {
    console.error('Map initialization error:', error)
    mapLoaded.value = true
  }
})

// ✅ Update location from coordinates
const updateLocationFromCoords = async (lat, lng) => {
  try {
    // Update marker
    if (marker) {
      marker.setLatLng([lat, lng])
    } else {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map)
      
      // Handle marker drag
      marker.on('dragend', async function(e) {
        const position = e.target.getLatLng()
        await updateLocationFromCoords(position.lat, position.lng)
      })
    }
    
    map.setView([lat, lng], 16)
    
    // Fetch address
    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=ar&addressdetails=1`)
    const data = await response.json()
    
    if (data.address) {
      const addr = data.address
      address.value.district = addr.suburb || addr.neighbourhood || addr.city_district || addr.town || ''
      address.value.street = addr.road || addr.street || addr.hamlet || ''
      if (addr.house_number) address.value.building = addr.house_number
    }
    
    if ((!address.value.district || !address.value.street) && data.display_name) {
      const parts = data.display_name.split(',').map(s => s.trim())
      if (parts.length >= 2) {
        if (!address.value.street) address.value.street = parts[0]
        if (!address.value.district) address.value.district = parts[1]
      }
    }
    
    userLocation.value = {
      lat, 
      lng,
      address: data.display_name || 'تم تحديد الموقع',
      mapLink: `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=16/${lat}/${lng}`
    }
    
  } catch (error) {
    console.error('Location update error:', error)
  }
}

// ✅ Get Current Location
const getLocation = () => {
  if (!navigator.geolocation) { 
    alert('المتصفح لا يدعم تحديد الموقع')
    return 
  }
  
  loadingLocation.value = true

  navigator.geolocation.getCurrentPosition(
    async (position) => {
      const lat = position.coords.latitude
      const lng = position.coords.longitude
      await updateLocationFromCoords(lat, lng)
      loadingLocation.value = false
      alert('تم تحديد موقعك بنجاح! اسحب العلامة لضبط الموقع بدقة')
    },
    (error) => {
      loadingLocation.value = false
      alert('تعذر تحديد الموقع. اضغط على الخريطة لتحديد موقعك يدوياً')
    },
    { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
  )
}

// ✅ Validation function
const validateForm = () => {
  errors.value = { district: '', street: '', name: '', phone: '' }
  let isValid = true

  if (!address.value.district) {
    errors.value.district = 'يرجى اختيار الحي'
    isValid = false
  }
  if (!address.value.street.trim()) {
    errors.value.street = 'يرجى إدخال اسم الشارع'
    isValid = false
  }
  if (!contact.value.name.trim()) {
    errors.value.name = 'يرجى إدخال الاسم الكامل'
    isValid = false
  }
  return isValid
}

// ✅ Smooth scroll to first error field
const scrollToFirstError = () => {
  const fieldOrder = ['field-district', 'field-street', 'field-name', 'field-phone']
  for (const id of fieldOrder) {
    if (errors.value[id.replace('field-', '')]) {
      const el = document.getElementById(id)
      if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' })
        el.focus()
      }
      break
    }
  }
}

// ✅ Main button handler
const handleSendOrder = () => {
  if (settings.value?.store_status === 'closed') {
    alert(currentLang.value === 'ar' ? 'المطعم مغلق حالياً، لا يمكن استقبال طلبات جديدة' : 'Store is currently closed, cannot accept new orders')
    return
  }
  if (!validateForm()) {
    scrollToFirstError()
    return
  }
  // If online payment selected, open payment modal
  if (paymentMethod.value !== 'cod') {
    showPaymentModal.value = true
    return
  }
  sendOrderToWhatsApp()
}

// ✅ Process Mock Saudi Online Payment
const processOnlinePayment = async () => {
  // Basic validation for Saudi Cards (Mada)
  if (paymentMethod.value === 'mada') {
    const digits = card.value.number.replace(/\s/g, '')
    if (digits.length < 16) {
      alert('رقم البطاقة غير صحيح (يجب أن يكون 16 رقماً)')
      return
    }
    if (!card.value.expiry || !card.value.cvv || card.value.cvv.length < 3) {
      alert('يرجى التحقق من تاريخ الانتهاء ورمز CVV')
      return
    }
  } else if (paymentMethod.value === 'stc_pay') {
    if (!card.value.stcPhone || !card.value.stcPhone.startsWith('05') || card.value.stcPhone.length !== 10) {
      alert('يرجى إدخال رقم جوال STC Pay صحيح (مثال: 05xxxxxxxx)')
      return
    }
  }

  paymentProcessing.value = true
  await new Promise(r => setTimeout(r, 2200)) // Simulated gateway delay

  try {
    const newOrder = {
      customer_name: contact.value.name,
      customer_phone: contact.value.phone,
      delivery_address: userLocation.value ? userLocation.value.address : `${address.value.district} - ${address.value.street}`,
      total_amount: finalTotal.value,
      subtotal: cart.subtotal,
      vat_amount: cart.vat,
      delivery_fee: cart.deliveryFee,
      discount_amount: discountAmount.value,
      status: 'confirmed',
      payment_method: paymentMethod.value,
      payment_status: 'paid',
      // ✅ BUG-01 FIX: Include type (product/combo) and subtotal — backend requires these to save order items correctly
      items: cart.items.map(item => ({
        product_id: item.type === 'combo' ? null : (item.productId || item.id),
        combo_id: item.type === 'combo' ? (item.productId || item.id) : null,
        type: item.type || 'product',
        name: item.name,
        quantity: item.quantity,
        price: item.price,
        subtotal: parseFloat((item.price * item.quantity).toFixed(2))
      })),
      map_link: userLocation.value?.mapLink || '',
      points_redeemed: isRedeemingPoints.value ? pointsToRedeem.value : 0,
      notes: address.value.notes || ''
    }

    const result = await addOrder(newOrder)

    // Save locally for User Dashboard and persistent session
    if (contact.value.phone) localStorage.setItem('customer_phone', contact.value.phone)
    localStorage.setItem('customer_name', contact.value.name)

    const savedOrders = JSON.parse(localStorage.getItem('my_orders') || '[]')
    savedOrders.unshift(result?.order || { ...newOrder, id: Date.now(), created_at: new Date().toISOString() })
    localStorage.setItem('my_orders', JSON.stringify(savedOrders.slice(0, 20)))

    cart.clearCart()
    showPaymentModal.value = false

    setTimeout(() => { router.push('/order-success') }, 500)
  } catch (e) {
    console.error('Online payment order failed:', e)
    const errorMsg = e.response?.data?.message || 'تعذر إكمال العملية، يرجى المحاولة مرة أخرى أو اختيار الدفع عند الاستلام'
    alert(`❌ خطأ: ${errorMsg}`)
  } finally {
    paymentProcessing.value = false
  }
}

// ✅ WhatsApp sender with map link & coupon logic
const sendOrderToWhatsApp = async () => {
  loading.value = true
  
  let message = `*🍔 طلب جديد من التطبيق*\n\n*👤 الاسم:* ${contact.value.name}\n*📱 الجوال:* ${contact.value.phone}\n`
  
  if (userLocation.value) {
    message += `*📍 الموقع:* ${userLocation.value.address}\n`
    message += `*🗺️ رابط الخريطة (Live Location):* ${userLocation.value.mapLink}\n`
    message += `*📌 إحداثيات GPS:* ${userLocation.value.lat.toFixed(6)}, ${userLocation.value.lng.toFixed(6)}\n`
  } else {
    message += `*🏠 العنوان:* ${address.value.district} - ${address.value.street}\n`
    message += `*🏢 التفاصيل:* عمارة ${address.value.building} شقة ${address.value.apartment}\n`
  }
  
  if (address.value.notes) message += `*📝 ملاحظات:* ${address.value.notes}\n`
  
  message += `\n*🛒 تفاصيل الطلب:*\n━━━━━━━━━━━━━━━━\n`
  cart.items.forEach(item => {
    const itemPrice = Number(item.price) || 0
    message += `• ${item.name}\n  الكمية: ${item.quantity} × ${itemPrice.toFixed(2)} ر.س\n  *المجموع: ${(itemPrice * item.quantity).toFixed(2)} ر.س*\n\n`
  })
  
  message += `━━━━━━━━━━━━━━━━\n*💰 الملخص:*\nالمجموع: ${cart.subtotal.toFixed(2)} ر.س\n`
  
  if (discountAmount.value > 0) {
    message += `الخصم: -${discountAmount.value.toFixed(2)} ر.س\n`
  }
  
  message += `الضريبة (${settings.value?.tax_percentage || 15}٪): ${cart.vat.toFixed(2)} ر.س\nالتوصيل: ${cart.deliveryFee === 0 ? 'مجاني' : cart.deliveryFee.toFixed(2) + ' ر.س'}\n*🎯 الإجمالي: ${finalTotal.value.toFixed(2)} ر.س*\n\n*💵 الدفع:* الدفع عند الاستلام`

  // ✅ BUG-01 FIX: Build correct item structure with type and all required fields
  const buildOrderItems = () => cart.items.map(item => ({
    product_id: item.type === 'combo' ? null : (item.productId || item.id),
    combo_id: item.type === 'combo' ? (item.productId || item.id) : null,
    type: item.type || 'product',
    name: item.name,
    quantity: item.quantity,
    price: item.price,
    subtotal: parseFloat((item.price * item.quantity).toFixed(2))
  }))

  const newOrder = {
    customer_name: contact.value.name,
    customer_phone: contact.value.phone || null,
    delivery_address: userLocation.value ? userLocation.value.address : `${address.value.district} - ${address.value.street}`,
    delivery_lat: userLocation.value?.lat || null,
    delivery_lng: userLocation.value?.lng || null,
    map_link: userLocation.value?.mapLink || '',
    total_amount: finalTotal.value,
    subtotal: cart.subtotal,
    vat_amount: cart.vat,
    delivery_fee: cart.deliveryFee,
    discount_amount: discountAmount.value,
    coupon_code: appliedCoupon.value?.code || null,
    status: 'pending',
    payment_method: 'cod',
    payment_status: 'pending',
    special_notes: address.value.notes || '',
    items: buildOrderItems(),
    points_redeemed: isRedeemingPoints.value ? pointsToRedeem.value : 0,
  }

  // ✅ Always open WhatsApp first, THEN try to save to DB
  const phoneNumber = settings.value?.whatsapp_number || '966575628565'
  window.open(`https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`, '_blank')

  // Save to DB (non-blocking — user already has WhatsApp open)
  try {
    const result = await addOrder(newOrder)

    if (contact.value.phone) localStorage.setItem('customer_phone', contact.value.phone)
    localStorage.setItem('customer_name', contact.value.name)

    const savedOrders = JSON.parse(localStorage.getItem('my_orders') || '[]')
    const finalOrderObj = result?.order || { ...newOrder, id: Date.now(), order_number: 'LOCAL-' + Date.now(), created_at: new Date().toISOString() }
    savedOrders.unshift(finalOrderObj)
    localStorage.setItem('my_orders', JSON.stringify(savedOrders.slice(0, 20)))

    cart.clearCart()
    loading.value = false
    setTimeout(() => router.push('/order-success'), 1000)
  } catch (e) {
    console.error('DB save failed (WhatsApp already sent):', e)
    loading.value = false
    // Save locally as fallback so user can see their order
    if (contact.value.phone) localStorage.setItem('customer_phone', contact.value.phone)
    localStorage.setItem('customer_name', contact.value.name)
    const savedOrders = JSON.parse(localStorage.getItem('my_orders') || '[]')
    savedOrders.unshift({ ...newOrder, id: Date.now(), order_number: 'LOCAL-' + Date.now(), created_at: new Date().toISOString() })
    localStorage.setItem('my_orders', JSON.stringify(savedOrders.slice(0, 20)))
    cart.clearCart()
    setTimeout(() => router.push('/order-success'), 1000)
  }
}
</script>

<style scoped>
.h-safe-top { height: env(safe-area-inset-top, 0); }
.safe-pb { padding-bottom: env(safe-area-inset-bottom, 20px); }

/* Leaflet map styling */
:deep(.leaflet-container) {
  border-radius: 0.75rem;
  z-index: 1;
}
:deep(.leaflet-control-zoom) {
  border: none !important;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
}
:deep(.leaflet-control-zoom a) {
  background-color: white !important;
  color: #16a34a !important;
  width: 32px !important;
  height: 32px !important;
  line-height: 32px !important;
  font-size: 18px !important;
}
</style>