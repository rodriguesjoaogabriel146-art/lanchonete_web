import { api } from "boot/axios";

const resource = "/auth";

export default {
  login(payload) {
    return api.post(`${resource}/login`, payload);
  },

  logout() {
    return api.post(`${resource}/logout`);
  },

  getUser() {
    return api.get(`${resource}/user`);
  },

  rememberPassword(payload) {
    return api.post(`${resource}/remember-password`, payload);
  },

  resetPassword(payload) {
    return api.put(`${resource}/reset-password`, payload);
  },
};