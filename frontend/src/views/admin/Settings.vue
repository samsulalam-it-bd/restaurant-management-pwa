<template>
  <div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">Site Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your restaurant identity & configuration</p>
      </div>
      <button @click="saveSettings"
              class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 active:scale-95 transition flex items-center gap-2 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Save Settings
      </button>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 border-b border-gray-200 overflow-x-auto pb-0">
      <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
              :class="activeTab === tab.id ? 'border-b-2 border-green-600 text-green-600 font-semibold' : 'text-gray-500 hover:text-gray-700'"
              class="px-4 py-3 text-sm font-medium whitespace-nowrap transition">
        {{ tab.icon }} {{ tab.label }}
      </button>
    </div>

    <!-- Tab: Identity -->
    <div v-if="activeTab === 'identity'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">🏪 Restaurant Identity</h3>
        
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
          <div>
            <p class="text-sm font-bold text-gray-700">Store Status</p>
            <p class="text-xs text-gray-500">Enable/disable new orders</p>
          </div>
          <button @click="form.store_status = (form.store_status === 'open' ? 'closed' : 'open')"
                  :class="form.store_status === 'open' ? 'bg-green-600' : 'bg-red-500'"
                  class="px-4 py-2 rounded-lg text-white text-xs font-bold transition-all shadow-sm flex items-center gap-2">
            {{ form.store_status === 'open' ? '🟢 OPEN' : '🔴 CLOSED' }}
          </button>
        </div>

        <div>
          <label class="field-label">Site / Restaurant Name</label>
          <input v-model="form.site_name" type="text" class="field-input" placeholder="مطعمنا">
        </div>

        <div>
          <label class="field-label">Logo</label>
          <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition cursor-pointer relative"
               @click="$refs.logoInput.click()" @dragover.prevent @drop.prevent="handleLogoDrop">
            <img v-if="form.logo" :src="form.logo" class="h-20 object-contain mx-auto mb-2 rounded-lg">
            <div v-else class="text-gray-400">
              <div class="text-3xl mb-2">🖼️</div>
              <p class="text-sm">Drag & drop logo or <span class="text-green-600 font-medium">click to upload</span></p>
              <p class="text-xs mt-1">PNG, JPG, SVG (max 2MB)</p>
            </div>
            <input ref="logoInput" type="file" accept="image/*" class="hidden" @change="handleLogoUpload">
          </div>
          <button v-if="form.logo" @click="form.logo = null" class="text-xs text-red-500 mt-1 hover:underline">Remove logo</button>
        </div>

        <div>
          <label class="field-label">Favicon</label>
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center cursor-pointer hover:border-green-400 transition"
                 @click="$refs.faviconInput.click()">
              <img v-if="form.favicon" :src="form.favicon" class="w-8 h-8 object-contain">
              <span v-else class="text-gray-400 text-xl">🌐</span>
            </div>
            <div class="text-sm text-gray-500">
              <p class="font-medium">Upload Favicon</p>
              <p class="text-xs">16×16 or 32×32 ICO/PNG</p>
            </div>
            <input ref="faviconInput" type="file" accept="image/*" class="hidden" @change="handleFaviconUpload">
          </div>
        </div>

        <div>
          <label class="field-label">Primary / Brand Color</label>
          <div class="flex items-center gap-3">
            <input v-model="form.primary_color" type="color" class="w-12 h-10 rounded-lg border border-gray-300 cursor-pointer">
            <input v-model="form.primary_color" type="text" class="field-input flex-1" placeholder="#16a34a">
            <div class="w-10 h-10 rounded-lg border border-gray-200" :style="{ background: form.primary_color }"></div>
          </div>
        </div>
      </div>

      <!-- SEO -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">🔍 SEO Settings</h3>

        <div>
          <label class="field-label">Meta Title</label>
          <input v-model="form.meta_title" type="text" class="field-input" placeholder="Restaurant Name - Best Food in Town">
          <p class="text-xs text-gray-400 mt-1">{{ form.meta_title?.length || 0 }}/60 characters recommended</p>
        </div>

        <div>
          <label class="field-label">Meta Description</label>
          <textarea v-model="form.meta_description" rows="3" class="field-input resize-none" placeholder="Order the best meals..."></textarea>
          <p class="text-xs text-gray-400 mt-1">{{ form.meta_description?.length || 0 }}/160 characters recommended</p>
        </div>

        <div>
          <label class="field-label">Meta Keywords</label>
          <input v-model="form.meta_keywords" type="text" class="field-input" placeholder="food, delivery, restaurant, burger">
        </div>

        <div>
          <label class="field-label">Google Search Console Verification Code</label>
          <input v-model="form.google_verification" type="text" class="field-input" placeholder="google-site-verification=...">
        </div>

        <div class="pt-4 border-t">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" v-model="form.banner_active" class="w-4 h-4 text-green-600 rounded">
            <span class="text-sm font-semibold text-gray-700">Show Header Banner</span>
          </label>
          <input v-if="form.banner_active" v-model="form.banner_text" type="text" class="field-input mt-2" placeholder="e.g. Free delivery on orders over 100 SAR!">
        </div>
      </div>

      <!-- 📱 PWA Install Coupon -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 lg:col-span-2">
        <h3 class="font-semibold text-gray-800 border-b pb-3">📱 PWA Install Coupon (App Download Gift)</h3>
        <p class="text-xs text-gray-500">When a user installs your app on mobile, they will see this coupon as a welcome gift popup.</p>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="field-label">Coupon Code</label>
            <input v-model="form.pwa_install_coupon.code" type="text" class="field-input font-mono uppercase"
                   placeholder="WELCOME10" @input="form.pwa_install_coupon.code = form.pwa_install_coupon.code.toUpperCase()">
          </div>
          <div>
            <label class="field-label">Discount Type</label>
            <select v-model="form.pwa_install_coupon.type" class="field-input bg-white">
              <option value="percent">Percentage (%)</option>
              <option value="fixed">Fixed Amount (SAR)</option>
            </select>
          </div>
          <div>
            <label class="field-label">Discount Value</label>
            <div class="flex items-center gap-1">
              <input v-model.number="form.pwa_install_coupon.discount" type="number" step="1" min="1" class="field-input">
              <span class="text-gray-500 font-bold">{{ form.pwa_install_coupon.type === 'percent' ? '%' : 'SAR' }}</span>
            </div>
          </div>
          <div>
            <label class="field-label">Min. Order (SAR)</label>
            <input v-model.number="form.pwa_install_coupon.min_order" type="number" step="1" min="0" class="field-input" placeholder="0 = no minimum">
          </div>
        </div>
        <!-- Live Preview -->
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-4 flex items-center gap-4">
          <div class="w-12 h-12 bg-orange-400 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">🎁</div>
          <div>
            <p class="text-sm font-bold text-gray-800">User will see: "Install the app and get {{ form.pwa_install_coupon.discount }}{{ form.pwa_install_coupon.type === 'percent' ? '%' : ' SAR' }} discount!"</p>
            <p class="text-xs text-gray-500 mt-0.5">Code: <strong>{{ form.pwa_install_coupon.code || 'WELCOME10' }}</strong>{{ form.pwa_install_coupon.min_order > 0 ? ` (Min. order: ${form.pwa_install_coupon.min_order} SAR)` : '' }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab: Delivery -->
    <div v-if="activeTab === 'delivery'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">🛵 Delivery Configuration</h3>

        <div>
          <label class="field-label">WhatsApp Order Number</label>
          <div class="flex items-center gap-2">
            <span class="px-3 py-2.5 bg-gray-100 border border-gray-300 rounded-lg text-sm text-gray-600 font-mono">+</span>
            <input v-model="form.whatsapp_number" type="tel" class="field-input flex-1" placeholder="966575628565">
          </div>
          <p class="text-xs text-gray-400 mt-1">Include country code, no + or spaces (e.g. 966501234567)</p>
        </div>

        <div>
          <label class="field-label">Tax Number (VAT ID)</label>
          <input v-model="form.tax_number" type="text" class="field-input" placeholder="123456789012345">
          <p class="text-xs text-gray-400 mt-1">Saudi VAT number for official receipts.</p>
        </div>

        <div>
          <label class="field-label">Delivery Radius (KM)</label>
          <div class="flex items-center gap-3">
            <input v-model.number="form.delivery_radius" type="range" min="1" max="50" class="flex-1 accent-green-600">
            <span class="font-bold text-green-600 text-lg w-16 text-right">{{ form.delivery_radius }} km</span>
          </div>
          <div class="flex justify-between text-xs text-gray-400 mt-1">
            <span>1 km</span><span>25 km</span><span>50 km</span>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="field-label">Delivery Fee (SAR)</label>
            <input v-model.number="form.delivery_fee" type="number" step="0.5" min="0" class="field-input">
          </div>
          <div>
            <label class="field-label">Free Delivery Min. Amount (SAR)</label>
            <input v-model.number="form.free_delivery_min" type="number" step="1" min="0" class="field-input">
          </div>
        </div>

        <div>
          <label class="field-label">VAT Percentage (%)</label>
          <div class="flex items-center gap-3">
            <input v-model.number="form.vat_percentage" type="number" step="0.5" min="0" max="30" class="field-input flex-1">
            <span class="text-gray-500 font-medium">%</span>
          </div>
        </div>

        <!-- Summary Card -->
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm space-y-2">
          <p class="font-semibold text-green-800">📋 Fee Summary</p>
          <div class="flex justify-between text-green-700">
            <span>Delivery Fee</span><span class="font-bold">{{ form.delivery_fee }} SAR</span>
          </div>
          <div class="flex justify-between text-green-700">
            <span>Free if order ≥</span><span class="font-bold">{{ form.free_delivery_min }} SAR</span>
          </div>
          <div class="flex justify-between text-green-700">
            <span>VAT Rate</span><span class="font-bold">{{ form.vat_percentage }}%</span>
          </div>
          <div class="flex justify-between text-green-700">
            <span>Delivery Radius</span><span class="font-bold">{{ form.delivery_radius }} km</span>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">📍 Restaurant Location & Delivery Zone</h3>
        <p class="text-sm text-gray-500">Set your restaurant's coordinates and delivery radius. Click on the map or drag the marker to update location.</p>
        
        <!-- Interactive Map Container -->
        <div id="admin-map" class="w-full h-64 rounded-xl border border-gray-200 z-0 bg-gray-50"></div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="field-label">Latitude</label>
            <input v-model.number="form.restaurant_lat" type="number" step="0.000001" class="field-input" placeholder="24.7136" @input="syncMapFromInputs">
          </div>
          <div>
            <label class="field-label">Longitude</label>
            <input v-model.number="form.restaurant_lng" type="number" step="0.000001" class="field-input" placeholder="46.6753" @input="syncMapFromInputs">
          </div>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700">
          💡 <strong>Tip:</strong> Drag the marker on the map to set your restaurant's exact location. The blue circle shows your <strong>{{ form.delivery_radius }}km</strong> delivery zone.
        </div>
      </div>
    </div>

    <!-- Tab: Integrations -->
    <div v-if="activeTab === 'integrations'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      <!-- 💳 Online Payment System -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 lg:col-span-2">
        <h3 class="font-semibold text-gray-800 border-b pb-3">💳 Online Payment System</h3>
        <div class="flex items-start justify-between gap-4">
          <div class="flex-1">
            <p class="text-sm font-semibold text-gray-700 mb-1">Enable Online Payment at Checkout</p>
            <p class="text-xs text-gray-400">When enabled, customers can choose to pay online (via card) during checkout in addition to Cash on Delivery. You can switch this off at any time to accept COD-only orders.</p>
          </div>
          <!-- Toggle Switch -->
          <button @click="form.enable_online_payment = !form.enable_online_payment"
                  :class="form.enable_online_payment ? 'bg-green-500' : 'bg-gray-300'"
                  class="relative flex-shrink-0 w-14 h-7 rounded-full transition-colors duration-300 focus:outline-none">
            <span :class="form.enable_online_payment ? 'translate-x-7' : 'translate-x-1'"
                  class="absolute top-1 left-0 w-5 h-5 bg-white rounded-full shadow transition-transform duration-300"></span>
          </button>
        </div>
        <!-- Status card -->
        <div :class="form.enable_online_payment ? 'bg-green-50 border-green-200 text-green-700' : 'bg-gray-50 border-gray-200 text-gray-500'"
             class="border rounded-xl p-4 flex items-center gap-3">
          <span class="text-2xl">{{ form.enable_online_payment ? '✅' : '⛔' }}</span>
          <div>
            <p class="font-bold text-sm">Online Payment is currently <strong>{{ form.enable_online_payment ? 'ENABLED' : 'DISABLED' }}</strong></p>
            <p class="text-xs mt-0.5">{{ form.enable_online_payment ? 'Customers will see a "Pay Online" option at checkout.' : 'Only Cash on Delivery is shown to customers.' }}</p>
          </div>
        </div>
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-xs text-blue-700">
          💡 <strong>Note:</strong> This is a simulated (test-mode) payment form. No real transaction is processed. You can replace it with a real gateway (Stripe, PayTabs, Moyasar) at any time.
        </div>
      </div>

      <!-- 🔔 Firebase Notification & Real-time -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 lg:col-span-2">
        <div class="flex justify-between items-center border-b pb-3">
          <h3 class="font-semibold text-gray-800">🔔 Firebase Real-time & Tracking</h3>
          <span class="text-[10px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-bold">REQUIRED FOR LIVE TRACKING</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Inputs -->
          <div class="space-y-4">
            <div>
              <label class="field-label">FCM Server Key (Legacy)</label>
              <input v-model="form.firebase_server_key" type="password" class="field-input" placeholder="AAAAb... (For Notifications)">
            </div>
            
            <div class="pt-4 border-t border-gray-100">
              <p class="text-xs font-bold text-gray-700 mb-3 uppercase tracking-wider">Web SDK Configuration (For Live Map & Chat)</p>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="text-[11px] font-bold text-gray-500 uppercase">API Key</label>
                  <input v-model="form.firebase_api_key" type="text" class="field-input" placeholder="AIzaSy...">
                </div>
                <div>
                  <label class="text-[11px] font-bold text-gray-500 uppercase">Project ID</label>
                  <input v-model="form.firebase_project_id" type="text" class="field-input" placeholder="my-restaurant-123">
                </div>
                <div>
                  <label class="text-[11px] font-bold text-gray-500 uppercase">Messaging Sender ID</label>
                  <input v-model="form.firebase_sender_id" type="text" class="field-input" placeholder="1234567890">
                </div>
                <div>
                  <label class="text-[11px] font-bold text-gray-500 uppercase">App ID</label>
                  <input v-model="form.firebase_app_id" type="text" class="field-input" placeholder="1:12345:web:abcde">
                </div>
              </div>
            </div>
          </div>

          <!-- Manual / Guide -->
          <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
            <p class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
              <span class="bg-green-600 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px]">?</span>
              How to setup Firebase?
            </p>
            <ol class="text-xs text-gray-600 space-y-3 list-decimal pl-4">
              <li>Go to <a href="https://console.firebase.google.com/" target="_blank" class="text-blue-600 underline">Firebase Console</a> and create a new project.</li>
              <li>In Project Overview, click the <strong>Web icon (&lt;/&gt;)</strong> to register an app.</li>
              <li>Copy the <strong>firebaseConfig</strong> object values and paste them here.</li>
              <li>Enable <strong>Firestore Database</strong> and <strong>Authentication</strong> (Anonymous or Email) in the Firebase sidebar.</li>
              <li>In Firestore Rules, set them to <code>allow read, write: if true;</code> (for initial testing).</li>
            </ol>
            <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-100">
              <p class="text-[10px] text-blue-700 leading-relaxed">
                <strong>Why this?</strong> Live Tracking and Chat use a real-time database. Without this config, the map will stay static and riders won't move.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- 💎 Loyalty Points -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <h3 class="font-semibold text-gray-800 border-b pb-3">💎 Loyalty Points System</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="field-label">Points per 1 SAR Spent</label>
            <input v-model.number="form.loyalty_points_per_currency" type="number" step="0.1" class="field-input">
          </div>
          <div>
            <label class="field-label">Value of 1 Point (SAR)</label>
            <input v-model.number="form.loyalty_point_value" type="number" step="0.01" class="field-input">
          </div>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-[10px] text-purple-700">
          💡 <strong>Example:</strong> If Points=1 and Value=0.1, then 100 SAR gives 100 points, worth 10 SAR.
        </div>
      </div>

      <!-- 📲 WhatsApp API -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 lg:col-span-2">
        <h3 class="font-semibold text-gray-800 border-b pb-3">📲 WhatsApp Automated Messaging</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="field-label">API Provider</label>
            <select v-model="form.whatsapp_provider" class="field-input">
              <option value="manual">Manual (wa.me links)</option>
              <option value="twilio">Twilio</option>
              <option value="meta">Meta / Facebook Cloud API</option>
            </select>
          </div>

          <div v-if="form.whatsapp_provider === 'twilio'" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="field-label">Twilio SID</label>
              <input v-model="form.twilio_sid" type="text" class="field-input">
            </div>
            <div>
              <label class="field-label">Twilio Token</label>
              <input v-model="form.twilio_token" type="password" class="field-input">
            </div>
            <div class="md:col-span-2">
              <label class="field-label">Twilio Phone Number (with whatsapp: prefix)</label>
              <input v-model="form.twilio_from" type="text" class="field-input" placeholder="whatsapp:+14155238886">
            </div>
          </div>

          <div v-if="form.whatsapp_provider === 'meta'" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="field-label">Meta Access Token</label>
              <input v-model="form.meta_token" type="password" class="field-input">
            </div>
            <div>
              <label class="field-label">Meta Phone Number ID</label>
              <input v-model="form.meta_phone_id" type="text" class="field-input">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Save Toast -->
    <Transition name="fade">
      <div v-if="saved" class="fixed bottom-6 right-6 bg-green-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-2 z-50 font-medium">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Settings saved!
      </div>
    </Transition>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch, nextTick } from 'vue'
import { useAppData } from '@/composables/useAppData'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const { settings, updateSettings } = useAppData()

const tabs = [
  { id: 'identity', label: 'Identity & SEO', icon: '🏪' },
  { id: 'delivery', label: 'Delivery & Fees', icon: '🛵' },
  { id: 'integrations', label: 'Integrations', icon: '⚙️' },
]
const activeTab = ref('identity')
const saved = ref(false)

const form = reactive({
  site_name: '',
  logo: null,
  favicon: null,
  meta_title: '',
  meta_description: '',
  meta_keywords: '',
  google_verification: '',
  banner_active: false,
  banner_text: '',
  primary_color: '#16a34a',
  whatsapp_number: '',
  delivery_radius: 10,
  tax_percentage: 15,
  delivery_fee: 5,
  free_delivery_min: 50,
  restaurant_lat: 24.7136,
  restaurant_lng: 46.6753,
  tax_number: '', // ✅ Added for Saudi VAT compliance
  // PWA Install Coupon
  pwa_install_coupon: { code: 'APPINSTALL', discount: 15, type: 'percent', min_order: 0 },
  // ✅ Online Payment Toggle
  enable_online_payment: false,
  // Integrations
  firebase_server_key: '',
  loyalty_points_per_currency: 1,
  loyalty_point_value: 0.1,
  whatsapp_provider: 'manual',
  twilio_sid: '',
  twilio_token: '',
  twilio_from: '',
  meta_token: '',
  meta_phone_id: '',
  // Firebase Web Config
  firebase_api_key: '',
  firebase_project_id: '',
  firebase_sender_id: '',
  firebase_app_id: '',
  store_status: 'open',
})

// --- 📍 Leaflet Map Logic ---
let map = null
let marker = null
let circle = null

const initMap = () => {
  if (map) return

  const center = [form.restaurant_lat || 24.7136, form.restaurant_lng || 46.6753]
  
  map = L.map('admin-map').setView(center, 13)
  
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map)

  // Custom Icon for Restaurant
  const restaurantIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [35, 35],
    iconAnchor: [17, 35],
  })

  marker = L.marker(center, { draggable: true, icon: restaurantIcon }).addTo(map)
  
  // Delivery Radius Circle
  circle = L.circle(center, {
    color: '#3b82f6',
    fillColor: '#3b82f6',
    fillOpacity: 0.2,
    radius: (form.delivery_radius || 10) * 1000 // KM to Meters
  }).addTo(map)

  // Handle Marker Drag
  marker.on('dragend', (e) => {
    const { lat, lng } = e.target.getLatLng()
    form.restaurant_lat = parseFloat(lat.toFixed(6))
    form.restaurant_lng = parseFloat(lng.toFixed(6))
    updateCircle()
  })

  // Handle Map Click
  map.on('click', (e) => {
    const { lat, lng } = e.latlng
    form.restaurant_lat = parseFloat(lat.toFixed(6))
    form.restaurant_lng = parseFloat(lng.toFixed(6))
    marker.setLatLng([lat, lng])
    updateCircle()
  })
}

const updateCircle = () => {
  if (!circle || !marker) return
  const center = [form.restaurant_lat, form.restaurant_lng]
  circle.setLatLng(center)
  circle.setRadius((form.delivery_radius || 1) * 1000)
}

const syncMapFromInputs = () => {
  if (!map || !marker) return
  const center = [form.restaurant_lat, form.restaurant_lng]
  map.panTo(center)
  marker.setLatLng(center)
  updateCircle()
}

// Watchers for map sync
watch(() => form.delivery_radius, updateCircle)
watch(activeTab, (newTab) => {
  if (newTab === 'delivery') {
    nextTick(() => {
      initMap()
      // Fix Leaflet layout issues when shown in hidden tab
      setTimeout(() => map.invalidateSize(), 200)
    })
  }
})

const mergeSettings = (s) => {
  if (!s) return
  Object.keys(form).forEach(key => {
    if (s[key] !== undefined && s[key] !== null) {
      if (key === 'pwa_install_coupon' && typeof s[key] === 'object') {
        Object.assign(form.pwa_install_coupon, s[key])
      } else {
        form[key] = s[key]
      }
    }
  })
}

onMounted(() => mergeSettings(settings.value))

// ✅ Also watch in case settings loads asynchronously
watch(settings, (s) => { if (s) mergeSettings(s) }, { deep: true })

const handleFileAsBase64 = (file, callback) => {
  const reader = new FileReader()
  reader.onload = e => callback(e.target.result)
  reader.readAsDataURL(file)
}

const handleLogoUpload = (e) => {
  const file = e.target.files[0]
  if (file) handleFileAsBase64(file, (b64) => { form.logo = b64 })
}
const handleLogoDrop = (e) => {
  const file = e.dataTransfer.files[0]
  if (file && file.type.startsWith('image/')) handleFileAsBase64(file, (b64) => { form.logo = b64 })
}
const handleFaviconUpload = (e) => {
  const file = e.target.files[0]
  if (file) handleFileAsBase64(file, (b64) => { form.favicon = b64 })
}

const saveSettings = async () => {
    try {
        await updateSettings({ ...form })
        Object.assign(settings.value, form)
        saved.value = true
        setTimeout(() => { saved.value = false }, 2500)
    } catch (e) {
        console.error('Settings save error:', e)
        alert('Failed to save settings to server.')
    }
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease, transform 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(8px); }
</style>
