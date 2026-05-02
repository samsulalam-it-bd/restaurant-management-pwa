<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4" dir="ltr">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
      
      <!-- Logo / Header -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-green-600 rounded-xl mx-auto flex items-center justify-center mb-4">
          <span class="text-3xl">👨‍</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Admin Login</h1>
        <p class="text-sm text-gray-500 mt-2">Enter your credentials to access the panel</p>
      </div>

      <!-- Login Form -->
      <form @submit.prevent="handleLogin" class="space-y-5">
        
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
          <input 
            v-model="form.email" 
            type="email" 
            placeholder="admin@restaurant.com" 
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent transition outline-none"
            required
          />
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input 
            v-model="form.password" 
            type="password" 
            placeholder="••••••••" 
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-transparent transition outline-none"
            required
          />
        </div>

        <!-- Error Message -->
        <div v-if="errorMessage" class="text-red-500 text-sm text-center bg-red-50 p-2 rounded-lg">
          {{ errorMessage }}
        </div>

        <!-- Submit Button -->
        <button 
          type="submit" 
          class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 active:scale-95 transition shadow-md"
        >
          Sign In
        </button>
      </form>

      <!-- Demo Credentials Hint -->
      <div class="mt-6 text-center text-xs text-gray-400">
        Demo: admin@restaurant.com / admin123
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

const form = ref({
  email: '',
  password: ''
})
const errorMessage = ref('')

const handleLogin = () => {
  const result = auth.login(form.value.email, form.value.password)
  
  if (result.success) {
    router.push('/admin')
  } else {
    errorMessage.value = result.message
  }
}
</script>