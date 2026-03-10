<template>
  <div>
    <h1>{{ message }}</h1>
    <input v-model="name" placeholder="Enter your name" />
    <button @click="greet">Greet</button>
  </div>
</template>

<script>
import { ref } from 'vue'; // Import ref from Vue

export default {
  setup() {
    // Define reactive state
    const name = ref('');
    const message = ref('Hello!');

    // Define methods
    const greet = () => {
      message.value = `Hello, ${name.value}!`;
    };

    // Return the state and methods to make them available in the template
    return { name, message, greet };
  },
};
</script>
