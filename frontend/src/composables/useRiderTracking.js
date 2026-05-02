// src/composables/useRiderTracking.js
import { ref } from 'vue'
import { db } from '@/firebase'
import { doc, setDoc, serverTimestamp } from 'firebase/firestore'

export function useRiderTracking() {
    const isTracking = ref(false)
    const watchId = ref(null)
    const lastLocation = ref(null)

    const startTracking = (riderId, orderId) => {
        if (!db) {
            console.error("Firebase not initialized. Cannot start tracking.");
            return;
        }

        if (!navigator.geolocation) {
            alert("Geolocation is not supported by your browser");
            return;
        }

        isTracking.value = true;
        
        // Watch position updates
        watchId.value = navigator.geolocation.watchPosition(
            (position) => {
                const { latitude, longitude, heading, speed } = position.coords;
                lastLocation.value = { latitude, longitude };

                // Update Firestore
                const riderRef = doc(db, 'active_deliveries', `order_${orderId}`);
                setDoc(riderRef, {
                    rider_id: riderId,
                    order_id: orderId,
                    latitude,
                    longitude,
                    heading: heading || 0,
                    speed: speed || 0,
                    updated_at: serverTimestamp()
                }, { merge: true });

                console.log(`📍 Location Updated for Order ${orderId}: ${latitude}, ${longitude}`);
            },
            (error) => {
                console.error("Geolocation error:", error);
            },
            {
                enableHighAccuracy: true,
                timeout: 5000,
                maximumAge: 0
            }
        );
    };

    const stopTracking = () => {
        if (watchId.value) {
            navigator.geolocation.clearWatch(watchId.value);
            watchId.value = null;
        }
        isTracking.value = false;
        console.log("🛑 Tracking Stopped");
    };

    return {
        isTracking,
        lastLocation,
        startTracking,
        stopTracking
    }
}
