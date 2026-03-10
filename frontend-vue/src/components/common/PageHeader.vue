<template>
  <header>
    
    <div class="page-header">
    <h1>{{ title }}</h1>
    <button @click="notifyParent">Notify Parent</button>
  </div>
  <div class="header-divider"></div>
    <slot></slot>
  </header>
</template>

<script>
/**
 * PageHeader Component
 * Demonstrates the use of Props to receive data from a parent component.
 */
export default {
  provide() {
    return {
      pageTitle: this.title, 
      required: true
    };
  },
  props: {
    // Defining the 'title' prop with type validation
    title: {
      type: String,
      required: true,
    },
  },
  methods: {
    notifyParent() {
      // Emit a custom event to the parent
      this.$emit("header-clicked", "Header button clicked!");
    },
  },
};
</script>

<style scoped>
.page-header {
  margin-bottom: 25px;
  text-align: center;
}

.page-header h1 {
  margin: 0;
  font-size: 2.2rem;
  font-weight: 700;
  color: #ffffff;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
  letter-spacing: -0.5px;
}

.header-divider {
  height: 3px;
  width: 60px;
  background: #4caf50;
  margin: 10px auto 0;
  border-radius: 2px;
  box-shadow: 0 2px 4px rgba(76, 175, 80, 0.3);
}
</style>
