<template>
  <MainLayout>
    <div class="text-center py-5">
      <h1 class="display-3 fw-bold mb-3 text-dark">Welcome to Chat Agent</h1>
      <p class="lead text-muted mb-5 mx-auto" style="max-width: 700px">
        A simple and secure way to manage your conversations and users.
      </p>

      <div class="d-flex justify-content-center gap-3 mb-5">
        <template v-if="authStore.isAuthenticated">
          <router-link to="/dashboard" class="btn btn-success btn-lg px-4 shadow">
            Go to Dashboard
          </router-link>
        </template>
        <template v-else>
          <router-link to="/login" class="btn btn-primary btn-lg px-4 shadow">
            Login
          </router-link>
          <router-link to="/register" class="btn btn-outline-primary btn-lg px-4">
            Register
          </router-link>
        </template>
        <router-link to="/examples" class="btn btn-info btn-lg px-4 shadow text-white">
          Examples
        </router-link>
      </div>

      <div class="row g-4 text-center mt-2">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm p-4">
            <div class="text-success display-4 mb-3"><i class="bi bi-shield-lock"></i></div>
            <h4 class="fw-bold">Secure Auth</h4>
            <p class="text-muted small mb-0">Protected by Laravel Sanctum for your peace of mind.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm p-4">
            <div class="text-primary display-4 mb-3"><i class="bi bi-cpu"></i></div>
            <h4 class="fw-bold">AI Powered</h4>
            <p class="text-muted small mb-0">Intelligent chat assistant ready to help you anytime.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm p-4">
            <div class="text-info display-4 mb-3"><i class="bi bi-people"></i></div>
            <h4 class="fw-bold">Guest Support</h4>
            <p class="text-muted small mb-0">Maintain your chat history even without an account.</p>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { useAuthStore } from "../stores/auth";
import MainLayout from "./common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const authStore = useAuthStore();
    return { authStore };
  },
};
</script>

<style scoped>
.card {
  transition: transform 0.3s ease;
  border-radius: 1rem;
}
.card:hover {
  transform: translateY(-5px);
}
</style>
