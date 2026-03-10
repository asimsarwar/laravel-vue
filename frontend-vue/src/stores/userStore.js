import { defineStore } from 'pinia';
import userService from '../services/userService';

/**
 * Store for managing administrative user list and CRUD operations.
 */
export const useUserStore = defineStore('userStore', {
    state: () => ({
        users: [], // List of all users
        isLoading: false, // Loading state flag
        error: null // Error message
    }),

    actions: {
        /**
         * Fetch the list of users from the backend.
         */
        async fetchUsers() {
            this.isLoading = true;
            try {
                const data = await userService.getUsers();
                this.users = data.users;
            } catch (err) {
                this.error = err.message || 'Failed to fetch users';
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Add a new user and refresh the list.
         * @param {Object} userData - Data for the new user.
         */
        async addUser(userData) {
            this.isLoading = true;
            try {
                await userService.createUser(userData);
                await this.fetchUsers(); // Refresh list to get updated data
            } catch (err) {
                this.error = err.message || 'Failed to create user';
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Update an existing user's information.
         * @param {number} id - User ID to update.
         * @param {Object} userData - New user data.
         */
        async editUser(id, userData) {
            this.isLoading = true;
            try {
                await userService.updateUser(id, userData);
                await this.fetchUsers(); // Refresh list to get updated data
            } catch (err) {
                this.error = err.message || 'Failed to update user';
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Delete a user by ID.
         * @param {number} id - User ID to delete.
         */
        async removeUser(id) {
            this.isLoading = true;
            try {
                await userService.deleteUser(id);
                // Optimistically remove from state
                this.users = this.users.filter(user => user.id !== id);
            } catch (err) {
                this.error = err.message || 'Failed to delete user';
            } finally {
                this.isLoading = false;
            }
        }
    }
});
