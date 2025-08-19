<template>
  <Navbar/>
  <div class="text-center ">
    <h1 class="text-4xl font-bold mb-8">
      Welcome to shop cart
    </h1>
    <p class="text-xl text-gray-600 mb-8">
      Your one stop for everything !
    </p>
    <div class="space-x-4">
      <RouterLink to="/products"
                  class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 inline-block"
      >Shop now
      </RouterLink>
      <RouterLink
        v-if="!authStore.isAuthenticated"
        to="/register"
                  class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 inline-block"
                  >
        Sign up
      </RouterLink>
    </div>
  </div>
</template>

<script setup>
import {useAuthStore} from "@/stores/auth.js";
import Navbar from "@/components/Navbar.vue";

const authStore = useAuthStore()
</script>
