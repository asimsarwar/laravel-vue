import { defineStore } from 'pinia';
import userService from '../services/userService';

export const useUserStore = defineStore('userStore', {
    state: () => ({
        users: [],
        isLoading: false,
        error: null
    }),

    actions: {
        getErrorMessage(err) {
            if (err.response && err.response.data) {
                const data = err.response.data;
                if (data.errors) {
                    const firstErrorField = Object.keys(data.errors)[0];
                    if (firstErrorField && data.errors[firstErrorField].length > 0) {
                        return data.errors[firstErrorField][0];
                    }
                }
                return data.message || 'An error occurred';
            }
            return err.message || 'Failed to process request';
        },

        async fetchUsers() {
            this.isLoading = true;
            this.error = null; // Clear any old errors!
            try {
                const data = await userService.getUsers();
                this.users = data.users;
            } catch (err) {
                this.error = this.getErrorMessage(err);
            } finally {
                this.isLoading = false;
            }
        },

        async addUser(userData) {
            this.isLoading = true;
            this.error = null;
            try {
                await userService.createUser(userData);
                await this.fetchUsers();
            } catch (err) {
                this.error = this.getErrorMessage(err);
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        async editUser(id, userData) {
            this.isLoading = true;
            this.error = null;
            try {
                const response = await userService.updateUser(id, userData);
                const updatedUser = response.user;
                const index = this.users.findIndex(u => u.id === id);
                if (index !== -1) {
                    this.users[index] = { ...this.users[index], ...updatedUser };
                }
            } catch (err) {
                this.error = this.getErrorMessage(err);
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        async removeUser(id) {
            this.isLoading = true;
            this.error = null;
            try {
                await userService.deleteUser(id);
                this.users = this.users.filter(user => user.id !== id);
            } catch (err) {
                this.error = this.getErrorMessage(err);
            } finally {
                this.isLoading = false;
            }
        }
    }
});
