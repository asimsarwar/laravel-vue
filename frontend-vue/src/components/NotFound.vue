<template>
  <div class="not-found-container">
    <div class="glass-wrapper">
      <div class="error-code">404</div>
      <h1>Page Not Found</h1>
      <p>The page you are looking for doesn't exist or has been moved.</p>

      <div class="actions">
        <router-link to="/" class="primary-btn">Back to Home</router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "NotFound",
};
</script>

<style scoped>
.not-found-container {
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
  max-width: 500px;
  background: rgba(255, 255, 255, 0.05);
  padding: 60px;
  border-radius: 32px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  text-align: center;
}

.error-code {
  font-size: 8rem;
  font-weight: 900;
  line-height: 1;
  color: #4caf50;
  margin-bottom: 10px;
  text-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5);
  opacity: 0.8;
}

h1 {
  font-size: 2.5rem;
  margin-bottom: 15px;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

p {
  font-size: 1.1rem;
  margin-bottom: 40px;
  opacity: 0.8;
  line-height: 1.6;
}

.primary-btn {
  padding: 14px 40px;
  background-color: #4caf50;
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: bold;
  font-size: 1.1rem;
  transition: all 0.3s;
  box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
  display: inline-block;
}

.primary-btn:hover {
  background-color: #43a047;
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
}

@media (max-width: 600px) {
  .error-code {
    font-size: 5rem;
  }
  h1 {
    font-size: 2rem;
  }
  .glass-wrapper {
    padding: 40px 20px;
  }
}
</style>
