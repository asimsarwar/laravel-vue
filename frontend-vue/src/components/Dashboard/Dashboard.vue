<template>
  <MainLayout>
    <div class="text-center mb-5">
      <h1 class="display-4 fw-bold text-dark mb-2">
        Welcome, {{ user?.name || "Guest" }}!
      </h1>
      <p class="text-muted lead">
        You are logged in as {{ user?.email || "Guest" }}
      </p>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <router-link
          to="/users"
          class="btn btn-success btn-lg w-100 py-3 shadow-sm d-flex flex-column align-items-center"
        >
          <i class="bi bi-people-fill fs-2 mb-2"></i>
          <span>Manage Users</span>
        </router-link>
      </div>
      <div class="col-md-4">
        <router-link
          to="/products"
          class="btn btn-warning btn-lg w-100 py-3 shadow-sm d-flex flex-column align-items-center text-white"
        >
          <i class="bi bi-box-seam fs-2 mb-2"></i>
          <span>Manage Products</span>
        </router-link>
      </div>
      <div class="col-md-4">
        <button
          @click="handleLogout"
          class="btn btn-danger btn-lg w-100 py-3 shadow-sm d-flex flex-column align-items-center"
        >
          <i class="bi bi-box-arrow-right fs-2 mb-2"></i>
          <span>Logout</span>
        </button>
      </div>
    </div>

    <div class="text-center">
      <button @click="showModal = true" class="btn btn-outline-primary px-4">
        <i class="bi bi-window me-2"></i> Open Support Modal
      </button>
    </div>

    <Modal :isVisible="showModal" @close="showModal = false">
      <div class="p-3 text-center">
        <h2 class="fw-bold mb-3">Support Center</h2>
        <p class="text-muted">
          Need help? Choose one of the management options above or contact
          support.
        </p>
        <button class="btn btn-primary px-4 mt-2" @click="showModal = false">
          Understood
        </button>
      </div>
    </Modal>

    <div
      v-if="logoutError"
      class="alert alert-danger mt-4 shadow-sm"
      role="alert"
    >
      <i class="bi bi-exclamation-triangle me-2"></i> {{ logoutError }}
    </div>
  </MainLayout>
</template>

<script>
import { ref } from "vue";
import { useAuth } from "../../composables/useAuth";
import Modal from "../Modal.vue";
import MainLayout from "../common/MainLayout.vue";

export default {
  name: "Dashboard",
  components: {
    Modal,
    MainLayout,
  },
  data() {
    return {
      message: "",
    };
  },
  setup() {
    const { user, logoutError, handleLogout } = useAuth();
    const showModal = ref(false);

    return {
      user,
      logoutError,
      handleLogout,
      showModal,
    };
  },
};
</script>

<style scoped>
.btn {
  border-radius: 1rem;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}
</style>
