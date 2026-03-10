<template>
  <div class="user-form-container">
    <div class="glass-wrapper">
      <h2>{{ isEditing ? "Edit User" : "Create New User" }}</h2>

      <div class="nav-links">
        <router-link to="/users" class="back-link"
          >Back to User Listing</router-link
        >
      </div>

      <div class="user-form">
        <form @submit.prevent="handleSubmit">
          <div class="form-group">
            <label>Name</label>
            <input
              ref="nameInput"
              v-model="form.name"
              type="text"
              placeholder="Enter name"
              required
            />
          </div>
          <div class="form-group">
            <label>Email</label>
            <input
              v-model="form.email"
              type="email"
              placeholder="Enter email"
              required
            />
          </div>
          <div class="form-group">
            <label>Password</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="Enter password"
              :required="!isEditing"
            />
            <small v-if="isEditing" class="helper-text"
              >Leave blank to keep current password</small
            >
          </div>
          <div class="form-actions">
            <button
              type="submit"
              :disabled="userStore.isLoading"
              class="submit-btn"
            >
              {{ isEditing ? "Update User" : "Create User" }}
            </button>
            <router-link to="/users" class="cancel-btn">Cancel</router-link>
          </div>
        </form>
      </div>

      <!-- Error Message -->
      <div v-if="userStore.error" class="error">
        {{ userStore.error }}
      </div>
    </div>
  </div>
</template>

<script>
/**
 * UserForm Component
 * Shared form for both creating new users and editing existing ones.
 * Dynamically adjusts UI and service calls based on the presence of an ID in the route.
 */
import { ref, onMounted, onUnmounted, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useUserStore } from "../../stores/userStore";
import userService from "../../services/userService";

export default {
  setup() {
    const route = useRoute();
    const router = useRouter();
    const userStore = useUserStore();

    const isEditing = computed(() => !!route.params.id);
    const userId = route.params.id;

    const form = ref({
      name: "",
      email: "",
      password: "",
    });

    const nameInput = ref(null);

    onMounted(async () => {
      console.log("UserForm: Component mounted");
      // Lifecycle: Autofocus the name input when component is mounted
      if (nameInput.value) {
        nameInput.value.focus();
      }

      if (isEditing.value) {
        try {
          // It's better to fetch user details to ensure we have the latest or if not in store
          const data = await userService.getUserById(userId);
          form.value = {
            name: data.user.name,
            email: data.user.email,
            password: "",
          };
        } catch (error) {
          console.error("Failed to fetch user details:", error);
        }
      }
    });

    onUnmounted(() => {
      console.log(
        "UserForm: Component unmounted - cleaning up local state logs"
      );
    });

    const handleSubmit = async () => {
      try {
        if (isEditing.value) {
          await userStore.editUser(userId, form.value);
        } else {
          await userStore.addUser(form.value);
        }
        router.push("/users");
      } catch (error) {
        console.error("Operation failed:", error);
      }
    };

    return {
      userStore,
      form,
      isEditing,
      handleSubmit,
      nameInput,
    };
  },
};
</script>

<style scoped>
.user-form-container {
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
  max-width: 500px;
  background: rgba(255, 255, 255, 0.05);
  padding: 40px;
  border-radius: 24px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  text-align: left;
}

h2 {
  margin: 0 0 10px 0;
  font-size: 2.2rem;
  text-align: center;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.nav-links {
  margin-bottom: 30px;
  text-align: center;
}

.back-link {
  color: #a0a0c0;
  text-decoration: none;
  font-size: 0.9rem;
  transition: color 0.2s;
}

.back-link:hover {
  color: #ffffff;
}

.user-form {
  margin-top: 10px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #e0e0e0;
  font-size: 0.95rem;
}

.form-group input {
  width: 100%;
  padding: 12px 16px;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  color: white;
  font-size: 1rem;
  transition: all 0.2s;
}

.form-group input:focus {
  outline: none;
  background: rgba(255, 255, 255, 0.12);
  border-color: #4caf50;
  box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
}

.form-group input::placeholder {
  color: rgba(255, 255, 255, 0.3);
}

.helper-text {
  display: block;
  margin-top: 6px;
  color: #888;
  font-size: 0.8rem;
}

.form-actions {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 30px;
}

.submit-btn {
  padding: 14px;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
  transition: all 0.2s;
  width: 100%;
}

.submit-btn:hover:not(:disabled) {
  background-color: #43a047;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
}

.submit-btn:disabled {
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.3);
  cursor: not-allowed;
}

.cancel-btn {
  padding: 12px;
  background-color: transparent;
  color: #a0a0c0;
  text-decoration: none;
  border-radius: 10px;
  text-align: center;
  font-weight: 600;
  transition: all 0.2s;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.cancel-btn:hover {
  background-color: rgba(255, 255, 255, 0.05);
  color: white;
  border-color: rgba(255, 255, 255, 0.3);
}

.error {
  color: #ff5252;
  margin-top: 25px;
  text-align: center;
  padding: 12px;
  background: rgba(255, 82, 82, 0.1);
  border-radius: 10px;
  border: 1px solid rgba(255, 82, 82, 0.3);
  font-size: 0.9rem;
}
</style>
