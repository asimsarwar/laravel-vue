<template>
  <div class="child-box child-5">
    <h3>Child 5</h3>
    <button @click="sendData" class="btn">Send Message to Parent</button>
  </div>
</template>

<script>
import { inject } from "vue";

export default {
  setup() {
    const updateMessage = inject("updateMessage");

    const sendData = () => {
      if (updateMessage) {
        updateMessage("Hello Parent from Child5 🚀");
      } else {
        console.error("updateMessage function not injected properly!");
      }
    };

    return { sendData };
  },
};
</script>

<style scoped>
.child-box {
  padding: 10px;
  border: 1px solid #ccc;
  margin: 5px;
}
.child-5 {
  background-color: #f9f9f9;
  border: 2px dashed #42b983;
}
.btn {
  background-color: #42b983;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
}
.btn:hover {
  background-color: #3aa876;
}
</style>