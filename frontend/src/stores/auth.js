import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useRouter } from 'vue-router'

export const useAuthStore = defineStore('auth', () => {
    const router = useRouter()

    const isAdminLoggedIn = ref(JSON.parse(localStorage.getItem('isAdminLoggedIn') || 'false'))
    const adminUser = ref(JSON.parse(localStorage.getItem('adminUser') || 'null'))

    const MOCK_ADMIN = {
        email: 'admin@restaurant.com',
        password: 'admin123'
    }

    const login = (email, password) => {
        if (email === MOCK_ADMIN.email && password === MOCK_ADMIN.password) {
            isAdminLoggedIn.value = true
            adminUser.value = { email, name: 'Admin User', role: 'admin' }

            localStorage.setItem('isAdminLoggedIn', 'true')
            localStorage.setItem('adminUser', JSON.stringify(adminUser.value))

            return { success: true, message: 'Login successful!' }
        } else {
            return { success: false, message: 'Invalid email or password!' }
        }
    }

    const logout = () => {
        isAdminLoggedIn.value = false
        adminUser.value = null
        localStorage.removeItem('isAdminLoggedIn')
        localStorage.removeItem('adminUser')
        router.push('/admin/login')
    }

    return { isAdminLoggedIn, adminUser, login, logout }
})