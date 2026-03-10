<template>
  <div class="dashboard">
    <div class="actions">
      <router-link to="/users" class="manage-btn">Manage Users</router-link>
      <router-link to="/products" class="product-btn"
        >Manage Products</router-link
      >
      <button @click="handleLogout" class="logout-btn">Logout</button>
    </div>
    <h1>Welcome, {{ user && user.name ? user.name : "Guest" }}!</h1>
    <p>Email: {{ user && user.email ? user.email : "Not available" }}</p>
    <div>
      <PageHeader title="Dashboard" @header-clicked="handleHeaderClick">
        <DescendantComponent />
        <p>This is additional content passed via the slot!</p>
        <p>{{ message }}</p>
      </PageHeader>
    </div>

    <button @click="showModal = true">Open Modal</button>

    <Modal :isVisible="showModal" @close="showModal = false">
      <h2>Modal Content</h2>
      <p>This is some content inside the modal!</p>
    </Modal>

    <div v-if="logoutError" class="error-message">
      {{ logoutError }}
    </div>
  </div>
</template>

<script>
/**
 * Dashboard Component
 * The main landing page for authenticated users.
 * Displays user info and provides links to administrative actions.
 * Composable makes use of the authentication logic defined in useAuth.js.
 */
// import { useRouter } from "vue-router";
import { ref } from "vue";
import { useAuth } from "../../composables/useAuth";
import PageHeader from "../common/PageHeader.vue";
import DescendantComponent from "../common/DescendantComponent.vue";
import Modal from "../Modal.vue";

// Events ($emit): Custom events emitted by a child component to communicate with a parent.
export default {
  name: "Dashboard",
  components: {
    PageHeader,
    DescendantComponent,
    Modal,
  },
  data() {
    return {
      message: "",
    };
  },
  methods: {
    handleHeaderClick(data) {
      // Handle the event emitted by PageHeader
      this.message = data;
    },
  },
  setup() {
    // const router = useRouter();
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
.dashboard {
  min-height: 100vh;
  display: block;
  /* flex-direction: column; */
  /* align-items: center; */
  /* justify-content: center; */
  padding: 40px 20px;
  text-align: center;
  background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e; /* Fallback dark color */
  color: #ffffff;
}

h1 {
  margin: 0;
  margin-bottom: 10px;
  font-size: 2.5rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

p {
  font-size: 1.1rem;
  margin-bottom: 30px;
  opacity: 0.9;
}

.actions {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 20px;
  background: rgba(255, 255, 255, 0.1);
  padding: 30px;
  border-radius: 16px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}

.manage-btn {
  padding: 12px 24px;
  background-color: #4caf50;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.manage-btn:hover {
  background-color: #43a047;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

.product-btn {
  padding: 12px 24px;
  background-color: #ff9800; /* Orange color for products */
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.product-btn:hover {
  background-color: #f57c00;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

.logout-btn {
  padding: 12px 24px;
  background-color: #f44336;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.logout-btn:hover {
  background-color: #d32f2f;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

.error-message {
  margin-top: 20px;
  padding: 12px;
  background-color: rgba(244, 67, 54, 0.2);
  color: #ffcdd2;
  border: 1px solid rgba(244, 67, 54, 0.5);
  border-radius: 8px;
  backdrop-filter: blur(5px);
}
</style>