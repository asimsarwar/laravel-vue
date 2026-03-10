<!-- TabA.vue -->
<template>
  <div class="tab-content">
    <h3>Tab A</h3>
    <p>Type something below. Switch tabs, then come back. It stays!</p>
    <input v-model="text" placeholder="State persists..." />
    <p class="log">Status: {{ status }}</p>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { onActivated, onDeactivated } from 'vue';

const text = ref('');
const status = ref('Active');

// Called when this component is shown
onActivated(() => {
  status.value = 'Active';
  console.log('Tab A Activated');
});

// Called when this component is hidden (but cached)
onDeactivated(() => {
  status.value = 'Deactivated';
  console.log('Tab A Deactivated');
});
</script>