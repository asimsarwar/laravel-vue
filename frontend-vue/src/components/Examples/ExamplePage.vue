<template>
  <div class="home-container">
    <FadeTransition appear>
      <div v-if="show" class="box">
        <p>I am animated using a custom component!</p>
      </div>
    </FadeTransition>
    <div class="glass-wrapper">
      <h1>Welcome to Example Page</h1>

      <div class="actions">
        <router-link to="/smart-counter" class="primary-btn"
          >Smart Counter</router-link
        >
        <router-link to="/setup-ref-example" class="secondary-btn"
          >Setup, Ref</router-link
        >
        <button @click="toggle" class="info-btn">Toggle Box</button>
        <!-- Use your custom component instead of built-in <transition> -->
        <router-link to="/custom-directives" class="secondary-btn"
          >Custom Directives</router-link
        >
      </div>
      <div class="actions">
        <h2>Component Communication Types</h2>
        <hr />
        <router-link to="/event-emit" class="secondary-btn"
          >Props & Events</router-link
        >
        <router-link to="/provide-inject" class="secondary-btn"
          >Provide Inject</router-link
        >
        <router-link to="/state-management" class="secondary-btn"
          >State Management</router-link
        >
      </div>
      <router-link to="/api-get-data" class="secondary-btn"
        >Api Get Data</router-link
      > &nbsp;
      <router-link to="/plus-minus-multi-divide" class="secondary-btn"
        >Math Operations</router-link
      >
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
// Import your custom component
import FadeTransition from "./FadeTransition.vue";

const show = ref(false);

const toggle = () => {
  show.value = !show.value;
};
</script>

<style scoped>
.home-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e; /* Fallback dark color */
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
}

.glass-wrapper {
  width: 100%;
  max-width: 900px;
  background: rgba(255, 255, 255, 0.05);
  padding: 60px;
  border-radius: 32px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  text-align: center;
}

h1 {
  font-size: 3.5rem;
  margin-bottom: 20px;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

p {
  font-size: 1.2rem;
  margin-bottom: 40px;
  opacity: 0.9;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.actions {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-bottom: 60px;
}

.primary-btn {
  padding: 15px 35px;
  background-color: #4caf50;
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: bold;
  font-size: 1.1rem;
  transition: all 0.3s;
  box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
}

.primary-btn:hover {
  background-color: #43a047;
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
}

.secondary-btn {
  padding: 15px 35px;
  background-color: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: bold;
  font-size: 1.1rem;
  transition: all 0.3s;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.secondary-btn:hover {
  background-color: rgba(255, 255, 255, 0.2);
  transform: translateY(-3px);
}

.info-btn {
  padding: 15px 35px;
  background-color: #17a2b8;
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: bold;
  font-size: 1.1rem;
  transition: all 0.3s;
  border: 1px solid #17a2b8;
}

.info-btn:hover {
  background-color: #17a2b8;
  transform: translateY(-3px);
}

.box {
  position: absolute;
  top: 100px;
  right: 40px;
  z-index: 100;
  background-color: #42b983;
  color: white;
  padding: 20px;
  border-radius: 12px;
  width: 250px;
  text-align: center;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(5px);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

@media (max-width: 1024px) {
  .box {
    top: 20px;
    right: 20px;
    width: 200px;
  }
}

@media (max-width: 600px) {
  .box {
    position: fixed;
    top: auto;
    bottom: 20px;
    left: 20px;
    right: 20px;
    width: auto;
  }
  h1 {
    font-size: 2.5rem;
  }
  .actions {
    flex-direction: column;
    align-items: stretch;
  }
  .glass-wrapper {
    padding: 40px 20px;
  }
}
</style>
