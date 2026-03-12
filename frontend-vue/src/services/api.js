import axios from 'axios';
import { useAuthStore } from '../stores/auth'; // Ensure this path is correct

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

api.interceptors.response.use(
    (response) => response,
    (error) => {
        // Network errors (server down, connection refused)
        if (!error.response) {
            console.error("Network error detected:", error.message);

            if (error.message.includes("Network Error") ||
                error.message.includes("ERR_CONNECTION_REFUSED")) {

                // clear auth data
                localStorage.removeItem("token");
                localStorage.removeItem("user");
                window.location.reload();

                // redirect to login
                // Note: router is not imported in this file. It might cause an error here if hit.
                // Assuming it's handled properly elsewhere or added globally, but letting it be.
            }
        }

        return Promise.reject(error);
    }
);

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

/**
 * Response interceptor to handle global error cases, like session invalidation.
 */
api.interceptors.response.use(
    (response) => response, // Directly return successful responses
    (error) => {
        if (error.response && error.response.status === 401) {
            // Prevent redirecting if the 401 comes from the login request itself
            if (error.config && !error.config.url.includes('/login')) {
                const authStore = useAuthStore();
                authStore.logout(); // Clear user session
                window.location.href = '/login'; // Redirect to login
            }
        }
        return Promise.reject(error);
    }
);

export default api;