import api from './api';

const chatService = {
    /**
     * Get or generate a unique guest identifier for unauthenticated users.
     * @returns {string} The guest ID.
     */
    getGuestId() {
        let guestId = localStorage.getItem('guest_id');
        if (!guestId) {
            // Generate a simple UUID-like string
            guestId = self.crypto?.randomUUID?.() ||
                Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
            localStorage.setItem('guest_id', guestId);
        }
        return guestId;
    },

    /**
     * Fetch chat history for the current guest or authenticated user.
     */
    async fetchHistory() {
        // Ensure guest ID exists
        this.getGuestId();
        try {
            const response = await api.get(`/chat-agent/get-chat`);
            return response.data;
        } catch (error) {
            console.error('Error fetching chat history:', error);
            throw error;
        }
    },

    async startConversation(message) {
        // Ensure guest ID exists
        this.getGuestId();
        try {
            const response = await api.post('/chat-agent/start-conversation', { message });
            return response.data;
        } catch (error) {
            console.error('Error starting conversation:', error);
            throw error;
        }
    },

    async continueConversation(conversationId, message) {
        try {
            const response = await api.post('/chat-agent/continue-conversation', {
                conversation_id: conversationId,
                message: message
            });
            return response.data;
        } catch (error) {
            console.error('Error continuing conversation:', error);
            throw error;
        }
    },

    async deleteChat(conversationId) {
        try {
            const response = await api.delete('/chat-agent/delete-chat', {
                data: { conversation_id: conversationId }
            });
            return response.data;
        } catch (error) {
            console.error('Error deleting chat:', error);
            throw error;
        }
    }
};

export default chatService;
