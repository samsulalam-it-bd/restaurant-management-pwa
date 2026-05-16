// src/composables/useAppData.js
import { ref, computed } from 'vue'
import axios from 'axios'
import { initFirebase } from '@/firebase'

// API Configuration
const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
const api = axios.create({ baseURL: API_BASE_URL })

// Add Request Interceptor for Auth Token
api.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    config.headers['Accept-Language'] = localStorage.getItem('app_lang') || 'ar'
    return config
})

// ───────────────────────────────────────────────
// Reactive State (module-level singletons)
// ───────────────────────────────────────────────
const settings = ref({})
const menuLayout = ref({
    sections: [],
    featured_product_ids: [],
    banner_active: true,
    banner_text: '',
})
const categories = ref([])
const sliders = ref([])
const products = ref([])
const combos = ref([])
const promoCodes = ref([])
const staff = ref([])
const users = ref([])
const orders = ref([])
const loaded = ref(false)

// Notification templates
const notificationTemplates = ref({
    order_accepted:    { title: '✅ Order Accepted!',      body: 'Your order #{order_id} has been accepted and is being prepared.' },
    order_ready:       { title: '🍽️ Order Ready!',        body: 'Your order #{order_id} is ready for pickup or delivery.' },
    out_for_delivery:  { title: '🛵 On the Way!',          body: 'Your order #{order_id} is out for delivery. ETA: {time} mins.' },
    delivered:         { title: '🏠 Order Delivered!',      body: 'Your order #{order_id} has been delivered. Enjoy your meal! 🎉' },
    special_offer:     { title: '🎁 Special Offer for You!', body: 'Use code {code} to get {discount} off your next order!' },
})

// ───────────────────────────────────────────────
// Fetch Data from Server (Optimized & Parallel)
// ───────────────────────────────────────────────
// ───────────────────────────────────────────────
// Fetch Data from Server (Optimized & Parallel)
// ───────────────────────────────────────────────
const loadData = async (forceRefresh = false) => {
    // ১. প্রথমে লোকাল স্টোরেজ থেকে ডাটা লোড করো (যদি থাকে)
    if (!forceRefresh) {
        const cached = localStorage.getItem('app_data_cache')
        if (cached) {
            try {
                const data = JSON.parse(cached)
                settings.value = data.settings || {}
                categories.value = data.categories || []
                products.value = data.products || []
                sliders.value = data.sliders || []
                combos.value = data.combos || []
                loaded.value = true
                console.log('🚀 Data loaded from Cache')
                
                // ✅ Dynamic Favicon & Title from Cache
                if (settings.value.logo) {
                    const link = document.querySelector("link[rel~='icon']")
                    if (link) link.href = settings.value.logo
                }
                if (settings.value.site_name) {
                    document.title = settings.value.site_name
                }
            } catch (e) {
                console.warn('Cache parsing failed')
            }
        }
    }

    try {
        // ২. Always fetch public data
        const publicResults = await Promise.allSettled([
            api.get('/settings'),
            api.get('/categories'),
            api.get('/products'),
            api.get('/sliders'),
            api.get('/combos'),
        ])
        const [sRes, cRes, pRes, slRes, cbRes] = publicResults
        const getVal = (r) => r.status === 'fulfilled' ? r.value.data : null

        settings.value   = getVal(sRes) || settings.value
        categories.value = getVal(cRes) || categories.value
        products.value   = getVal(pRes) || products.value
        sliders.value    = getVal(slRes) || sliders.value
        combos.value     = getVal(cbRes) || combos.value

        // ✅ CRIT-01 FIX: Admin APIs only fire when authenticated
        const token = localStorage.getItem('token')
        if (token) {
            const adminResults = await Promise.allSettled([
                api.get('/admin/orders'),
                api.get('/admin/staff'),
                api.get('/admin/promo-codes'),
                api.get('/admin/customers'),
            ])
            const [oRes, stRes, prRes, cuRes] = adminResults
            
            // ✅ Only update if result is fulfilled, otherwise keep existing data
            if (oRes.status === 'fulfilled') orders.value = oRes.value.data
            if (stRes.status === 'fulfilled') staff.value = stRes.value.data
            if (prRes.status === 'fulfilled') promoCodes.value = prRes.value.data
            if (cuRes.status === 'fulfilled') users.value = cuRes.value.data
        }

        // ✅ Cache only public data (no admin PII in localStorage)
        localStorage.setItem('app_data_cache', JSON.stringify({
            settings: settings.value,
            categories: categories.value,
            products: products.value,
            sliders: sliders.value,
            combos: combos.value,
            updatedAt: new Date().getTime()
        }))

        loaded.value = true

        // ✅ Dynamic Favicon & Title Update
        if (settings.value.logo) {
            const link = document.querySelector("link[rel~='icon']")
            if (link) link.href = settings.value.logo
        }
        if (settings.value.site_name) {
            document.title = settings.value.site_name
        }

        // Firebase ইনিশিয়ালাইজেশন
        if (settings.value.firebase_api_key) {
            initFirebase({
                apiKey: settings.value.firebase_api_key,
                projectId: settings.value.firebase_project_id,
                senderId: settings.value.firebase_sender_id,
                appId: settings.value.firebase_app_id
            })
        }
    } catch (e) {
        console.error('Failed to load data from API:', e)
        loaded.value = true
    }
}

// ───────────────────────────────────────────────
// Computed
// ───────────────────────────────────────────────
const activeCategories = computed(() =>
    categories.value.filter(c => c.is_active).sort((a, b) => (a.sort_order || 0) - (b.sort_order || 0))
)
const activeSliders = computed(() =>
    sliders.value.filter(s => s.is_active).sort((a, b) => (a.sort_order || 0) - (b.sort_order || 0))
)
const activeProducts = computed(() => products.value.filter(p => p.is_active))
const featuredProducts = computed(() => {
    if (menuLayout.value?.featured_product_ids?.length > 0) {
        return products.value.filter(p => menuLayout.value.featured_product_ids.includes(p.id))
    }
    return activeProducts.value.filter(p => p.is_featured)
})

// Order stats
const todayOrders = computed(() => {
    const today = new Date().toDateString()
    return orders.value.filter(o => new Date(o.created_at).toDateString() === today)
})
const todayRevenue = computed(() =>
    todayOrders.value
        .filter(o => o.status === 'delivered')
        .reduce((sum, o) => sum + parseFloat(o.total_amount || 0), 0)
)
const pendingOrders = computed(() =>
    orders.value.filter(o => ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery'].includes(o.status))
)

// ───────────────────────────────────────────────
// API CRUD Operations
// ───────────────────────────────────────────────
const addOrder = async (orderData) => {
    const res = await api.post('/orders', orderData)
    if (res.data?.order) {
        orders.value.unshift(res.data.order)
        localStorage.removeItem('app_data_cache') // ক্লিয়ার ক্যাশ
    }
    return res.data
}

const updateOrder = async (orderId, updates) => {
    try {
        await api.put(`/admin/orders/${orderId}/status`, updates)
        const idx = orders.value.findIndex(o => o.id === orderId)
        if (idx !== -1) orders.value[idx] = { ...orders.value[idx], ...updates }
        localStorage.removeItem('app_data_cache') // ক্লিয়ার ক্যাশ
    } catch (e) {
        console.error('Failed to update order:', e)
        throw e
    }
}

const updateSettings = async (newSettings) => {
    try {
        const response = await api.post('/admin/settings', newSettings)
        if (response.data.settings) {
            Object.assign(settings.value, response.data.settings)
        } else {
            Object.assign(settings.value, newSettings)
        }
        localStorage.removeItem('app_data_cache') // ক্লিয়ার ক্যাশ
        return response.data
    } catch (e) {
        console.error('Failed to update settings:', e)
        throw e
    }
}

// ───────────────────────────────────────────────
// Main Export
// ───────────────────────────────────────────────
let pollingInterval = null
export function useAppData() {
    if (!loaded.value) loadData()

    // ✅ PERF-02 FIX: Only start polling when a token exists (admin pages)
    // Public users don't need 15s polling for admin data
    const token = localStorage.getItem('token')
    if (token && !pollingInterval) {
        pollingInterval = setInterval(() => {
            loadData(true) // forceRefresh = true to get fresh data from server
        }, 15000)
    } else if (!token && !pollingInterval) {
        // Public users: poll public data every 60 seconds (less aggressive)
        pollingInterval = setInterval(() => {
            loadData(true)
        }, 60000)
    }
    
    return {
        // ── State ──
        api, settings, menuLayout, categories, sliders, products, combos, promoCodes,
        staff, users, orders, loaded, notificationTemplates,

        // ── Computed ──
        activeCategories, activeSliders, activeProducts, featuredProducts,
        todayOrders, todayRevenue, pendingOrders,

        // ── Core Actions ──
        addOrder, updateOrder, updateSettings, loadData,

        // ── Categories ──
        addCategory: (c) => api.post('/admin/categories', c).then(res => {
            categories.value.push(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updateCategory: (id, u) => api.put(`/admin/categories/${id}`, u).then(res => {
            const idx = categories.value.findIndex(c => c.id === id)
            if (idx !== -1) categories.value[idx] = { ...categories.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deleteCategory: (id) => api.delete(`/admin/categories/${id}`).then(() => {
            categories.value = categories.value.filter(c => c.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Products ──
        addProduct: (p) => api.post('/admin/products', p).then(res => {
            products.value.unshift(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updateProduct: (id, u) => api.put(`/admin/products/${id}`, u).then(res => {
            const idx = products.value.findIndex(p => p.id === id)
            if (idx !== -1) products.value[idx] = { ...products.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deleteProduct: (id) => api.delete(`/admin/products/${id}`).then(() => {
            products.value = products.value.filter(p => p.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Combos ──
        addCombo: (c) => api.post('/admin/combos', c).then(res => {
            combos.value.push(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updateCombo: (id, u) => api.put(`/admin/combos/${id}`, u).then(res => {
            const idx = combos.value.findIndex(c => c.id === id)
            if (idx !== -1) combos.value[idx] = { ...combos.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deleteCombo: (id) => api.delete(`/admin/combos/${id}`).then(() => {
            combos.value = combos.value.filter(c => c.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Sliders ──
        addSlider: (s) => api.post('/admin/sliders', s).then(res => {
            sliders.value.push(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updateSlider: (id, u) => api.put(`/admin/sliders/${id}`, u).then(res => {
            const idx = sliders.value.findIndex(s => s.id === id)
            if (idx !== -1) sliders.value[idx] = { ...sliders.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deleteSlider: (id) => api.delete(`/admin/sliders/${id}`).then(() => {
            sliders.value = sliders.value.filter(s => s.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Staff ──
        addStaff: (s) => api.post('/admin/staff', s).then(res => {
            staff.value.push(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updateStaff: (id, u) => api.put(`/admin/staff/${id}`, u).then(res => {
            const idx = staff.value.findIndex(s => s.id === id)
            if (idx !== -1) staff.value[idx] = { ...staff.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deleteStaff: (id) => api.delete(`/admin/staff/${id}`).then(() => {
            staff.value = staff.value.filter(s => s.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Promo Codes ──
        addPromoCode: (p) => api.post('/admin/promo-codes', p).then(res => {
            promoCodes.value.push(res.data); 
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        updatePromoCode: (id, u) => api.put(`/admin/promo-codes/${id}`, u).then(res => {
            const idx = promoCodes.value.findIndex(p => p.id === id)
            if (idx !== -1) promoCodes.value[idx] = { ...promoCodes.value[idx], ...res.data }
            localStorage.removeItem('app_data_cache');
            return res.data
        }),
        deletePromoCode: (id) => api.delete(`/admin/promo-codes/${id}`).then(() => {
            promoCodes.value = promoCodes.value.filter(p => p.id !== id)
            localStorage.removeItem('app_data_cache');
        }),

        // ── Helpers ──
        getProductById: (id) => products.value.find(p => p.id === Number(id)),
        getProductsByCategory: (id) => activeProducts.value.filter(p => p.category_id === id),
    }
}