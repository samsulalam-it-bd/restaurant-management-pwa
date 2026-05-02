// src/composables/useAppData.js
import { ref, computed } from 'vue'
import axios from 'axios'
import { initFirebase } from '@/firebase'

// API Configuration
const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
const api = axios.create({ baseURL: API_BASE_URL })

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

// Notification templates (used by Notifications.vue)
const notificationTemplates = ref({
    order_accepted:    { title: '✅ Order Accepted!',       body: 'Your order #{order_id} has been accepted and is being prepared.' },
    order_ready:       { title: '🍽️ Order Ready!',         body: 'Your order #{order_id} is ready for pickup or delivery.' },
    out_for_delivery:  { title: '🛵 On the Way!',           body: 'Your order #{order_id} is out for delivery. ETA: {time} mins.' },
    delivered:         { title: '🏠 Order Delivered!',       body: 'Your order #{order_id} has been delivered. Enjoy your meal! 🎉' },
    special_offer:     { title: '🎁 Special Offer for You!', body: 'Use code {code} to get {discount} off your next order!' },
})

// ───────────────────────────────────────────────
// Fetch Data from Server
// ───────────────────────────────────────────────
const loadData = async () => {
    try {
        const results = await Promise.allSettled([
            api.get('/settings'),
            api.get('/categories'),
            api.get('/products'),
            api.get('/sliders'),
            api.get('/admin/orders'),
            api.get('/admin/staff'),
            api.get('/admin/promo-codes'),
            api.get('/combos'),
            api.get('/admin/customers'),
        ])

        const getValue = (result) => result.status === 'fulfilled' ? result.value.data : null

        const [sRes, cRes, pRes, slRes, oRes, stRes, prRes, cbRes, cuRes] = results

        settings.value = getValue(sRes) || {}
        
        // Initialize Firebase if config exists
        if (settings.value.firebase_api_key) {
            initFirebase({
                apiKey: settings.value.firebase_api_key,
                projectId: settings.value.firebase_project_id,
                senderId: settings.value.firebase_sender_id,
                appId: settings.value.firebase_app_id
            })
        }

        if (settings.value?.menu_layout) {
            menuLayout.value = settings.value.menu_layout
        }
        categories.value = getValue(cRes) || []
        products.value   = getValue(pRes) || []
        sliders.value    = getValue(slRes) || []
        orders.value     = getValue(oRes) || []
        staff.value      = getValue(stRes) || []
        promoCodes.value = getValue(prRes) || []
        combos.value     = getValue(cbRes) || []
        users.value      = getValue(cuRes) || []

        loaded.value = true
    } catch (e) {
        console.error('Failed to load data from API:', e)
        loaded.value = true // prevent infinite re-loading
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
    if (res.data?.order) orders.value.unshift(res.data.order)
    return res.data
}

const updateOrder = async (orderId, updates) => {
    try {
        await api.put(`/admin/orders/${orderId}/status`, updates)
        const idx = orders.value.findIndex(o => o.id === orderId)
        if (idx !== -1) orders.value[idx] = { ...orders.value[idx], ...updates }
    } catch (e) {
        console.error('Failed to update order:', e)
        throw e
    }
}

const updateSettings = async (newSettings) => {
    try {
        await api.post('/admin/settings', newSettings)
        settings.value = { ...settings.value, ...newSettings }
    } catch (e) {
        console.error('Failed to update settings:', e)
        throw e
    }
}

// ───────────────────────────────────────────────
// Main Export
// ───────────────────────────────────────────────
export function useAppData() {
    if (!loaded.value) loadData()

    return {
        // ── State ──
        settings, menuLayout, categories, sliders, products, combos, promoCodes,
        staff, users, orders, loaded, notificationTemplates,

        // ── Computed ──
        activeCategories, activeSliders, activeProducts, featuredProducts,
        todayOrders, todayRevenue, pendingOrders,

        // ── Core Actions ──
        addOrder,
        updateOrder,
        updateSettings,
        loadData,

        // ── Categories ──
        addCategory: (c) => api.post('/admin/categories', c).then(res => {
            categories.value.push(res.data); return res.data
        }),
        updateCategory: (id, u) => api.put(`/admin/categories/${id}`, u).then(res => {
            const idx = categories.value.findIndex(c => c.id === id)
            if (idx !== -1) categories.value[idx] = { ...categories.value[idx], ...res.data }
            return res.data
        }),
        deleteCategory: (id) => api.delete(`/admin/categories/${id}`).then(() => {
            categories.value = categories.value.filter(c => c.id !== id)
        }),

        // ── Products ──
        addProduct: (p) => api.post('/admin/products', p).then(res => {
            products.value.unshift(res.data); return res.data
        }),
        updateProduct: (id, u) => api.put(`/admin/products/${id}`, u).then(res => {
            const idx = products.value.findIndex(p => p.id === id)
            if (idx !== -1) products.value[idx] = { ...products.value[idx], ...res.data }
            return res.data
        }),
        deleteProduct: (id) => api.delete(`/admin/products/${id}`).then(() => {
            products.value = products.value.filter(p => p.id !== id)
        }),

        // ── Combos ──
        addCombo: (c) => api.post('/admin/combos', c).then(res => {
            combos.value.push(res.data); return res.data
        }),
        updateCombo: (id, u) => api.put(`/admin/combos/${id}`, u).then(res => {
            const idx = combos.value.findIndex(c => c.id === id)
            if (idx !== -1) combos.value[idx] = { ...combos.value[idx], ...res.data }
            return res.data
        }),
        deleteCombo: (id) => api.delete(`/admin/combos/${id}`).then(() => {
            combos.value = combos.value.filter(c => c.id !== id)
        }),

        // ── Sliders ──
        addSlider: (s) => api.post('/admin/sliders', s).then(res => {
            sliders.value.push(res.data); return res.data
        }),
        updateSlider: (id, u) => api.put(`/admin/sliders/${id}`, u).then(res => {
            const idx = sliders.value.findIndex(s => s.id === id)
            if (idx !== -1) sliders.value[idx] = { ...sliders.value[idx], ...res.data }
            return res.data
        }),
        deleteSlider: (id) => api.delete(`/admin/sliders/${id}`).then(() => {
            sliders.value = sliders.value.filter(s => s.id !== id)
        }),

        // ── Staff ──
        addStaff: (s) => api.post('/admin/staff', s).then(res => {
            staff.value.push(res.data); return res.data
        }),
        updateStaff: (id, u) => api.put(`/admin/staff/${id}`, u).then(res => {
            const idx = staff.value.findIndex(s => s.id === id)
            if (idx !== -1) staff.value[idx] = { ...staff.value[idx], ...res.data }
            return res.data
        }),
        deleteStaff: (id) => api.delete(`/admin/staff/${id}`).then(() => {
            staff.value = staff.value.filter(s => s.id !== id)
        }),

        // ── Promo Codes ──
        addPromoCode: (p) => api.post('/admin/promo-codes', p).then(res => {
            promoCodes.value.push(res.data); return res.data
        }),
        updatePromoCode: (id, u) => api.put(`/admin/promo-codes/${id}`, u).then(res => {
            const idx = promoCodes.value.findIndex(p => p.id === id)
            if (idx !== -1) promoCodes.value[idx] = { ...promoCodes.value[idx], ...res.data }
            return res.data
        }),
        deletePromoCode: (id) => api.delete(`/admin/promo-codes/${id}`).then(() => {
            promoCodes.value = promoCodes.value.filter(p => p.id !== id)
        }),

        // ── Helpers ──
        getProductById: (id) => products.value.find(p => p.id === Number(id)),
        getProductsByCategory: (id) => activeProducts.value.filter(p => p.category_id === id),
    }
}