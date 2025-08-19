<template>
  <div>
    <h1 class="text-3xl font-bold mb-8">Products</h1>
    <div  class="space-y-6">
      <!-- Cart Items -->
      <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
          <div v-for="item in cartStore.items" :key="item.id"
               class="flex items-center justify-between border-b pb-4 mb-4 last:border-b-0 last:mb-0">
            <div class="flex items-center space-x-4">
              <img :src="item.product.image_url" :alt="item.product.name"
                   class="w-16 h-16 object-cover rounded">
              <div>
                <h3 class="font-semibold">{{ item.product.name }}</h3>
                <p class="text-gray-600">${{ item.price }}</p>
              </div>
            </div>
            <div class="flex items-center space-x-4">
              <div class="flex items-center space-x-2">
                <button @click="updateQuantity(item.id, item.quantity - 1)"
                        :disabled="item.quantity <= 1"
                        class="bg-gray-200 px-2 py-1 rounded disabled:opacity-50">
                  -
                </button>
                <span class="px-3">{{ item.quantity }}</span>
                <button @click="updateQuantity(item.id, item.quantity + 1)"
                        class="bg-gray-200 px-2 py-1 rounded">
                  +
                </button>
              </div>
              <span class="font-semibold">${{ item.subtotal }}</span>
              <button @click="removeItem(item.id)"
                      class="text-red-600 hover:text-red-800">
                Remove
              </button>
            </div>
          </div>
        </div>
      </div><!-- Cart Summary -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center text-xl font-bold mb-4">
          <span>Total: ${{ cartStore.total }}</span>
        </div>
        <div class="flex space-x-4">
          <button @click="clearCart"
                  class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">
            Clear Cart
          </button>
          <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 flex-1">
            Proceed to Checkout
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { onMounted } from 'vue'
import { useCartStore } from '@/stores/cart'
import {toast} from "vue3-toastify";
const cartStore = useCartStore()

onMounted(() => {
  cartStore.fetchCart()
})
const updateQuantity = async (itemId, newQuantity) => {
  if (newQuantity < 1) return
  try {
    await cartStore.updateCartItem(itemId, newQuantity)
    toast.success('Cart updated')
  } catch (error) {
    toast.error(error.message || 'Failed to update cart')
  }
}
const removeItem = async (itemId) => {
  try {
    await cartStore.removeFromCart(itemId)
    toast.success('Item removed from cart')

  } catch (error) {
    toast.error('Failed to remove item')
  }
}
const clearCart = async () => {
  if (confirm('Are you sure you want to clear your cart?')) {
    try {
      await cartStore.clearCart()
      toast.success('Cart cleared')
    } catch (error) {
      toast.error('Failed to clear cart')
    }
  }
}
</script>
