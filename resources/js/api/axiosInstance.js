import axios from 'axios';

const instance = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept':        'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

// Attach CSRF token to every mutating request
instance.interceptors.request.use(function (config) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (token && ['post', 'put', 'patch', 'delete'].includes(config.method)) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
});

// Global response error handler
instance.interceptors.response.use(
    function (response) { return response; },
    function (error) {
        if (error.response?.status === 401) {
            window.location.href = '/login';
        }
        if (error.response?.status === 403) {
            console.error('Forbidden:', error.response.data?.message);
        }
        return Promise.reject(error);
    }
);

export default instance;
