<template>
  <div class="main-layout bg-light min-vh-100 py-5">
    <div class="container overflow-hidden">
      <div class="card shadow border-0 p-4 position-relative">
        <div v-if="showBackButton" class="mb-3">
          <button
            @click="goBack"
            class="btn btn-outline-secondary btn-sm d-flex align-items-center"
          >
            <i class="bi bi-arrow-left me-2"></i> Dashboard
          </button>
        </div>
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";

export default {
  name: "MainLayout",
  setup() {
    const router = useRouter();
    const route = useRoute();

    const showBackButton = computed(() => {
      return route.name !== "Home" &&
             route.name !== "Dashboard" &&
             route.name !== "Login" &&
             route.name !== "Register";
    });

    const goBack = () => {
      router.push("/dashboard");
    };

    return {
      showBackButton,
      goBack,
    };
  },
};
</script>

<style scoped>
.main-layout {
  background-image: linear-gradient(rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.05));
}
.card {
  border-radius: 1.5rem;
}
</style>
