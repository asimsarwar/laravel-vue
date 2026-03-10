<template>
  <div class="chat-container">
    <!-- Chat Toggle Button -->
    <button
      @click="toggleChat"
      class="chat-toggle-btn"
      :class="{ 'btn-open': isOpen }"
    >
      <span v-if="!isOpen">💬</span>
      <span v-else>✖</span>
    </button>

    <!-- Chat Window -->
    <div v-if="isOpen" class="chat-window">
      <div class="chat-header">
        <h3>Chat Support</h3>
        <button @click="resetChat" class="reset-btn" title="Reset Conversation">
          🔄
        </button>
      </div>

      <div class="message-list" ref="messageList">
        <div v-if="chatStore.messages.length === 0" class="empty-state">
          How can we help you today?
        </div>
        <div
          v-for="(msg, index) in chatStore.messages"
          :key="index"
          :class="[
            'message',
            msg.role === 'user' ? 'user-message' : 'bot-message',
          ]"
        >
          <div class="message-content">{{ msg.content }}</div>
        </div>
        <div v-if="chatStore.isLoading" class="message bot-message loading">
          <span class="dot"></span><span class="dot"></span
          ><span class="dot"></span>
        </div>
      </div>

      <div class="chat-input">
        <input
          v-model="newMessage"
          @keyup.enter="sendMessage"
          placeholder="Type a message..."
          :disabled="chatStore.isLoading"
        />
        <button
          @click="sendMessage"
          :disabled="!newMessage.trim() || chatStore.isLoading"
        >
          Send
        </button>
      </div>
    </div>
  </div>
</template>

<script>
/**
 * ChatBox Component
 * Provides a floating chat interface for interacting with the AI support agent.
 * Supports guest sessions and authenticated user history.
 */
import { ref, onMounted, onUpdated, onUnmounted, watch, nextTick } from "vue";
import { useAuthStore } from "../stores/auth";
import { useChatStore } from "../stores/chatStore";

export default {
  setup() {
    const authStore = useAuthStore();
    const chatStore = useChatStore();
    const isOpen = ref(false);
    const newMessage = ref("");
    const messageList = ref(null);

    const toggleChat = () => {
      isOpen.value = !isOpen.value;
      if (isOpen.value) {
        scrollToBottom();
      }
    };

    const scrollToBottom = () => {
      nextTick(() => {
        if (messageList.value) {
          messageList.value.scrollTop = messageList.value.scrollHeight;
        }
      });
    };

    const sendMessage = async () => {
      if (!newMessage.value.trim() || chatStore.isLoading) return;

      const text = newMessage.value;
      newMessage.value = "";
      await chatStore.sendMessage(text);
    };

    const resetChat = () => {
      if (confirm("Reset this conversation?")) {
        chatStore.resetChat();
      }
    };

    // Watch for new messages and auto-scroll
    watch(
      () => chatStore.messages.length,
      () => {
        scrollToBottom();
      }
    );

    onMounted(() => {
      console.log("ChatBox: Component mounted");
      // Ensure guest ID is generated immediately on arrival
      chatStore.initGuestId();

      // Fetch history if we have an existing conversation ID (from localStorage)
      if (chatStore.conversationId) {
        chatStore.fetchHistory();
      }
    });

    onUpdated(() => {
      // Lifecycle: This runs after the DOM is re-rendered due to data changes
      console.log("ChatBox: Component updated (DOM re-rendered)");
    });

    onUnmounted(() => {
      console.log("ChatBox: Component unmounted");
    });

    return {
      authStore,
      chatStore,
      isOpen,
      newMessage,
      messageList,
      toggleChat,
      sendMessage,
      resetChat,
    };
  },
};
</script>

<style scoped>
.chat-container {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 1000;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.chat-toggle-btn {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background-color: #2196f3;
  color: white;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  font-size: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease, background-color 0.3s ease;
}

.chat-toggle-btn:hover {
  transform: scale(1.05);
  background-color: #1976d2;
}

.btn-open {
  background-color: #f44336;
}

.chat-window {
  position: absolute;
  bottom: 80px;
  right: 0;
  width: 350px;
  height: 500px;
  background-color: white;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  animation: slideIn 0.3s ease;
}

@keyframes slideIn {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.chat-header {
  padding: 15px;
  background-color: #2196f3;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.chat-header h3 {
  margin: 0;
  font-size: 1.1rem;
}

.reset-btn {
  background: transparent;
  border: none;
  color: white;
  cursor: pointer;
  font-size: 16px;
  padding: 4px;
  border-radius: 4px;
  transition: background 0.2s;
}

.reset-btn:hover {
  background: rgba(255, 255, 255, 0.2);
}

.message-list {
  flex: 1;
  padding: 15px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 10px;
  background-color: #f9f9f9;
}

.empty-state {
  text-align: center;
  color: #888;
  margin-top: 50px;
  font-style: italic;
}

.message {
  max-width: 80%;
  padding: 10px 14px;
  border-radius: 18px;
  font-size: 14px;
  line-height: 1.4;
  word-wrap: break-word;
}

.user-message {
  align-self: flex-end;
  background-color: #2196f3;
  color: white;
  border-bottom-right-radius: 4px;
}

.bot-message {
  align-self: flex-start;
  background-color: #e0e0e0;
  color: #333;
  border-bottom-left-radius: 4px;
}

.chat-input {
  padding: 15px;
  border-top: 1px solid #eee;
  display: flex;
  gap: 8px;
}

.chat-input input {
  flex: 1;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 20px;
  outline: none;
}

.chat-input input:focus {
  border-color: #2196f3;
}

.chat-input button {
  padding: 8px 16px;
  background-color: #2196f3;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  font-weight: bold;
}

.chat-input button:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

/* Loading Dots */
.loading .dot {
  height: 8px;
  width: 8px;
  margin: 0 2px;
  background-color: #888;
  border-radius: 50%;
  display: inline-block;
  animation: bounce 1.4s infinite ease-in-out both;
}

.loading .dot:nth-child(1) {
  animation-delay: -0.32s;
}
.loading .dot:nth-child(2) {
  animation-delay: -0.16s;
}

@keyframes bounce {
  0%,
  80%,
  100% {
    transform: scale(0);
  }
  40% {
    transform: scale(1);
  }
}
</style>
