import { defineStore } from "pinia";
import { api } from "boot/axios";
import AuthRepository from "src/repository/AuthRepository";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: {
      name: "",
      id: null,
      email: "",
      role: ""
    },
    token: "",
    isAuthenticated: false,
  }),

  getters: {},

  actions: {
    async init() {
      const token = window.localStorage.getItem("token");

      if (token) {
        this.setToken(token);
        await this.getUser();
      } else {
        this.resetStore();
      }
    },

    async doLogin(payload) {
      const response = await AuthRepository.login(payload);

      // Se AuthRepository já usa axios.post(...)
      const accessToken = response.data.access_token;

      // Monta o Bearer corretamente
      const token = `Bearer ${accessToken}`;

      this.setToken(token);
      await this.getUser();
    },


    doLogout() {
      AuthRepository.logout();
      this.resetStore();
    },

    resetStore() {
      this.removeToken();
      this.removeUser();
    },

    async getUser() {
      await AuthRepository.getUser()
        .then((response) => {
          this.setUser(response.data); // pega o payload certo
          console.log("Get User: ", response.data);
        })
        .catch((error) => {
          console.log("Get User: " + error);
        });
    },

    setUser(user) {
      this.user = user;
    },

    removeUser() {
      this.user = {};
    },

    setToken(token) {
      this.token = token;
      this.isAuthenticated = true;
      api.defaults.headers.common.Authorization = token;
      window.localStorage.setItem("token", token);
    },

    removeToken() {
      this.token = "";
      this.isAuthenticated = false;
      api.defaults.headers.common.Authorization = "";
      window.localStorage.setItem("token", "");
    },

    // hasPermission(permission) {
    //   const user = this.user;

    //   if (user == undefined || user == null) {
    //     return false;
    //   }

    //   if (user.all_permissions == undefined || user.all_permissions == null) {
    //     return false;
    //   }

    //   return user.all_permissions.includes(permission);
    //},
  },
});