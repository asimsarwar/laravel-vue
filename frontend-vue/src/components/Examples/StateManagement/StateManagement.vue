<template>
  <div>
    <h2>Parent1 Component</h2>

    <p>Message from Child5:</p>
    <h3>{{ store.message }}</h3>

    <Child1 />
  </div>
</template>

<script>
import { useMessageStore } from "@/stores/messageStore";
import Child1 from "./ParentChild/Child1.vue";

export default {
  components: { Child1 },

  setup() {
    const store = useMessageStore();

    return { store };
  },
};
</script>