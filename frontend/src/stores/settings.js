// src/stores/settings.js
import { defineStore } from 'pinia'
import { computed } from 'vue'
import { useAppData } from '@/composables/useAppData'

export const useSettingsStore = defineStore('settings', () => {
    const appData = useAppData()

    // Computed getters from appData.settings
    const siteName = computed(() => appData.settings.value.siteName)
    const logo = computed(() => appData.settings.value.logo)
    const primaryColor = computed(() => appData.settings.value.primaryColor)
    const whatsappNumber = computed(() => appData.settings.value.whatsappNumber)
    const deliveryRadius = computed(() => appData.settings.value.deliveryRadius)
    const vatPercent = computed(() => appData.settings.value.vatPercent)
    const deliveryFee = computed(() => appData.settings.value.deliveryFee)
    const freeDeliveryMin = computed(() => appData.settings.value.freeDeliveryMin)

    // Helper: Check if location is within delivery radius
    const isWithinDeliveryRadius = (userLat, userLng, restaurantLat = 24.7136, restaurantLng = 46.6753) => {
        // Haversine formula for distance calculation
        const R = 6371 // Earth's radius in km
        const dLat = (userLat - restaurantLat) * Math.PI / 180
        const dLng = (userLng - restaurantLng) * Math.PI / 180
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(restaurantLat * Math.PI / 180) * Math.cos(userLat * Math.PI / 180) *
            Math.sin(dLng / 2) * Math.sin(dLng / 2)
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))
        const distance = R * c
        return distance <= deliveryRadius.value
    }

    return {
        siteName,
        logo,
        primaryColor,
        whatsappNumber,
        deliveryRadius,
        vatPercent,
        deliveryFee,
        freeDeliveryMin,
        isWithinDeliveryRadius
    }
})