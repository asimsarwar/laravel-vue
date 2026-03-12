<template>
  <MainLayout>
    <h1 class="mb-4">Custom Directives</h1>

    <!-- 1. Using v-focus (No value needed) -->
    <div class="glass-section mb-4">
      <label class="form-label">Auto-Focus Input:</label>
      <input v-focus type="text" class="form-control" placeholder="Focused on load..." />
      <small class="text-light opacity-50">When this page loads, the cursor lands here automatically.</small>
    </div>

    <hr class="border-light opacity-25 mb-4" />

    <!-- 2. Using v-highlight (Passing a value) -->
    <div class="glass-section">
      <label class="form-label d-block">Toggle Highlight:</label>
      <button class="btn btn-warning mb-3" @click="isHighlighted = !isHighlighted">
        Toggle Color
      </button>
      
      <!-- Background changes based on 'isHighlighted' value -->
      <div class="p-4 rounded-3 text-white transition-bg" v-highlight="isHighlighted">
        I change color when the button is clicked!
      </div>
      <p class="mt-3">Current State: <span class="badge bg-secondary">{{ isHighlighted }}</span></p>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import MainLayout from '../common/MainLayout.vue';

const isHighlighted = ref(false);

// --- Local Directive Registration ---

// 1. v-focus Directive
const vFocus = {
  mounted: (el) => {
    el.focus();
  }
};

// 2. v-highlight Directive
const vHighlight = {
  mounted: (el, binding) => {
    if (binding.value) {
      el.style.backgroundColor = 'rgba(255, 193, 7, 0.3)';
      el.style.border = '1px solid #ffc107';
    } else {
      el.style.backgroundColor = 'rgba(255, 255, 255, 0.05)';
      el.style.border = '1px solid rgba(255, 255, 255, 0.1)';
    }
  },
  updated: (el, binding) => {
    if (binding.value) {
      el.style.backgroundColor = 'rgba(255, 193, 7, 0.3)';
      el.style.border = '1px solid #ffc107';
    } else {
      el.style.backgroundColor = 'rgba(255, 255, 255, 0.05)';
      el.style.border = '1px solid rgba(255, 255, 255, 0.1)';
    }
  }
};
</script>

<style scoped>
.glass-section {
  background: rgba(255, 255, 255, 0.05);
  padding: 30px;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.form-control {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
  padding: 12px;
  border-radius: 10px;
}

.form-control:focus {
  background: rgba(255, 255, 255, 0.15);
  color: white;
  border-color: #ffc107;
  box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
}

.transition-bg {
  transition: all 0.4s ease;
}
</style>