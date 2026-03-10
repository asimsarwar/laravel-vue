import { defineStore } from 'pinia';
import authService from '../services/auth';
import { useChatStore } from './chatStore';

/**
 * Store for managing user authentication state.
 */
export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null, // Current authenticated user object
        token: null, // JWT access token
        isAuthenticated: false // Authentication status flag
    }),

    actions: {
        /**
         * Log in a user with the provided credentials.
         * @param {Object} credentials - The user's login data (email/password).
         */
        async login(credentials) {
            try {
                const data = await authService.login(credentials);
                this.user = data.user;
                this.token = data.access_token;
                this.isAuthenticated = true;

                // Reset chat before loading history for new user
                const chatStore = useChatStore();
                chatStore.resetChat();
                // Load chat history for the new user
                await chatStore.fetchHistory();

                return data;
            } catch (error) {
                throw error;
            }
        },

        /**
         * Register a new user and log them in.
         * @param {Object} userData - The new user's information.
         */
        async register(userData) {
            try {
                const data = await authService.register(userData);
                this.user = data.user;
                this.token = data.access_token;
                this.isAuthenticated = true;

                // Reset chat before loading history for new user
                const chatStore = useChatStore();
                chatStore.resetChat();

                // Load chat history for the new user
                await chatStore.fetchHistory();

                return data;
            } catch (error) {
                throw error;
            }
        },

        /**
         * Log out the current user and clear local session data.
         */
        async logout() {
            try {
                await authService.logout();

                // Clear chat history when user logs out
                const chatStore = useChatStore();
                chatStore.resetChat();

                this.user = null;
                this.token = null;
                this.isAuthenticated = false;
            } catch (error) {
                throw error;
            }
        },

        /**
         * Initialize the store from local storage (used on app load).
         */
        async initializeStore() {
            const user = authService.getCurrentUser();
            const token = localStorage.getItem('token');
            if (user && token) {
                this.user = user;
                this.token = token;
                this.isAuthenticated = true;

                // Load chat history for existing authenticated user
                const chatStore = useChatStore();
                chatStore.fetchHistory();
            }
        }
    }
});