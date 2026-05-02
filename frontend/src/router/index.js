import { createRouter, createWebHistory } from 'vue-router'

const routes = [
    // --- Frontend Routes (User App) ---
    {
        path: '/',
        name: 'Home',
        component: () => import('@/views/Home.vue')
    },
    {
        path: '/menu',
        name: 'Menu',
        component: () => import('@/views/Menu.vue')
    },
    {
        path: '/product/:id',
        name: 'ProductDetail',
        component: () => import('@/views/ProductDetail.vue'),
        props: true
    },
    {
        path: '/cart',
        name: 'Cart',
        component: () => import('@/views/Cart.vue')
    },
    {
        path: '/checkout',
        name: 'Checkout',
        component: () => import('@/views/Checkout.vue')
    },
    {
        path: '/order-success',
        name: 'OrderSuccess',
        component: () => import('@/views/OrderSuccess.vue')
    },
    {
      path: '/wishlist',
      name: 'Wishlist',
      component: () => import('../views/Wishlist.vue')
    },
    {
        path: '/orders',
        name: 'Orders',
        component: () => import('@/views/Orders.vue')
    },
    {
        path: '/tracking',
        name: 'OrderTracking',
        component: () => import('@/views/OrderTracking.vue')
    },
    {
        path: '/profile',
        name: 'Profile',
        component: () => import('@/views/Profile.vue')
    },
    {
        path: '/wishlist',
        name: 'Wishlist',
        component: () => import('@/views/Wishlist.vue')
    },

    // --- Admin Login Route ---
    {
        path: '/admin/login',
        name: 'AdminLogin',
        component: () => import('@/views/admin/Login.vue'),
        meta: { guestOnly: true }
    },

    // --- Admin Panel Routes (Nested) ---
    {
        path: '/admin',
        component: () => import('@/views/admin/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'AdminDashboard', component: () => import('@/views/admin/Dashboard.vue') },
            { path: 'products', name: 'AdminProducts', component: () => import('@/views/admin/Products.vue') },
            { path: 'orders', name: 'AdminOrders', component: () => import('@/views/admin/Orders.vue') },
            { path: 'settings', name: 'AdminSettings', component: () => import('@/views/admin/Settings.vue') },
            { path: 'sliders', name: 'AdminSliders', component: () => import('@/views/admin/Sliders.vue') },
            { path: 'categories', name: 'AdminCategories', component: () => import('@/views/admin/Categories.vue') },
            { path: 'combos', name: 'AdminCombos', component: () => import('@/views/admin/Combos.vue') },
            { path: 'users', name: 'AdminUsers', component: () => import('@/views/admin/Users.vue') },
            { path: 'whatsapp', name: 'AdminWhatsApp', component: () => import('@/views/admin/WhatsApp.vue') },
            { path: 'promo-codes', name: 'AdminPromoCodes', component: () => import('@/views/admin/PromoCodes.vue') },
            { path: 'staff', name: 'AdminStaff', component: () => import('@/views/admin/Staff.vue') },
            { path: 'notifications', name: 'AdminNotifications', component: () => import('@/views/admin/Notifications.vue') },
            { path: 'menu-layout', name: 'AdminMenuLayout', component: () => import('@/views/admin/MenuLayout.vue') },
        ]
    },

    // --- Rider App ---
    {
        path: '/rider',
        name: 'RiderApp',
        component: () => import('@/views/rider/RiderLayout.vue'),
    },

    // --- 404 Page ---
    {
        path: '/:pathMatch(.*)*',
        name: 'NotFound',
        component: () => import('@/views/NotFound.vue')
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// --- Navigation Guard ---
router.beforeEach((to, from, next) => {
    const isLoggedIn = localStorage.getItem('isAdminLoggedIn') === 'true'

    if (to.matched.some(record => record.meta.requiresAuth)) {
        if (!isLoggedIn) {
            next('/admin/login')
        } else {
            next()
        }
    } else if (to.matched.some(record => record.meta.guestOnly)) {
        if (isLoggedIn) {
            next('/admin')
        } else {
            next()
        }
    } else {
        next()
    }
})

export default router