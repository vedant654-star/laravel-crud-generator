import api from './axiosInstance';

/**
 * Generic CRUD API factory.
 * Usage: const postApi = createCrudApi('/posts');
 *        await postApi.index({ page: 1 });
 */
export function createCrudApi(endpoint) {
    return {
        index:   (params = {})   => api.get(endpoint, { params }),
        show:    (id)             => api.get(`${endpoint}/${id}`),
        store:   (data)           => api.post(endpoint, data),
        update:  (id, data)       => api.put(`${endpoint}/${id}`, data),
        destroy: (id)             => api.delete(`${endpoint}/${id}`),
    };
}

export default createCrudApi;
