<template>
  <div class="min-h-screen bg-gray-50 pb-24 pt-16" dir="rtl">
    
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 px-4 py-3 flex items-center justify-between bg-white shadow-sm">
      <button @click="$router.back()" class="flex items-center gap-2 text-gray-600 hover:text-green-600 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        <span class="font-bold">رجوع</span>
      </button>
      <h1 class="text-lg font-bold text-gray-800">حسابي</h1>
      <div class="w-16"></div>
    </header>

    <!-- ١. User Profile Card -->
    <section class="bg-white mx-4 mt-4 rounded-2xl p-6 shadow-sm flex items-center gap-4">
      <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full flex items-center justify-center text-3xl text-white font-bold shadow-lg">
        {{ userProfile.name ? userProfile.name.charAt(0) : 'م' }}
      </div>
      <div class="flex-1">
        <h2 class="text-xl font-bold text-gray-800">{{ userProfile.name }}</h2>
        <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          {{ userProfile.phone }}
        </p>
      </div>
      <!-- ✅ FIXED: Call openEditModal function -->
      <button @click="openEditModal" class="text-green-600 hover:text-green-700 p-2 rounded-full hover:bg-green-50 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
      </button>
    </section>

    <!-- ٢. Menu Options -->
    <div class="px-4 py-6 space-y-6">
      
      <!-- Group: Orders & Addresses -->
      <div class="space-y-3">
        <h3 class="text-sm font-bold text-gray-400 mr-2">الطلبات والعناوين</h3>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
          <!-- My Orders -->
          <button @click="showOrdersModal = true" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
              </div>
              <span class="font-bold text-gray-700">طلباتي</span>
            </div>
            <div class="flex items-center gap-2">
              <span v-if="orders.length > 0" class="bg-blue-600 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">{{ orders.length }}</span>
              <svg class="w-5 h-5 text-gray-400 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
          </button>

          <!-- My Addresses -->
          <button @click="showAddressesModal = true" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              </div>
              <span class="font-bold text-gray-700">عناويني</span>
            </div>
            <div class="flex items-center gap-2">
              <span v-if="addresses.length > 0" class="bg-green-600 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">{{ addresses.length }}</span>
              <svg class="w-5 h-5 text-gray-400 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
          </button>

          <!-- Payment Methods -->
          <button class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-purple-50 rounded-full flex items-center justify-center text-purple-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
              </div>
              <span class="font-bold text-gray-700">طرق الدفع</span>
            </div>
            <svg class="w-5 h-5 text-gray-400 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>

      <!-- Group: Settings -->
      <div class="space-y-3">
        <h3 class="text-sm font-bold text-gray-400 mr-2">الإعدادات</h3>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
          <!-- Language -->
          <div class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-orange-50 rounded-full flex items-center justify-center text-orange-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
              </div>
              <span class="font-bold text-gray-700">اللغة</span>
            </div>
            <select v-model="settings.language" class="text-xs font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded-lg border-none focus:ring-2 focus:ring-green-500">
              <option value="ar">العربية</option>
              <option value="en">English</option>
            </select>
          </div>

          <!-- Notifications -->
          <div class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition border-t border-gray-50">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-red-50 rounded-full flex items-center justify-center text-red-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
              </div>
              <span class="font-bold text-gray-700">الإشعارات</span>
            </div>
            <button @click="settings.notifications = !settings.notifications" 
                    :class="settings.notifications ? 'bg-green-600' : 'bg-gray-300'"
                    class="w-12 h-6 rounded-full relative cursor-pointer transition-colors duration-300">
              <div :class="settings.notifications ? 'right-0' : 'right-auto left-0'" class="w-4 h-4 bg-white rounded-full absolute top-1 shadow-sm transition-all duration-300"></div>
            </button>
          </div>
        </div>
      </div>

      <!-- Group: Support -->
      <div class="space-y-3">
        <h3 class="text-sm font-bold text-gray-400 mr-2">الدعم</h3>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
          <button @click="showFAQ = true" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </div>
              <span class="font-bold text-gray-700">الأسئلة الشائعة</span>
            </div>
            <svg class="w-5 h-5 text-gray-400 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </button>
          <button @click="showContact = true" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition border-t border-gray-50">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-teal-50 rounded-full flex items-center justify-center text-teal-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              </div>
              <span class="font-bold text-gray-700">تواصل معنا</span>
            </div>
            <svg class="w-5 h-5 text-gray-400 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>

      <!-- Logout Button -->
      <button @click="handleLogout" class="w-full bg-red-50 text-red-600 font-bold py-4 rounded-xl hover:bg-red-100 transition flex items-center justify-center gap-2 border border-red-100">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        تسجيل الخروج
      </button>

    </div>

    <!-- ==================== MODALS ==================== -->

    <!-- Edit Profile Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">تعديل الملف الشخصي</h2>
          <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
            <input v-model="editForm.name" type="text" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="محمد أحمد">
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">رقم الجوال</label>
            <input v-model="editForm.phone" type="tel" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="05xxxxxxxx" dir="ltr">
          </div>
          <button @click="saveProfile" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold hover:bg-green-700 transition mt-4">
            حفظ التغييرات
          </button>
        </div>
      </div>
    </div>

    <!-- Orders Modal -->
    <div v-if="showOrdersModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 max-h-[80vh] overflow-y-auto animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">طلباتي</h2>
          <button @click="showOrdersModal = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div v-if="orders.length === 0" class="text-center py-8">
          <div class="text-6xl mb-3">📦</div>
          <p class="text-gray-500">لا توجد طلبات حتى الآن</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="order in orders" :key="order.id" class="bg-gray-50 rounded-xl p-4 border border-gray-100">
            <div class="flex justify-between items-start mb-2">
              <span class="font-bold text-gray-800">طلب #{{ order.id }}</span>
              <span :class="getStatusColor(order.status)" class="text-xs font-bold px-2 py-1 rounded-full">{{ order.statusText }}</span>
            </div>
            <p class="text-sm text-gray-600 mb-2">{{ order.date }}</p>
            <p class="text-green-600 font-bold">{{ order.total_amount }} ر.س</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Addresses Modal -->
    <div v-if="showAddressesModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 max-h-[80vh] overflow-y-auto animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">عناويني</h2>
          <button @click="showAddressesModal = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <button @click="addNewAddress" class="w-full bg-green-50 border-2 border-dashed border-green-300 text-green-600 py-3 rounded-xl font-bold hover:bg-green-100 transition mb-4 flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          إضافة عنوان جديد
        </button>
        <div v-if="addresses.length === 0" class="text-center py-8">
          <div class="text-6xl mb-3">📍</div>
          <p class="text-gray-500">لا توجد عناوين محفوظة</p>
        </div>
        <div v-else class="space-y-3">
          <div v-for="addr in addresses" :key="addr.id" class="bg-gray-50 rounded-xl p-4 border border-gray-100 relative">
            <button @click="deleteAddress(addr.id)" class="absolute top-2 left-2 text-red-500 hover:text-red-700">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
            <p class="font-bold text-gray-800 mb-1 pl-6">{{ addr.title }}</p>
            <p class="text-sm text-gray-600">{{ addr.details }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Address Modal -->
    <div v-if="showAddressForm" class="fixed inset-0 z-[101] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">{{ editingAddress ? 'تعديل العنوان' : 'إضافة عنوان جديد' }}</h2>
          <button @click="showAddressForm = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">عنوان العنوان (منزل، عمل...)</label>
            <input v-model="addressForm.title" type="text" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500" placeholder="منزل">
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">التفاصيل الكاملة</label>
            <textarea v-model="addressForm.details" rows="3" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500" placeholder="الحي، الشارع، رقم العمارة..."></textarea>
          </div>
          <button @click="saveAddress" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold hover:bg-green-700 transition mt-4">
            حفظ العنوان
          </button>
        </div>
      </div>
    </div>

    <!-- FAQ Modal -->
    <div v-if="showFAQ" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 max-h-[80vh] overflow-y-auto animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">الأسئلة الشائعة</h2>
          <button @click="showFAQ = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="space-y-4">
          <div class="bg-gray-50 rounded-xl p-4">
            <h3 class="font-bold text-gray-800 mb-2">كم يستغرق وقت التوصيل؟</h3>
            <p class="text-sm text-gray-600">عادةً من 20-40 دقيقة حسب موقعك والازدحام.</p>
          </div>
          <div class="bg-gray-50 rounded-xl p-4">
            <h3 class="font-bold text-gray-800 mb-2">هل يمكنني الدفع عند الاستلام؟</h3>
            <p class="text-sm text-gray-600">نعم، نقبل الدفع نقداً أو بالبطاقة عند الاستلام.</p>
          </div>
          <div class="bg-gray-50 rounded-xl p-4">
            <h3 class="font-bold text-gray-800 mb-2">كيف يمكنني تتبع طلبي؟</h3>
            <p class="text-sm text-gray-600">يمكنك متابعة حالة الطلب من قسم "طلباتي" في حسابك.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Modal -->
    <div v-if="showContact" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4">
      <div class="bg-white rounded-3xl w-full max-w-md p-6 animate-slide-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-bold text-gray-800">تواصل معنا</h2>
          <button @click="showContact = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="space-y-4">
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
              </div>
              <div>
                <p class="text-sm text-gray-500">الهاتف</p>
                <p class="font-bold text-gray-800" dir="ltr">+{{ appSettings?.whatsapp_number || '966575628565' }}</p>
              </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              </div>
              <div>
                <p class="text-sm text-gray-500">البريد الإلكتروني</p>
                <p class="font-bold text-gray-800">{{ appSettings?.email || 'support@restaurant.com' }}</p>
              </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
              </div>
              <div>
                <p class="text-sm text-gray-500">واتساب</p>
                <p class="font-bold text-gray-800" dir="ltr">+{{ appSettings?.whatsapp_number || '966575628565' }}</p>
              </div>
            </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useAppData } from '@/composables/useAppData'

const router = useRouter()
const cart = useCartStore()
const { settings: appSettings, orders: globalOrders } = useAppData()

// User Profile (Initialized with your number)
const userProfile = ref({
  name: 'محمد أحمد',
  phone: '0575628565' // ✅ Updated Number
})

// Edit Form State
const showEditModal = ref(false)
const editForm = reactive({
  name: '',
  phone: ''
})

// ✅ FIXED: Function to open modal and populate form
const openEditModal = () => {
  editForm.name = userProfile.value.name
  editForm.phone = userProfile.value.phone
  showEditModal.value = true
}

// ✅ FIXED: Function to save profile changes
const saveProfile = () => {
  if (editForm.name && editForm.phone) {
    userProfile.value.name = editForm.name
    userProfile.value.phone = editForm.phone
    
    // Save to LocalStorage
    localStorage.setItem('userProfile', JSON.stringify(userProfile.value))
    
    showEditModal.value = false
    alert('تم حفظ التغييرات بنجاح! ✅')
  } else {
    alert('الرجاء ملء جميع الحقول ⚠️')
  }
}

// Orders State
const showOrdersModal = ref(false)

// Fetch orders matching the user's phone
const orders = computed(() => {
  return globalOrders.value.filter(o => 
    o.customer_phone === userProfile.value.phone
  ).map(o => {
    // Map status texts
    const statusLower = (o.status || '').toLowerCase()
    let statusText = o.status
    let statusKey = 'preparing'
    
    if (statusLower.includes('deliver') || statusLower.includes('complet')) {
       statusText = 'مكتمل'
       statusKey = 'completed'
    } else if (statusLower.includes('cancel')) {
       statusText = 'ملغى'
       statusKey = 'cancelled'
    } else if (statusLower.includes('out') || statusLower.includes('way')) {
       statusText = 'في الطريق'
       statusKey = 'preparing'
    } else {
       statusText = 'قيد التحضير'
       statusKey = 'preparing'
    }
    
    return {
       id: o.order_number || o.id.toString(),
       date: new Date(o.created_at || o.date).toLocaleDateString('ar-EG'),
       total_amount: parseFloat(o.total_amount || o.total || 0).toFixed(2),
       status: statusKey,
       statusText: statusText
    }
  })
})

// Addresses State
const showAddressesModal = ref(false)
const showAddressForm = ref(false)
const editingAddress = ref(null)
const addresses = ref([
  { id: 1, title: 'منزل', details: 'حي العليا، شارع الملك فهد، عمارة 123، شقة 45' },
  { id: 2, title: 'عمل', details: 'حي الملز، شارع العليا، برج المملكة، دور 15' }
])
const addressForm = reactive({
  title: '',
  details: ''
})

// Settings State
const settings = reactive({
  language: 'ar',
  notifications: true
})

// Support Modals
const showFAQ = ref(false)
const showContact = ref(false)

// Helper: Get status color
const getStatusColor = (status) => {
  const colors = {
    completed: 'bg-green-100 text-green-700',
    preparing: 'bg-blue-100 text-blue-700',
    delivered: 'bg-purple-100 text-purple-700',
    cancelled: 'bg-red-100 text-red-700'
  }
  return colors[status] || 'bg-gray-100 text-gray-700'
}

// Helper: Add New Address
const addNewAddress = () => {
  editingAddress.value = null
  addressForm.title = ''
  addressForm.details = ''
  showAddressForm.value = true
}

// Helper: Save Address
const saveAddress = () => {
  if (addressForm.title && addressForm.details) {
    if (editingAddress.value) {
      const index = addresses.value.findIndex(a => a.id === editingAddress.value)
      if (index !== -1) {
        addresses.value[index] = {
          ...addresses.value[index],
          title: addressForm.title,
          details: addressForm.details
        }
      }
    } else {
      addresses.value.push({
        id: Date.now(),
        title: addressForm.title,
        details: addressForm.details
      })
    }
    showAddressForm.value = false
    alert('تم حفظ العنوان بنجاح! ✅')
  } else {
    alert('الرجاء ملء جميع الحقول ⚠️')
  }
}

// Helper: Delete Address
const deleteAddress = (id) => {
  if (confirm('هل أنت متأكد من حذف هذا العنوان؟')) {
    addresses.value = addresses.value.filter(a => a.id !== id)
    alert('تم حذف العنوان')
  }
}

// Helper: Logout
const handleLogout = () => {
  if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
    cart.clearCart()
    router.push('/')
  }
}

// Lifecycle: Load Data on Mount
onMounted(() => {
  // Load Profile
  const savedProfile = localStorage.getItem('userProfile')
  if (savedProfile) {
    try {
      const parsed = JSON.parse(savedProfile)
      userProfile.value.name = parsed.name || 'محمد أحمد'
      userProfile.value.phone = parsed.phone || '0575628565'
    } catch (e) {
      console.error('Error parsing profile', e)
    }
  }
  
  // Load Addresses
  const savedAddresses = localStorage.getItem('addresses')
  if (savedAddresses) {
    try {
      addresses.value = JSON.parse(savedAddresses)
    } catch (e) {
      console.error('Error parsing addresses', e)
    }
  }
})

// Watchers: Auto-save to LocalStorage on change
watch(userProfile, (newVal) => {
  localStorage.setItem('userProfile', JSON.stringify(newVal))
}, { deep: true })

watch(addresses, (newVal) => {
  localStorage.setItem('addresses', JSON.stringify(newVal))
}, { deep: true })
</script>

<style scoped>
@keyframes slide-up {
  from { transform: translateY(100%); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
.animate-slide-up {
  animation: slide-up 0.3s ease-out;
}
</style>