<template>
  <MainLayout>
    <div class="example-card">
      <h2>Parent Component (State Management - Pinia)</h2>

      <div class="message-box my-4">
        <p class="mb-2 text-light opacity-75">Message from Child5 (managed via Pinia):</p>
        <h3 class="text-success">{{ store.message || 'None yet' }}</h3>
      </div>

      <hr class="border-light opacity-25 mb-4" />
      <Child1 />
    </div>
  </MainLayout>
</template>

<script>
import { useMessageStore } from "@/stores/messageStore";
import Child1 from "./ParentChild/Child1.vue";
import MainLayout from "../../common/MainLayout.vue"

export default {
  components: { 
    Child1,
    MainLayout
  },

  setup() {
    const store = useMessageStore();

    return { store };
  },
};
</script>

<style scoped>
.example-card {
  text-align: left;
}
.message-box {
  background: rgba(255, 255, 255, 0.05);
  padding: 20px;
  border-radius: 12px;
  border-left: 4px solid #4CAF50;
}
</style>