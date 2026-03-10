<!-- src/App.vue -->
<template>
  <div id="app">
    <h1>Custom Transition Component</h1>
    
    <button @click="toggle">Toggle Box</button>

    <!-- Use your custom component instead of built-in <transition> -->
    <FadeTransition appear>
      <div v-if="show" class="box">
        <p>I am animated using a custom component!</p>
      </div>
    </FadeTransition>
  </div>
</template>

<script setup>
import { ref } from 'vue';
// Import your custom component
import FadeTransition from './components/FadeTransition.vue';

const show = ref(true);

const toggle = () => {
  show.value = !show.value;
};
</script>

<style>
/* Only style the box, not the transition logic */
.box {
  background-color: #42b983;
  color: white;
  padding: 20px;
  border-radius: 8px;
  margin-top: 20px;
  width: 200px;
  text-align: center;
}
</style>