import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/utils/api'

export const useAuthStore = defineStore('auth', () => {
    const router = useRouter()

    const isAdminLoggedIn = ref(localStorage.getItem('isAdminLoggedIn') === 'true')
    const adminUser = ref(JSON.parse(localStorage.getItem('adminUser') || 'null'))
    const token = ref(localStorage.getItem('token') || null)

    const login = async (email, password) => {
        try {
            const res = await api.post('/login', { email, password })
            
            isAdminLoggedIn.value = true
            adminUser.value = res.data.user
            token.value = res.data.token

            localStorage.setItem('isAdminLoggedIn', 'true')
            localStorage.setItem('adminUser', JSON.stringify(res.data.user))
            localStorage.setItem('token', res.data.token)

            return { success: true, message: 'Login successful!' }
        } catch (error) {
            console.error('Login error:', error)
            return { 
                success: false, 
                message: error.response?.data?.message || 'Invalid email or password!' 
            }
        }
    }

    const logout = async () => {
        try {
            await api.post('/admin/logout')
        } catch (e) {
            console.error('Logout error:', e)
        } finally {
            isAdminLoggedIn.value = false
            adminUser.value = null
            token.value = null
            localStorage.removeItem('isAdminLoggedIn')
            localStorage.removeItem('adminUser')
            localStorage.removeItem('token')
            router.push('/admin/login')
        }
    }

    return { isAdminLoggedIn, adminUser, token, login, logout }
})