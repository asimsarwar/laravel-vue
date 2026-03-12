<template>
  <MainLayout>
    <div class="row justify-content-center py-4">
      <div class="col-md-6 col-lg-5">
        <div class="text-center mb-4">
          <h2 class="fw-bold text-dark">Login</h2>
          <p class="text-muted">Welcome back! Please enter your details.</p>
        </div>

        <form @submit.prevent="handleLogin">
          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <input
              type="email"
              id="email"
              v-model="email"
              class="form-control form-control-lg shadow-sm"
              placeholder="name@example.com"
              required
            />
          </div>

          <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input
              type="password"
              id="password"
              v-model="password"
              class="form-control form-control-lg shadow-sm"
              placeholder="Enter your password"
              required
            />
          </div>

          <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm mb-3" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ loading ? "Logging in..." : "Login" }}
          </button>

          <div v-if="error" class="alert alert-danger py-2 text-center" role="alert">
            <small>{{ error }}</small>
          </div>

          <div class="text-center mt-4">
            <span class="text-muted">Don't have an account? </span>
            <router-link to="/register" class="text-primary fw-bold text-decoration-none">
              Register here
            </router-link>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../../stores/auth";
import MainLayout from "../common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const router = useRouter();
    const authStore = useAuthStore();
    const email = ref("");
    const password = ref("");
    const loading = ref(false);
    const error = ref("");

    const getErrorMessage = (err) => {
      if (err.response?.data?.errors) {
        const firstField = Object.keys(err.response.data.errors)[0];
        return err.response.data.errors[firstField]?.[0] || 'Login failed';
      }
      return err.response?.data?.message || 'Login failed';
    };

    const handleLogin = async () => {
      loading.value = true;
      error.value = "";
      try {
        await authStore.login({ email: email.value, password: password.value });
        router.push("/dashboard");
      } catch (err) {
        error.value = getErrorMessage(err);
      } finally {
        loading.value = false;
      }
    };

    onMounted(() => {
      error.value = "";
    });

    return {
      email,
      password,
      loading,
      error,
      handleLogin,
    };
  },
};
</script>

<style scoped>
.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}
</style>
