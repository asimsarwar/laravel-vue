import api from "./api";

/**
 * Service for handling user authentication and session persistence.
 */
export default {
    /**
     * Register a new user and store the returned token.
     * @param {Object} userData - Registration details.
     */
    async register(userData) {
        const response = await api.post("/register", userData);
        if (response.data.access_token) {
            localStorage.setItem("token", response.data.access_token);
            localStorage.setItem("user", JSON.stringify(response.data.user));
        }
        return response.data;
    },

    /**
     * Log in a user and store the returned token.
     * @param {Object} credentials - Login credentials (email, password).
     */
    async login(credentials) {
        const response = await api.post("/login", credentials);
        if (response.data.access_token) {
            localStorage.setItem("token", response.data.access_token);
            localStorage.setItem("user", JSON.stringify(response.data.user));
        }
        return response.data;
    },

    /**
     * Log out the user and clear local storage session data.
     */
    async logout() {
        await api.post("/logout");
        localStorage.removeItem("token");
        localStorage.removeItem("user");
    },

    /**
     * Retrieve the current user object from local storage.
     */
    getCurrentUser() {
        return JSON.parse(localStorage.getItem("user"));
    },

    /**
     * Check if a valid token exists in local storage.
     */
    isLoggedIn() {
        return !!localStorage.getItem("token");
    }
};