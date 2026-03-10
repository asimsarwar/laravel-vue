import axios from 'axios';

/**
 * Axios instance configured for the application API.
 * Includes base URL from environment variables and default headers.
 */
const api = axios.create({
    baseURL: process.env.VUE_APP_API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
    }
});

/**
 * Request interceptor to attach authentication tokens and guest identifiers.
 */
api.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }

        const guestId = localStorage.getItem('guest_id');
        if (guestId) {
            config.headers['X-Guest-ID'] = guestId;
        }

        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export default api;