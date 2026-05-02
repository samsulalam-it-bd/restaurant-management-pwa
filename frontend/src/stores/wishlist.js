import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useWishlistStore = defineStore('wishlist', () => {
  const items = ref(JSON.parse(localStorage.getItem('wishlist_items') || '[]'))

  const isInWishlist = (id) => items.value.some(i => i.id === id)

  const toggleWishlist = (product) => {
    const index = items.value.findIndex(i => i.id === product.id)
    if (index === -1) {
      items.value.push({
        id: product.id,
        name: product.name_ar || product.name,
        price: product.sale_price || product.regular_price || product.price,
        image: product.primary_image || product.image,
        category_id: product.category_id
      })
    } else {
      items.value.splice(index, 1)
    }
    localStorage.setItem('wishlist_items', JSON.stringify(items.value))
  }

  const removeItem = (id) => {
    items.value = items.value.filter(i => i.id !== id)
    localStorage.setItem('wishlist_items', JSON.stringify(items.value))
  }

  const wishlistCount = computed(() => items.value.length)

  return { items, isInWishlist, toggleWishlist, removeItem, wishlistCount }
})
