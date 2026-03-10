import { defineStore } from 'pinia';
import chatService from '../services/chatService';

/**
 * Store for managing chat messages and conversation state.
 */
export const useChatStore = defineStore('chat', {
    state: () => ({
        messages: [], // Array of chat messages { role, content }
        conversationId: localStorage.getItem('chat_conversation_id') || null, // Active conversation ID
        isLoading: false, // Loading state flag
        error: null // Error message
    }),

    actions: {
        /**
         * Initialize guest ID if it doesn't exist.
         */
        initGuestId() {
            chatService.getGuestId();
        },

        /**
         * Fetch chat history from the backend.
         */
        async fetchHistory() {
            this.isLoading = true;
            this.error = null;
            try {
                const data = await chatService.fetchHistory();
                // Update messages
                this.messages = data.messages || [];

                // Synchronize conversationId from backend
                if (data.conversation && data.conversation.id) {
                    this.conversationId = data.conversation.id;
                    localStorage.setItem('chat_conversation_id', this.conversationId);
                }
            } catch (err) {
                console.error('Failed to load chat history:', err);
                // If it's 404, it just means no active conversation exists, which is fine for guests/new users
                if (err.response && err.response.status === 404) {
                    this.conversationId = null;
                    localStorage.removeItem('chat_conversation_id');
                } else {
                    this.error = 'Failed to load chat history';
                }
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Send a user message and receive an assistant response.
         * @param {string} text - The message content.
         */
        async sendMessage(text) {
            const userMessage = { role: 'user', content: text };
            this.messages.push(userMessage);

            this.isLoading = true;
            this.error = null;

            try {
                let response;
                if (!this.conversationId) {
                    // Start a new conversation if none exists
                    response = await chatService.startConversation(text);
                    this.conversationId = response.conversation_id;
                    localStorage.setItem('chat_conversation_id', this.conversationId);
                } else {
                    // Continue existing conversation
                    response = await chatService.continueConversation(this.conversationId, text);
                }

                // Handle the response message (assistant_message or reply)
                const botReply = response.assistant_message || response.reply;
                if (botReply) {
                    this.messages.push({ role: 'assistant', content: botReply });
                }
            } catch (err) {
                this.error = 'Failed to send message';
                // Usually better to keep the user message and show error.
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Reset the chat state and delete the conversation on the server.
         */
        async resetChat() {
            if (this.conversationId) {
                try {
                    await chatService.deleteChat(this.conversationId);
                } catch (err) {
                    console.error('Failed to deleted chat on server:', err);
                }
            }
            this.messages = [];
            this.conversationId = null;
            localStorage.removeItem('chat_conversation_id');
        }
    }
});
