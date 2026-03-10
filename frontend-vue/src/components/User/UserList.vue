<template>
  <div class="user-list-container">
    <div class="glass-wrapper">
      <div class="header-actions">
        <h2>User Listing</h2>
        <router-link to="/users/create" class="create-btn"
          >Create New User</router-link
        >
      </div>

      <div class="nav-links">
        <router-link to="/dashboard" class="back-btn"
          >Back to Dashboard</router-link
        >
      </div>

      <!-- Error Message -->
      <div v-if="userStore.error" class="error">
        {{ userStore.error }}
      </div>

      <div class="user-list">
        <div v-if="userStore.isLoading" class="loading">Loading users...</div>
        <table v-else>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(user, index) in userStore.users" :key="user.id">
              <td>{{ index + 1 }}</td>
              <td>{{ user.name }}</td>
              <td>{{ user.email }}</td>
              <td>
                <router-link :to="`/users/${user.id}/edit`" class="edit-btn"
                  >Edit</router-link
                >
                <router-link :to="`/users/${user.id}`" class="view-btn"
                  >View</router-link
                >
                <button @click="deleteUser(user.id)" class="delete-btn">
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
/**
 * UserList Component
 * Displays a paginated/filtered list of users in a table format.
 * Includes actions for navigation to edit/create and triggers delete operations.
 */
import { onMounted, onBeforeMount, onUnmounted } from "vue";
import { useUserStore } from "../../stores/userStore";

export default {
  setup() {
    const userStore = useUserStore();

    onBeforeMount(() => {
      console.log("UserList: Component is about to be mounted (onBeforeMount)");
    });

    onMounted(() => {
      console.log("UserList: Component has been mounted (onMounted)");
      userStore.fetchUsers();
    });

    onUnmounted(() => {
      console.log("UserList: Component has been unmounted (onUnmounted)");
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
.user-list-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e; /* Fallback dark color */
  color: #ffffff;
}

.glass-wrapper {
  max-width: 900px;
  margin: 0 auto;
  background: rgba(255, 255, 255, 0.05);
  padding: 30px;
  border-radius: 20px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}

.header-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

h2 {
  margin: 0;
  font-size: 2rem;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.nav-links {
  margin-bottom: 25px;
  text-align: left;
}

.create-btn {
  padding: 10px 20px;
  background-color: #4caf50;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: all 0.2s;
}

.create-btn:hover {
  background-color: #43a047;
  transform: translateY(-2px);
}

.back-btn {
  padding: 10px 20px;
  background-color: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: all 0.2s;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.back-btn:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

.error {
  color: #ff5252;
  margin-bottom: 20px;
  text-align: left;
  padding: 10px;
  background: rgba(255, 82, 82, 0.1);
  border-radius: 8px;
  border: 1px solid rgba(255, 82, 82, 0.3);
}

.user-list {
  text-align: left;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
  margin-top: 10px;
}

th {
  padding: 15px;
  text-align: left;
  background-color: rgba(255, 255, 255, 0.1);
  color: #e0e0e0;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 1px;
}

th:first-child {
  border-radius: 8px 0 0 8px;
}
th:last-child {
  border-radius: 0 8px 8px 0;
}

td {
  padding: 15px;
  background-color: rgba(255, 255, 255, 0.03);
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

td:first-child {
  border-left: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 8px 0 0 8px;
}
td:last-child {
  border-right: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 0 8px 8px 0;
}

tr:hover td {
  background-color: rgba(255, 255, 255, 0.08);
}

.edit-btn {
  padding: 8px 16px;
  background-color: #2196f3;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  margin-right: 8px;
  display: inline-block;
  font-size: 13px;
  font-weight: bold;
  transition: all 0.2s;
}

.edit-btn:hover {
  background-color: #1e88e5;
  transform: translateY(-1px);
}

.delete-btn {
  padding: 8px 16px;
  background-color: #f44336;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
  font-weight: bold;
  transition: all 0.2s;
}

.delete-btn:hover {
  background-color: #d32f2f;
  transform: translateY(-1px);
}

.loading {
  padding: 40px;
  text-align: center;
  font-style: italic;
  opacity: 0.7;
}

.view-btn {
  padding: 8px 16px;
  background-color: #ff9800;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  margin-right: 8px;
  display: inline-block;
  font-size: 13px;
  font-weight: bold;
  transition: all 0.2s;
}

.view-btn:hover {
  background-color: #f57c00;
  transform: translateY(-1px);
}
</style>
