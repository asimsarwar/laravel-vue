<template>
  <MainLayout>
    <div class="not-found-content">
      <div class="error-code">404</div>
      <h1>Page Not Found</h1>
      <p class="mb-5">The page you are looking for doesn't exist or has been moved.</p>

      <div class="actions">
        <router-link to="/" class="btn btn-success btn-lg px-5 py-3 fw-bold shadow-lg">Back to Home</router-link>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import MainLayout from "./common/MainLayout.vue";

export default {
  name: "NotFound",
  components: {
    MainLayout
  }
};
</script>

<style scoped>
.not-found-content {
  text-align: center;
  padding: 40px 0;
  color: #ffffff; /* Ensure text color is white as background is handled by MainLayout */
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
  opacity: 0.8;
  line-height: 1.6;
}

@media (max-width: 600px) {
  .error-code {
    font-size: 5rem;
  }
  h1 {
    font-size: 2rem;
  }
  .not-found-content {
    padding: 40px 20px; /* Add padding for smaller screens */
  }
}
</style>
