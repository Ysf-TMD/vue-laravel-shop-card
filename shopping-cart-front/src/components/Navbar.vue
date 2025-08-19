<template>
  <nav class="bg-blue-600 text-white shadow-lg">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <RouterLink to="/products" class="hover:text-blue-200" >
          Products
        </RouterLink>
        <template v-if="authStore.isAuthenticated" >
          <RouterLink to="/cart" class="relative hover:text-blue-200">
            Cart
            <span v-if="cartStore.itemsCount > 0"
            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center"
            >
              {{cartStore.itemsCount}}
            </span>
          </RouterLink>
          <span class="text-blue-200">{{authStore.userName}}</span>
          <button
            @click ="handleLogout"
            class="hover:text-blue-200">
            Logout
          </button>
        </template>
        <template v-else>
          <RouterLink to="/login" class="hover:text-blue-200">Login </RouterLink>
          <RouterLink to="/register" class="hover:text-blue-200">Register </RouterLink>
        </template>
      </div>
    </div>
  </nav>
</template>
<script setup>
import {useRouter} from "vue-router";
import {useAuthStore} from "@/stores/auth.js";
import {useCartStore} from "@/stores/cart.js";
import {toast} from "vue3-toastify";

const router = useRouter()
const authStore = useAuthStore()
const cartStore = useCartStore()


const handleLogout = async () => {
  try {
    await authStore.logout()
    cartStore.$reset()
    toast.success("Logout successfully");
    router.push("/login");
  }catch(err){
    toast.error("Logout failed");
  }
}
</script>
