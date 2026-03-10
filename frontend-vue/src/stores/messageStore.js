import { defineStore } from "pinia";

export const useMessageStore = defineStore("messageStore", {
    state: () => ({
        message: "No message yet",
    }),

    actions: {
        setMessage(value) {
            this.message = value;
        },
    },
});
