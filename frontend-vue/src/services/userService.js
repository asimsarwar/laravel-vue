import api from './api';

/**
 * Service for administrative user management CRUD operations.
 */
export default {
    /**
     * Fetch all users.
     */
    async getUsers() {
        const response = await api.get('/users');
        return response.data;
    },

    /**
     * Search for a user by ID.
     * @param {number} id - User ID.
     */
    async getUserById(id) {
        const response = await api.get(`/users/${id}`);
        return response.data;
    },

    /**
     * Create a new user account.
     * @param {Object} userData - User details.
     */
    async createUser(userData) {
        const response = await api.post('/users', userData);
        console.log(response.data);
        return response.data;
    },

    /**
     * Update an existing user's details.
     * @param {number} id - User ID.
     * @param {Object} userData - New user data.
     */
    async updateUser(id, userData) {
        const response = await api.put(`/users/${id}`, userData);
        return response.data;
    },

    /**
     * Remove a user account.
     * @param {number} id - User ID.
     */
    async deleteUser(id) {
        const response = await api.delete(`/users/${id}`);
        return response.data;
    }
};
