import { api } from 'boot/axios'

const resource = '/status';

export default {
    async index(params = {}) {
        return api.get(resource, { params });
    },
}