import { ref, computed } from 'vue'

export function useNotifications() {
    const notifications = ref(JSON.parse(localStorage.getItem('notifications') || '[]'))
    const unreadCount = computed(() => notifications.value.filter(n => !n.read).length)

    const addNotification = (notif) => {
        const newNotif = { id: Date.now(), read: false, time: new Date().toISOString(), ...notif }
        notifications.value.unshift(newNotif)
        save()
    }

    const markAsRead = (id) => {
        const n = notifications.value.find(n => n.id === id)
        if (n) n.read = true
        save()
    }

    const markAllAsRead = () => {
        notifications.value.forEach(n => n.read = true)
        save()
    }

    const clearAll = () => {
        notifications.value = []
        save()
    }

    const save = () => localStorage.setItem('notifications', JSON.stringify(notifications.value))

    // Initial Mock Data removed for production

    const formatTime = (iso) => {
        const diff = Date.now() - new Date(iso).getTime()
        const mins = Math.floor(diff / 60000)
        if (mins < 60) return `${mins} دقيقة مضت`
        const hrs = Math.floor(mins / 60)
        if (hrs < 24) return `${hrs} ساعة مضت`
        return `${Math.floor(hrs / 24)} يوم مضى`
    }

    return { notifications, unreadCount, addNotification, markAsRead, markAllAsRead, clearAll, formatTime }
}