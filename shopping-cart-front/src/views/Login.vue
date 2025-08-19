<template>
  <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
    <form @submit.prevent="handleLogin" class="space-y-4">
      <div>
        <label class="block text-gray-700 mb-2">Email</label>
        <input
          v-model="form.email"
          type="email"
          required
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
          :class="{ 'border-red-500': errors.email }"
        >
        <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email[0] }}</p>
      </div>
      <div>
        <label class="block text-gray-700 mb-2">Password</label>
        <input
          v-model="form.password"
          type="password"
          required
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
          :class="{ 'border-red-500': errors.password }"
        >
        <p v-if="errors.password" class="text-red-500 text-sm mt-1">{{ errors.password[0] }}</p>
      </div>
      <button
        type="submit"
        :disabled="authStore.isLoading"
        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
      >
        {{ authStore.isLoading ? 'Logging in...' : 'Login' }}
      </button>
    </form>
    <p class="text-center mt-4">
      Don't have an account?
      <RouterLink to="/register" class="text-blue-600 hover:underline">Register</RouterLink>
    </p>
  </div>
</template>
<script setup>
import {reactive, ref} from 'vue'
import {useRouter} from 'vue-router'
import {useAuthStore} from '@/stores/auth'
import {useCartStore} from '@/stores/cart'

import {toast} from "vue3-toastify";

const router = useRouter()
const authStore = useAuthStore()
const cartStore = useCartStore()

const form = reactive({
  email: '',
  password: ''
})
const errors = ref({})
const handleLogin = async () => {
  errors.value = {}
  try {
    await authStore.login(form)
    await cartStore.fetchCart()
    toast.success('Logged in successfully!')
    router.push('/products')
  } catch (error) {
    if (error.errors) {
      errors.value = error.errors
    } else {
      toast.error(error.message || 'Login failed')
    }
  }
}
</script>
