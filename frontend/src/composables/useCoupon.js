import { ref, watch } from 'vue'
import { useAppData } from './useAppData'

const appliedCoupon = ref(null)
const status = ref({ type: '', message: '' })

// Initialize from localStorage on first load
try {
    const saved = localStorage.getItem('applied_coupon')
    if (saved) {
        appliedCoupon.value = JSON.parse(saved)
    } else {
        // Fallback: Check if there's a pending PWA install coupon
        const pwaCode = localStorage.getItem('pwa_install_coupon')
        if (pwaCode) {
            // We can't fully validate here yet because useAppData hasn't run inside the script top-level
            // But we can set a flag or handle it inside the export function
        }
    }
} catch {}

export function useCoupon() {
    const { promoCodes, settings } = useAppData()

    /**
     * Apply a coupon code with full validation
     */
    const applyCoupon = (code) => {
        if (!code || !code.trim()) {
            status.value = { type: 'error', message: 'يرجى إدخال كود القسيمة' }
            return false
        }

        const upperCode = code.trim().toUpperCase()

        // 1. Search in promoCodes database
        let coupon = promoCodes.value.find(
            c => c.code.toUpperCase() === upperCode && c.is_active
        )

        // 2. Fallback: check PWA install coupon from settings
        if (!coupon) {
            const pwaCoupon = settings.value?.pwa_install_coupon
            if (pwaCoupon && pwaCoupon.code && pwaCoupon.code.toUpperCase() === upperCode) {
                coupon = { ...pwaCoupon, is_active: true, max_usage: 0, used_count: 0 }
            }
        }

        if (!coupon) {
            status.value = { type: 'error', message: '❌ الكود غير صحيح أو غير مفعّل' }
            return false
        }

        // Check expiry date
        if (coupon.expires_at && new Date(coupon.expires_at) < new Date()) {
            status.value = { type: 'error', message: '⏰ انتهت صلاحية هذا الكوبون' }
            return false
        }
        // Also check 'expiry' field (both field names supported)
        if (coupon.expiry && new Date(coupon.expiry) < new Date()) {
            status.value = { type: 'error', message: '⏰ انتهت صلاحية هذا الكوبون' }
            return false
        }

        // Check usage limit
        if (coupon.max_usage > 0 && (coupon.used_count || 0) >= coupon.max_usage) {
            status.value = { type: 'error', message: '⚠️ تم استنفاد الحد الأقصى لاستخدام هذا الكوبون' }
            return false
        }

        appliedCoupon.value = coupon
        localStorage.setItem('applied_coupon', JSON.stringify(coupon))
        status.value = {
            type: 'success',
            message: coupon.min_order > 0
                ? `✅ تم تطبيق الكوبون! الخصم على الطلبات فوق ${coupon.min_order} ر.س`
                : '✅ تم تطبيق الكوبون بنجاح!'
        }
        return true
    }

    const removeCoupon = () => {
        appliedCoupon.value = null
        localStorage.removeItem('applied_coupon')
        status.value = { type: 'info', message: 'تمت إزالة الكوبون' }
    }

    /**
     * Calculate discount amount for a given subtotal.
     * Returns 0 if min_order not reached.
     * Returns fixed SAR or percentage discount.
     */
    const calculateDiscount = (subtotal) => {
        if (!appliedCoupon.value) return 0

        const { discount, type, min_order } = appliedCoupon.value
        const minOrder = Number(min_order) || 0
        const discountVal = Number(discount) || 0
        const sub = Number(subtotal) || 0

        // Minimum order not reached → no discount
        if (minOrder > 0 && sub < minOrder) return 0

        if (type === 'percent') {
            return Math.min((sub * discountVal) / 100, sub) // Cap at subtotal
        } else {
            // Fixed: 'fixed' or anything else
            return Math.min(discountVal, sub) // Cap at subtotal
        }
    }

    /**
     * Show a user-friendly message about why the coupon doesn't apply yet
     */
    const getDiscountStatus = (subtotal) => {
        if (!appliedCoupon.value) return null
        const { min_order, discount, type, code } = appliedCoupon.value
        const minOrder = Number(min_order) || 0
        const sub = Number(subtotal) || 0

        if (minOrder > 0 && sub < minOrder) {
            const remaining = (minOrder - sub).toFixed(2)
            return { 
                type: 'warning', 
                message: `أضف ${remaining} ر.س أخرى للحصول على الخصم` 
            }
        }
        return { type: 'success', message: `تم تطبيق خصم ${discount}${type === 'percent' ? '%' : ' ر.س'}` }
    }

    // ── Auto Apply PWA Coupon ──
    watch(settings, (newSettings) => {
        const pwaCode = localStorage.getItem('pwa_install_coupon')
        if (pwaCode && !appliedCoupon.value && newSettings?.pwa_install_coupon) {
            applyCoupon(pwaCode)
            localStorage.removeItem('pwa_install_coupon') 
        }
    }, { immediate: true })

    return { appliedCoupon, status, applyCoupon, removeCoupon, calculateDiscount, getDiscountStatus }
}