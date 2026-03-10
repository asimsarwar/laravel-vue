<!-- TabB.vue -->
<template>
  <div class="tab-content">
    <h3>Tab B</h3>
    <p>This is another cached component.</p>
    <button @click="count++">Clicked {{ count }} times</button>
    <p class="log">Status: {{ status }}</p>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { onActivated, onDeactivated } from 'vue';

const count = ref(0);
const status = ref('Active');

onActivated(() => {
  status.value = 'Active';
  console.log('Tab B Activated');
});

onDeactivated(() => {
  status.value = 'Deactivated';
  console.log('Tab B Deactivated');
});
</script>