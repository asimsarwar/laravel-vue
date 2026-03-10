import { defineStore } from "pinia";
import demo_api from "../services/demo_api";

export const useDemoStore = defineStore("demo", {
    state: () => ({
        users: [],
        loading: false,
        error: null,
    }),

    getters: {
        getUsersData: (state) => state.users,
    },

    actions: {
        async fetchUsers() {
            this.loading = true;
            this.error = null;
            try {
                const response = await demo_api.fetchUsersData();
                this.users = response.data;
            } catch (error) {
                this.error = error;
                console.error("Failed to fetch demo users:", error);
            } finally {
                this.loading = false;
            }
        },
    },
});
