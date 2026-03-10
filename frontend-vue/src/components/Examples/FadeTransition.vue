<!-- src/components/FadeTransition.vue -->
<template>
  <transition name="fade" v-bind="$attrs">
    <slot />
  </transition>
</template>

<script setup>
</script>

<style scoped>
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
/* Define the classes specifically for this transition name: "fade" */

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.fade-enter-active,
.fade-leave-active {
  transition: all 0.4s ease;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
  transform: translateY(0);
}
</style>