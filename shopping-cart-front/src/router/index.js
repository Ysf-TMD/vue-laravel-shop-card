import { createRouter, createWebHistory } from 'vue-router'

import Login from "@/views/Login.vue";
import Register from "@/views/Register.vue";
import {useAuthStore} from "@/stores/auth.js";
import Home from "@/views/Home.vue";
import Cart from "@/components/Cart.vue";
import ProductList from "@/views/ProductList.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: Home,
    },
    {
      path : "/cart",
      name : "cart",
      component : Cart ,
      meta : {
        requiresAuth : true
      }
    },
    {
      path : "/login",
      name : "login",
      component : Login,
      meta : {
        requiresAuth: true
      }
    },
    {
      path : "/register",
      name : "register",
      component : Register,
      meta : {requiresAuth: true}
    },
    {
      path : "/products",
      name : "products",
      component : ProductList,
      meta : {requiresAuth: true}
    }
  ],

})
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  if(to.meta.requiresAuth && authStore.isAuthenticated){
    next("/products");
  }else {
    next()
  }
})

export default router
