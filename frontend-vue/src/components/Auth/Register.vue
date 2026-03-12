<template>
  <MainLayout>
    <div class="row justify-content-center py-4">
      <div class="col-md-6 col-lg-5">
        <div class="text-center mb-4">
          <h2 class="fw-bold text-dark">Register</h2>
          <p class="text-muted">Create your account to get started.</p>
        </div>

        <form @submit.prevent="handleRegister">
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Full Name</label>
            <input
              type="text"
              id="name"
              v-model="name"
              class="form-control form-control-lg shadow-sm"
              placeholder="John Doe"
              required
            />
          </div>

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

          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input
              type="password"
              id="password"
              v-model="password"
              class="form-control form-control-lg shadow-sm"
              placeholder="Create a password"
              required
            />
          </div>

          <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <input
              type="password"
              id="password_confirmation"
              v-model="passwordConfirmation"
              class="form-control form-control-lg shadow-sm"
              placeholder="Repeate your password"
              required
            />
          </div>

          <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm mb-3" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ loading ? "Registering..." : "Register" }}
          </button>

          <div v-if="error" class="alert alert-danger py-2 text-center" role="alert">
            <small>{{ error }}</small>
          </div>

          <div class="text-center mt-4">
            <span class="text-muted">Already have an account? </span>
            <router-link to="/login" class="text-primary fw-bold text-decoration-none">
              Login here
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
    const name = ref("");
    const email = ref("");
    const password = ref("");
    const passwordConfirmation = ref("");
    const loading = ref(false);
    const error = ref("");

    const getErrorMessage = (err) => {
      if (err.response?.data?.errors) {
        const firstField = Object.keys(err.response.data.errors)[0];
        return err.response.data.errors[firstField]?.[0] || 'Registration failed';
      }
      return err.response?.data?.message || err.response?.data?.error || 'Registration failed';
    };

    const handleRegister = async () => {
      if (password.value !== passwordConfirmation.value) {
        error.value = "Passwords do not match";
        return;
      }

      loading.value = true;
      error.value = "";
      try {
        await authStore.register({
          name: name.value,
          email: email.value,
          password: password.value,
        });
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
      name,
      email,
      password,
      passwordConfirmation,
      loading,
      error,
      handleRegister,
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
