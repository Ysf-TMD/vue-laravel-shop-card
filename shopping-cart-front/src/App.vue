<template>
  <div id="app">

    <main class="container-fluid w-100 mx-auto px-4 py-8">
      <RouterView/>
    </main>
  </div>
</template>
<script setup>
import Navbar from "@/components/Navbar.vue";
import {useAuthStore} from "@/stores/auth.js";
import {useCartStore} from "@/stores/cart.js";
import {onMounted} from "vue";
const authStore = useAuthStore()
const cartStore = useCartStore()

onMounted(()=>{
  if(authStore.isAuthenticated){
    cartStore.fetchCart();
  }
})

</script>
<style>
@import url('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');
</style>
