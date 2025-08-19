import {defineStore} from "pinia";
import api from "@/plugins/axios.js";

export const useAuthStore = defineStore("auth",{
  state: ()=>({
    user : JSON.parse(localStorage.getItem("user")) || null ,
    token : localStorage.getItem("auth_token") || null ,
    isLoading : false

  }),
  getters: {
    isAuthenticated : (state)=>!!state.token ,
    userName : (state)=>state.username?.name || ''
  },
  actions: {
    async register (userData ){
      this.isLoading = true;
      try {
        const response = await api.post("/register", userData);
        this.setAuthData(response.data);
        return response.data ;
      }catch(error){
        throw error.response?.data || error
      }finally {
        this.isLoading = false;
      }
    },
    async login (credentials ){
      this.isLoading = true;
      try{
        const response = await api.post("/login", credentials);
        this.setAuthData(response.data);
        return response.data  ;
      }catch(error){
        //throw error.response?.data || error
        console.log(error.response?.data)
      }
      finally {
        this.isLoading = false;
      }
    },
    async logout (){
      try{
        await api.post("/logout");

      }catch(error){
        console.log(error);
      }finally {
        this.clearAuthData();
      }
    },
    setAuthData (data ){
      this.user = data.user;
      this.token = data.token;
      localStorage.setItem("user", JSON.stringify(data.user));
      localStorage.setItem("auth_token" , data.token );
    },
    clearAuthData (){
      this.user = null  ;
      this.token = null ;
      localStorage.removeItem("user");
      localStorage.removeItem("auth_token");
    }
  }
})
