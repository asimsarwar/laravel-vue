<template>
  <MainLayout>
    <div class="row justify-content-center py-4">
      <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm p-4">
          <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">
              {{ isEditing ? "Edit User" : "Create New User" }}
            </h2>
            <p class="text-muted small">Enter the user credentials below.</p>
          </div>

          <form @submit.prevent="handleSubmit">
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark"
                >Full Name *</label
              >
              <input
                ref="nameInput"
                v-model="form.name"
                type="text"
                class="form-control form-control-lg shadow-sm"
                placeholder="Enter name"
                required
              />
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold text-dark"
                >Email Address *</label
              >
              <input
                v-model="form.email"
                type="email"
                class="form-control form-control-lg shadow-sm"
                placeholder="name@example.com"
                required
              />
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold text-dark"
                >Password {{ isEditing ? "(Optional)" : "*" }}</label
              >
              <input
                v-model="form.password"
                type="password"
                class="form-control form-control-lg shadow-sm"
                placeholder="Enter password"
                :required="!isEditing"
                :minlength="!isEditing ? 8 : undefined"
              />
              <div v-if="isEditing" class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i> Leave blank to keep
                current password
              </div>
            </div>

            <div class="d-grid gap-2">
              <button
                type="submit"
                :disabled="userStore.isLoading"
                class="btn btn-success btn-lg py-3 fw-bold shadow-sm"
              >
                <i class="bi bi-check2-circle me-2"></i>
                {{ isEditing ? "Update User" : "Create User" }}
              </button>
              <router-link
                to="/users"
                class="btn btn-outline-secondary py-2 border-0"
              >
                Cancel
              </router-link>
            </div>
          </form>

          <!-- Error Message -->
          <div
            v-if="userStore.error"
            class="alert alert-danger mt-4 py-2 text-center"
            role="alert"
          >
            <small>{{ userStore.error }}</small>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, onUnmounted, computed, watch, onActivated } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useUserStore } from "../../stores/userStore";
import userService from "../../services/userService";
import MainLayout from "../common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const userStore = useUserStore();

    const isEditing = computed(() => !!route.params.id);
    const userId = computed(() => route.params.id);

    const form = ref({
      name: "",
      email: "",
      password: "",
    });

    const resetForm = () => {
      form.value = {
        name: "",
        email: "",
        password: "",
      };
    };

    const nameInput = ref(null);
    const isLoadingUser = ref(false);

    const loadUser = async (id) => {
      if (!id) {
        resetForm();
        return;
      }
      isLoadingUser.value = true;
      try {
        const data = await userService.getUserById(id);
        form.value = {
          name: data.user.name,
          email: data.user.email,
          password: "",
        };
      } catch (error) {
        console.error("Failed to fetch user details:", error);
      } finally {
        isLoadingUser.value = false;
      }
    };

    onMounted(() => {
      userStore.error = null;
      if (nameInput.value) {
        nameInput.value.focus();
      }
      loadUser(route.params.id);
      userStore.error = null;
    });

    watch(
      () => route.params.id,
      async (newId, oldId) => {
        userStore.error = null;
        if (newId !== oldId) {
          loadUser(newId);
        }
      }
    );

    onActivated(() => {
      userStore.error = null;
      resetForm();
    });

    onUnmounted(() => {
      userStore.error = null;
      console.log("UserForm: Component unmounted");
    });

    const handleSubmit = async () => {
      try {
        const payload = { ...form.value };
        if (isEditing.value && !payload.password) {
          delete payload.password;
        }
        if (isEditing.value) {
          await userStore.editUser(userId.value, payload);
        } else {
          await userStore.addUser(payload);
        }
        // reset form here
        resetForm();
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
      isLoadingUser,
    };
  },
};
</script>

<style scoped>
.form-control:focus {
  border-color: #198754;
  box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
}
</style>
