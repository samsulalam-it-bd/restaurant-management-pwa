import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { useAppData } from '@/composables/useAppData'

export const useCartStore = defineStore('cart', () => {
    const { settings } = useAppData()

    // ✅ MED-04 FIX: Sanitize cart items from localStorage (prevents XSS/malicious injection)
    const parseCartItems = (raw) => {
        try {
            const items = JSON.parse(raw)
            if (!Array.isArray(items)) return []
            return items.filter(i =>
                i && typeof i.id !== 'undefined' &&
                Number.isFinite(Number(i.price)) && Number(i.price) >= 0 &&
                Number.isFinite(Number(i.quantity)) && Number(i.quantity) > 0
            ).map(i => ({
                id: i.id,
                name: String(i.name || '').substring(0, 200),
                price: Number(i.price),
                image: i.image || null,
                quantity: Math.min(Number(i.quantity) || 1, 100), // max 100 per item
                size: i.size || null,
                addons: Array.isArray(i.addons) ? i.addons : [],
                notes: String(i.notes || '').substring(0, 500),
                type: i.type || 'product'
            }))
        } catch { return [] }
    }
    const items = ref(parseCartItems(localStorage.getItem('cart_items')))

    const isOverlayOpen = ref(false)

    // ✅ হেল্পার ফাংশন: ডাটা সেভ করার জন্য
    const syncStorage = () => {
        localStorage.setItem('cart_items', JSON.stringify(items.value))
    }

    const addItem = (product) => {
        const existing = items.value.find(i => i.id === product.id && i.type === (product.type || 'product'))
        if (existing) {
            existing.quantity += (product.quantity || 1)
        } else {
            items.value.push({
                id: product.id,
                productId: product.productId || product.id, // ✅ AUDIT FIX: preserve original DB id
                name: product.name,
                price: Number(product.price),
                image: product.image || null,
                quantity: product.quantity || 1,
                type: product.type || 'product', // ✅ BUG-01 FIX: preserve type (product/combo)
                size: product.size || null,
                addons: Array.isArray(product.addons) ? product.addons : [],
                notes: String(product.notes || '').substring(0, 500),
            })
        }
        syncStorage() // ✅ পরিবর্তনের সাথে সাথে সেভ করো
    }

    const removeItem = (id) => {
        items.value = items.value.filter(i => i.id !== id)
        syncStorage() // ✅ ডিলিট করলেও সেভ করো
    }

    const updateQuantity = (id, delta) => {
        const item = items.value.find(i => i.id === id)
        if (item) {
            item.quantity += delta
            if (item.quantity <= 0) {
                removeItem(id) // removeItem ফাংশন অটোমেটিক সেভ করে দেবে
            } else {
                syncStorage() // ✅ আপডেট করলেও সেভ করো
            }
        }
    }

    const clearCart = () => {
        items.value = []
        isOverlayOpen.value = false
        localStorage.removeItem('cart_items') // ✅ স্টোরেজ থেকেও মুছে ফেলো
    }

    const toggleOverlay = () => {
        isOverlayOpen.value = !isOverlayOpen.value
    }

    // Calculations
    const cartCount = computed(() => items.value.reduce((sum, i) => sum + (Number(i.quantity) || 0), 0))
    const subtotal = computed(() => items.value.reduce((sum, i) => sum + (Number(i.price) || 0) * (Number(i.quantity) || 0), 0))
    const vatRate = computed(() => (Number(settings.value?.tax_percentage) || 15) / 100)
    const vat = computed(() => subtotal.value * vatRate.value)
    const deliveryFee = computed(() => {
        const freeDeliveryMin = Number(settings.value?.free_delivery_min) || 50
        const fee = Number(settings.value?.delivery_fee) || 12
        return subtotal.value >= freeDeliveryMin ? 0 : fee
    })
    const total = computed(() => Number(subtotal.value) + Number(vat.value) + Number(deliveryFee.value))

    return {
        items,
        isOverlayOpen,
        addItem,
        removeItem,
        updateQuantity,
        clearCart,
        toggleOverlay,
        cartCount,
        subtotal,
        vat,
        deliveryFee,
        total
    }
})