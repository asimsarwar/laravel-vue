<template>
  <div class="parent-container">
    <h1>Parent Component</h1>
    <p>
      Message from Child5: <strong>{{ message }}</strong>
    </p>
    <hr />
    <Child1 />
  </div>
</template>

<script>
import Child1 from "./Child1.vue";

export default {
  components: { Child1 },

  data() {
    return {
      message: "Waiting for message...",
    };
  },

  methods: {
    updateMessage(val) {
      this.message = val;
    },
  },

  provide() {
    return {
      updateMessage: this.updateMessage,
    };
  },
};
</script>

<style scoped>
.parent-container {
  padding: 20px;
  border: 2px solid #42b983;
  border-radius: 8px;
  margin: 10px;
}
</style>