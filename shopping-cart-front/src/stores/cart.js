import {defineStore} from "pinia";
import api from "@/plugins/axios.js";

export const useCartStore = defineStore("cart", {
  state: () => ({
    items: [],
    total: 0,
    itemsCount: 0,
    isLoading: false,
  }),
  getters: {
    cartTotal : (state)=>state.total,
    cartItemsCount : (state)=>(productId)=>{
      const item = state.items.find(item=>item.product.id === parseInt(id))
      return item ? item.quantity : 0
    }
  },
  actions : {
    async fetchCart(){
      this.Loading = true;
      try{
        const response = await api.get("/cart");
        this.items = response.data.items;
        this.total = response.data.total;
        this.itemsCount = response.data.items_count ;

      }catch(error){
        console.error("Failed to fetch cart ",error);
      }finally {
        this.isLoading = false;
      }
    },
    async addToCart(productId  , quantity = 1 ){
      try {
        await api.post("/cart/add",{
          product_id: productId,
          quantity
        })
        await this.fetchCart();
        return true ;
      }catch (err){
        throw err.response?.data || err
      }
    },
    async updateCartItem(itemId , quantity ){
      try {
        await api.put(`/cart/items/${itemId}`,{
          quantity
        })
        await this.fetchCart();
      }catch(err){
        throw err.response?.data || err
      }
    },
    async removeFromCart(itemId ){
      try {
        await api.delete(`/cart/items/${itemId}`);
        await this.fetchCart();
      }catch (err){
        throw err.response?.data || err
      }
    },
    async clearCart(){
      try {
        await api.delete("/cart/clear")
        this.items= [];
        this.total = 0 ;
        this.itemsCount = 0  ;

      }catch(error){
        throw err.response?.data || err
      }
    }

  }
})
