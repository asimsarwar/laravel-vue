<template>
  <div class="home-container">
    <div class="glass-wrapper">
      <h1>Welcome to Chat Agent</h1>
      <p>A simple and secure way to manage your conversations and users.</p>

      <div class="actions">
        <template v-if="authStore.isAuthenticated">
          <router-link to="/dashboard" class="primary-btn"
            >Go to Dashboard</router-link
          >
        </template>
        <template v-else>
          <router-link to="/login" class="primary-btn">Login</router-link>
          <router-link to="/register" class="secondary-btn" >Register</router-link>
        </template>
        <router-link to="/examples" class="info-btn" >Examples</router-link>
      </div>

      <div class="features">
        <div class="feature-card">
          <h3>Secure Auth</h3>
          <p>Protected by Laravel Sanctum for your peace of mind.</p>
        </div>
        <div class="feature-card">
          <h3>AI Powered</h3>
          <p>Intelligent chat assistant ready to help you anytime.</p>
        </div>
        <div class="feature-card">
          <h3>Guest Support</h3>
          <p>Maintain your chat history even without an account.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useAuthStore } from "../stores/auth";

export default {
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
};
</script>

<style scoped>
.home-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../assets/dashboard_bg.png");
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

.features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  margin-top: 20px;
}

.feature-card {
  background: rgba(255, 255, 255, 0.03);
  padding: 25px;
  border-radius: 20px;
  border: 1px solid rgba(255, 255, 255, 0.05);
  transition: all 0.3s;
}

.feature-card:hover {
  background: rgba(255, 255, 255, 0.06);
  transform: translateY(-5px);
}

.feature-card h3 {
  color: #4caf50;
  margin-bottom: 15px;
  font-size: 1.3rem;
}

.feature-card p {
  font-size: 0.95rem;
  margin-bottom: 0;
  opacity: 0.8;
}

@media (max-width: 600px) {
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
