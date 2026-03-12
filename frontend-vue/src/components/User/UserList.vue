<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0 text-dark">User Listing</h2>
      <router-link
        to="/users/create"
        class="btn btn-success px-4 py-2 shadow-sm rounded-pill"
      >
        <i class="bi bi-person-plus me-2"></i> Create New User
      </router-link>
    </div>

    <!-- Error Message -->
    <div
      v-if="userStore.error"
      class="alert alert-danger shadow-sm mb-4"
      role="alert"
    >
      <i class="bi bi-exclamation-octagon me-2"></i> {{ userStore.error }}
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
      <div v-if="userStore.isLoading" class="text-center py-5">
        <div class="spinner-border text-primary mb-3" role="status"></div>
        <p class="text-muted mb-0">Loading users...</p>
      </div>

      <div v-else class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead
            class="table-light text-secondary small text-uppercase fw-bold"
          >
            <tr>
              <th class="ps-4">#</th>
              <th>Name</th>
              <th>Email</th>
              <th class="text-end pe-4">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(user, index) in userStore.users" :key="user.id">
              <td class="ps-4 text-muted">{{ index + 1 }}</td>
              <td class="fw-bold text-dark">{{ user.name }}</td>
              <td class="text-secondary">{{ user.email }}</td>
              <td class="text-end pe-4">
                <div class="btn-group shadow-sm">
                  <router-link
                    :to="`/users/${user.id}/edit`"
                    class="btn btn-sm btn-outline-primary"
                    title="Edit"
                  >
                    <i class="bi bi-pencil"></i>
                  </router-link>
                  <router-link
                    :to="`/users/${user.id}`"
                    class="btn btn-sm btn-outline-info"
                    title="View"
                  >
                    <i class="bi bi-eye"></i>
                  </router-link>
                  <button
                    @click="deleteUser(user.id)"
                    class="btn btn-sm btn-outline-danger"
                    title="Delete"
                  >
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { onMounted, onUnmounted, watch, onActivated } from "vue";
import { useUserStore } from "../../stores/userStore";
import MainLayout from "../common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const userStore = useUserStore();

    onMounted(() => {
      userStore.fetchUsers();
      userStore.error = null;
    });

    onUnmounted(() => {
      userStore.error = null;
    });

    onActivated(() => {
      userStore.fetchUsers();
      userStore.error = null;
    });

    const deleteUser = async (id) => {
      if (confirm("Are you sure you want to delete this user?")) {
        await userStore.removeUser(id);
      }
    };

    return {
      userStore,
      deleteUser,
    };
  },
};
</script>

<style scoped>
.table thead th {
  border-top: none;
  font-size: 0.8rem;
}
.btn-group .btn {
  padding: 0.25rem 0.5rem;
}
</style>
