import { api } from 'boot/axios'; // importa a instância configurada

const resource = '/pedidos';

export default {
  async getAll(params = {}) {
    return api.get(resource, { params });
  },

  async getById(id) {
    return api.get(`${resource}/${id}`);
  },

  async create(data) {
    return api.post(resource, data);
  },

  async update(id, data) {
    return api.put(`${resource}/${id}`, data);
  },

  async delete(id) {
    return api.delete(`${resource}/${id}`);
  },
};
