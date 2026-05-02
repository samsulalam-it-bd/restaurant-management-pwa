<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">WhatsApp Marketing</h1>
      <p class="text-sm text-gray-500 mt-1">Send targeted WhatsApp messages to your customers</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Compose Message -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <div class="flex justify-between items-center border-b pb-3">
          <h3 class="font-semibold text-gray-800">✍️ Compose Message</h3>
          <button @click="showGuide = true" class="text-xs text-blue-600 hover:underline font-medium">How to setup API?</button>
        </div>

        <!-- Target Audience -->
        <div>
          <label class="field-label">Target Audience</label>
          <div class="space-y-2">
            <label v-for="t in targets" :key="t.value" class="flex items-center gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-green-400 transition"
                   :class="target === t.value ? 'border-green-500 bg-green-50' : ''">
              <input type="radio" :value="t.value" v-model="target" class="text-green-600">
              <div>
                <p class="font-medium text-gray-800 text-sm">{{ t.label }}</p>
                <p class="text-xs text-gray-500">{{ t.desc }}</p>
              </div>
              <span class="ml-auto font-bold text-green-600 text-sm">{{ getCount(t.value) }}</span>
            </label>
          </div>
        </div>

        <!-- Message Text -->
        <div>
          <label class="field-label">Message Text *</label>
          <textarea v-model="message" rows="5" class="field-input resize-none" placeholder="Hello {name}! 🎉 We have a special offer just for you..."></textarea>
          <p class="text-xs text-gray-400 mt-1">Use {name} to personalize the message with customer name.</p>
        </div>

        <!-- Image Attach -->
        <div>
          <label class="field-label">Attach Image (Optional)</label>
          <div class="border-2 border-dashed border-gray-300 rounded-xl text-center cursor-pointer hover:border-green-400 transition overflow-hidden"
               @click="$refs.waImg.click()">
            <img v-if="imageAttach" :src="imageAttach" class="w-full h-32 object-cover">
            <div v-else class="py-6 text-gray-400 text-sm">📎 Click to attach image</div>
            <input ref="waImg" type="file" accept="image/*" class="hidden" @change="handleWaImg">
          </div>
          <button v-if="imageAttach" @click="imageAttach = null" class="text-xs text-red-500 mt-1 hover:underline">Remove</button>
        </div>

        <!-- Send Buttons -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <button @click="generateLinks" :disabled="!message.trim()"
                  class="py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2 text-sm">
            Generate Links
          </button>
          
          <button @click="sendAutomated" :disabled="!message.trim() || settings.whatsapp_provider === 'manual' || sendingAutomated"
                  class="py-3 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2 text-sm shadow-md shadow-green-200">
            <span v-if="sendingAutomated" class="animate-spin">🌀</span>
            <span v-else>📲 API Send (Bulk)</span>
          </button>
        </div>
        <p v-if="settings.whatsapp_provider === 'manual'" class="text-[10px] text-orange-500 text-center font-medium">
          ⚠️ Automated sending requires API setup in Settings.
        </p>
      </div>

      <!-- Generated Links & Numbers -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <h3 class="font-semibold text-gray-800 border-b pb-3">📋 Send Links</h3>

        <div v-if="links.length === 0" class="text-center py-10 text-gray-400">
          <div class="text-4xl mb-3">💬</div>
          <p class="text-sm">Compose a message and click generate to see WhatsApp send links.</p>
        </div>

        <div v-else class="space-y-3">
          <div class="flex justify-between items-center">
            <span class="text-sm font-medium text-gray-700">{{ links.length }} send links generated</span>
            <button @click="exportNumbers" class="text-xs text-blue-600 hover:underline font-medium">📥 Export Numbers</button>
          </div>

          <div class="space-y-2 max-h-80 overflow-y-auto">
            <div v-for="(link, i) in links" :key="i" class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-700 truncate">{{ link.name }}</p>
                <p class="text-xs text-gray-400">{{ link.phone }}</p>
              </div>
              <a :href="link.url" target="_blank"
                 class="flex-shrink-0 px-3 py-1.5 bg-green-600 text-white text-xs font-bold rounded-lg hover:bg-green-700 transition">
                Send
              </a>
            </div>
          </div>

          <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3 text-xs text-yellow-700">
            💡 Click each "Send" link to open WhatsApp with the pre-filled message. For bulk sending, use WhatsApp Business API.
          </div>
        </div>

        <!-- Saved Numbers -->
        <div class="border-t pt-4">
          <h4 class="font-medium text-gray-700 mb-3 text-sm">📱 All Saved Numbers ({{ users.length }})</h4>
          <div class="max-h-40 overflow-y-auto space-y-1">
            <div v-for="u in users" :key="u.id" class="flex items-center justify-between py-1.5 border-b border-gray-100 last:border-0">
              <div>
                <span class="text-sm font-medium text-gray-700">{{ u.name }}</span>
                <span class="text-xs text-gray-400 ml-2">{{ u.phone }}</span>
              </div>
              <a :href="`https://wa.me/${u.phone}?text=${encodeURIComponent(message || 'Hello!')}`" target="_blank"
                 class="text-xs text-green-600 hover:underline">Send</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Setup Guide Modal -->
    <Transition name="fade">
      <div v-if="showGuide" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="showGuide = false">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
          <div class="p-6 border-b flex justify-between items-center bg-green-600 text-white">
            <h3 class="text-xl font-bold">WhatsApp API Setup Guide</h3>
            <button @click="showGuide = false" class="text-2xl hover:scale-110">&times;</button>
          </div>
          <div class="p-8 space-y-6 overflow-y-auto">
            <section>
              <h4 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs">1</span>
                Using Twilio (Recommended for Beginners)
              </h4>
              <ul class="text-sm text-gray-600 space-y-2 ml-8 list-disc">
                <li>Create an account at <a href="https://twilio.com" target="_blank" class="text-blue-600 underline">twilio.com</a></li>
                <li>Go to <strong>Messaging > Try it out > WhatsApp Sandbox</strong> to get a test number.</li>
                <li>Copy your <strong>Account SID</strong> and <strong>Auth Token</strong> from the console.</li>
                <li>Paste them into <strong>Admin > Settings > Integrations</strong>.</li>
                <li>Use the sandbox number (e.g. <code>+14155238886</code>) as the "Twilio Phone Number".</li>
              </ul>
            </section>

            <section>
              <h4 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                <span class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-xs">2</span>
                Using Meta Cloud API (Official & Fast)
              </h4>
              <ul class="text-sm text-gray-600 space-y-2 ml-8 list-disc">
                <li>Register at <a href="https://developers.facebook.com" target="_blank" class="text-blue-600 underline">developers.facebook.com</a></li>
                <li>Create a "Business" app and add the "WhatsApp" product.</li>
                <li>Go to <strong>API Setup</strong> to get your <strong>Temporary Access Token</strong> and <strong>Phone Number ID</strong>.</li>
                <li>Configure your webhook and payment methods to get a <strong>Permanent Token</strong>.</li>
                <li>Add these to the <strong>Meta</strong> provider in Settings.</li>
              </ul>
            </section>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800">
              <strong>⚠️ Important Note:</strong> Most APIs require you to use "Templates" for outgoing messages if the user hasn't messaged you first in the last 24 hours. Ensure your <strong>Message Text</strong> matches your approved templates.
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useAppData } from '@/composables/useAppData'
import axios from 'axios'

const { users, orders, settings } = useAppData()
const sendingAutomated = ref(false)
const showGuide = ref(false)

const message = ref('')
const target = ref('all')
const imageAttach = ref(null)
const links = ref([])

const targets = [
  { value: 'all', label: 'All Users', desc: 'Send to all registered customers' },
  { value: 'last7', label: 'Last 7 Days Customers', desc: 'Users who ordered in the past week' },
  { value: 'special', label: 'Special Customers', desc: 'Marked as VIP/special' },
]

const getCount = (t) => {
  const allUsers = users.value || []
  if (t === 'all') return allUsers.length
  if (t === 'last7') {
    const cutoff = Date.now() - 7 * 86400000
    const phones = new Set(orders.value.filter(o => new Date(o.created_at) > cutoff).map(o => o.customer_phone))
    return allUsers.filter(u => phones.has(u.phone)).length
  }
  if (t === 'special') return allUsers.filter(u => u.is_special).length
  return 0
}

const getTargetUsers = () => {
  const allUsers = users.value || []
  if (target.value === 'all') return allUsers
  if (target.value === 'last7') {
    const cutoff = Date.now() - 7 * 86400000
    const phones = new Set(orders.value.filter(o => new Date(o.created_at) > cutoff).map(o => o.customer_phone))
    return allUsers.filter(u => phones.has(u.phone))
  }
  if (target.value === 'special') return allUsers.filter(u => u.is_special)
  return []
}

const handleWaImg = (e) => {
  const f = e.target.files[0]; if (!f) return
  const r = new FileReader(); r.onload = ev => { imageAttach.value = ev.target.result }; r.readAsDataURL(f)
}

const generateLinks = () => {
  const targetUsers = getTargetUsers()
  links.value = targetUsers.map(u => {
    const personalMsg = message.value.replace('{name}', u.name || 'Customer')
    const phone = u.phone
    return { name: u.name, phone, url: `https://wa.me/${phone}?text=${encodeURIComponent(personalMsg)}` }
  })
}

const exportNumbers = () => {
  const rows = [['Name', 'Phone']]
  getTargetUsers().forEach(u => rows.push([u.name, u.phone]))
  const csv = rows.map(r => r.join(',')).join('\n')
  const blob = new Blob([csv], { type: 'text/csv' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a'); a.href = url; a.download = 'whatsapp-numbers.csv'; a.click()
  URL.revokeObjectURL(url)
}

const sendAutomated = async () => {
  const count = getCount(target.value)
  if (count === 0) { alert('No users found for this target.'); return }
  if (!confirm(`Are you sure you want to send this message to ${count} customers?`)) return
  
  sendingAutomated.value = true
  try {
    const targetUsers = getTargetUsers()
    const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
    
    const response = await axios.post(`${API_BASE_URL}/admin/whatsapp/send-bulk`, {
      customer_ids: targetUsers.map(u => u.id),
      message: message.value
    })
    
    alert(response.data.message)
  } catch (e) {
    console.error(e)
    alert('Failed to send messages via API. Check your API settings in Config.')
  } finally {
    sendingAutomated.value = false
  }
}
</script>

<style scoped>
.field-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
.field-input { @apply w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition text-sm; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
