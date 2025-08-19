import {defineStore} from "pinia";
import api from "@/plugins/axios.js";

export const useProductStore = defineStore("products", {
  state: () => ({
    products: [],
    isLoading: false,
    error: null,
  }),
  getters: {
    getProductById : (state) =>(id)=>{
      return state.products.find(product => product.id === parseInt(id))
    }
  },
  actions: {
    async fetchProducts (){
      this.isLoading = true;
      this.error   = null ;
      try {
        const response = await api.get("/products");
        this.products = response.data;
      }catch(error){
        this.error = error.response?.data?.message  || "Failed to fetch products";
        throw error;
      }
      finally {
        this.isLoading = false;
      }
    },
    async fetchProduct(id){
      try {
        const response = await api.post(`/products/${id}`);
        return response.data
      }catch (error){
        throw error.response?.data || error
      }
    }
  }
})
