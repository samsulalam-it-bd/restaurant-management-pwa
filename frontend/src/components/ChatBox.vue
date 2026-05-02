<template>
  <div v-if="isOpen" class="fixed inset-x-0 bottom-0 z-[100] p-4 safe-pb bg-white rounded-t-3xl shadow-2xl border-t border-gray-100 flex flex-col h-[70vh]">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-xl">🛵</div>
        <div>
          <h3 class="font-bold text-gray-800 text-sm">{{ recipientName }}</h3>
          <p class="text-[10px] text-green-600 font-bold">Online</p>
        </div>
      </div>
      <button @click="isOpen = false" class="p-2 text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Messages -->
    <div ref="messageContainer" class="flex-1 overflow-y-auto p-4 space-y-3">
      <div v-for="msg in messages" :key="msg.id" 
           :class="msg.sender_id === currentUserId ? 'flex-row-reverse' : ''"
           class="flex items-start gap-2">
        <div :class="msg.sender_id === currentUserId ? 'bg-green-600 text-white rounded-l-xl rounded-br-xl' : 'bg-gray-100 text-gray-800 rounded-r-xl rounded-bl-xl'"
             class="px-4 py-2.5 text-sm shadow-sm max-w-[75%]">
          {{ msg.text }}
          <p class="text-[9px] mt-1 opacity-70 text-left">{{ formatTime(msg.timestamp) }}</p>
        </div>
      </div>
      <div v-if="messages.length === 0" class="text-center py-10 text-gray-400">
        <p class="text-sm">Say hi to start the conversation! 👋</p>
      </div>
    </div>

    <!-- Input -->
    <div class="p-4 border-t flex gap-2">
      <input v-model="newMessage" @keyup.enter="sendMessage"
             type="text" placeholder="Type a message..."
             class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 outline-none">
      <button @click="sendMessage" :disabled="!newMessage.trim()"
              class="w-12 h-12 bg-green-600 text-white rounded-xl flex items-center justify-center shadow-lg active:scale-95 transition disabled:opacity-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
      </button>
    </div>
  </div>

  <!-- Float Toggle Button -->
  <button v-else @click="isOpen = true" 
          class="fixed bottom-24 right-4 z-[90] w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center shadow-2xl animate-bounce hover:scale-110 transition">
    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
    <div v-if="unreadCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-bold border-2 border-white">
      {{ unreadCount }}
    </div>
  </button>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick, watch } from 'vue'
import { db } from '@/firebase'
import { collection, addDoc, query, orderBy, onSnapshot, serverTimestamp } from 'firebase/firestore'

const props = defineProps(['orderId', 'currentUserId', 'recipientName'])
const isOpen = ref(false)
const messages = ref([])
const newMessage = ref('')
const messageContainer = ref(null)
const unreadCount = ref(0)
let unsubscribe = null

const formatTime = (ts) => {
  if (!ts) return ''
  const date = ts.toDate ? ts.toDate() : new Date(ts)
  return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
}

const sendMessage = async () => {
  if (!newMessage.value.trim() || !db) return
  
  const text = newMessage.value
  newMessage.value = ''

  try {
    await addDoc(collection(db, 'chats', `order_${props.orderId}`, 'messages'), {
      text,
      sender_id: props.currentUserId,
      timestamp: serverTimestamp()
    })
    scrollToBottom()
  } catch (e) {
    console.error("Failed to send message:", e)
  }
}

const scrollToBottom = () => {
  nextTick(() => {
    if (messageContainer.value) {
      messageContainer.value.scrollTop = messageContainer.value.scrollHeight
    }
  })
}

watch(isOpen, (val) => {
  if (val) {
    unreadCount.value = 0
    scrollToBottom()
  }
})

onMounted(() => {
  if (!db) return

  const q = query(
    collection(db, 'chats', `order_${props.orderId}`, 'messages'),
    orderBy('timestamp', 'asc')
  )

  unsubscribe = onSnapshot(q, (snapshot) => {
    messages.value = snapshot.docs.map(doc => ({ id: doc.id, ...doc.data() }))
    if (!isOpen.value && snapshot.docChanges().length > 0) {
      unreadCount.value++
    }
    scrollToBottom()
  })
})

onUnmounted(() => {
  if (unsubscribe) unsubscribe()
})
</script>

<style scoped>
.safe-pb { padding-bottom: env(safe-area-inset-bottom, 20px); }
</style>
