<script setup>
import { useMessageStore } from "@/stores/messageStore";

const store = useMessageStore();

function sendData() {
  store.setMessage("Hello Parent1 from Child5");
}
</script>

<template>
  <button @click="sendData">Send Data To Parent</button>
</template>