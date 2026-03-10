<template>
  <h1>Custom Directives</h1>

    <!-- 1. Using v-focus (No value needed) -->
    <div class="control-group">
      <label>Auto-Focus Input:</label>
      <!-- When this loads, cursor lands here automatically -->
      <input v-focus type="text" placeholder="Click me then reload..." />
    </div>

    <hr />

    <!-- 2. Using v-highlight (Passing a value) -->
    <div class="control-group">
      <label>Toggle Highlight:</label>
      <button @click="isHighlighted = !isHighlighted">
        Toggle Color
      </button>
      
      <!-- Background changes based on 'isHighlighted' value -->
      <p v-highlight="isHighlighted">
        I change color when the button is clicked!
      </p>
      <p>Current State: {{ isHighlighted }}</p>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const isHighlighted = ref(false);

// --- Local Directive Registration ---

// 1. v-focus Directive
const vFocus = {
  mounted: (el) => {
    // 'el' is the actual DOM element
    el.focus();
  }
};

// 2. v-highlight Directive
const vHighlight = {
  mounted: (el, binding) => {
    // 'binding.value' is the value passed (true/false)
    if (binding.value) {
      el.style.backgroundColor = 'yellow';
    }
  },
  updated: (el, binding) => {
    // Called when the value changes
    if (binding.value) {
      el.style.backgroundColor = 'yellow';
    } else {
      el.style.backgroundColor = 'transparent';
    }
  }
};
</script>

<style scoped>
.control-group {
  margin: 20px 0;
  padding: 10px;
  border: 1px solid #eee;
}
input {
  padding: 8px;
  font-size: 16px;
}
p {
  padding: 10px;
  border: 1px solid #ccc;
  display: inline-block;
  transition: background-color 0.3s;
}
</style>