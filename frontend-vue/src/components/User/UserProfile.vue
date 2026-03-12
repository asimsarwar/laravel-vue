<template>
  <MainLayout>
    <div class="user-profile-content">
      <Suspense>
        <template #default>
          <div v-if="user" class="profile-card">
            <div class="avatar-placeholder mb-4">
              <span class="initials">{{ user.name.charAt(0) }}</span>
            </div>
            <h1 class="mb-2 text-white">{{ user.name }}</h1>
            <p class="email text-light opacity-75 mb-4">{{ user.email }}</p>
            
            <div class="d-flex justify-content-center gap-3 mt-4">
              <button class="btn btn-outline-success px-4">Message</button>
              <button class="btn btn-success px-4">Follow</button>
              <button class="btn btn-outline-danger px-4">Block</button>
            </div>
          </div>
        </template>
        <template #fallback>
          <div class="loading-state">
            <div class="spinner-border text-success mb-3" role="status"></div>
            <p>Loading user data...</p>
          </div>
        </template>
      </Suspense>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import MainLayout from "../common/MainLayout.vue";

export default {
  name: "UserProfile",
  components: {
    MainLayout
  },
  setup() {
    const route = useRoute();
    const user = ref(null);

    const fetchUser = async () => {
      const userId = route.params.id;
      // Simulate an API call
      await new Promise((resolve) => setTimeout(resolve, 1500));
      user.value = {
        id: userId,
        name: `User ${userId}`,
        email: `user${userId}@example.com`,
      };
    };

    onMounted(fetchUser);

    return {
      user,
    };
  },
};
</script>

<style scoped>
.user-profile-content {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 50vh;
}

.profile-card {
  text-align: center;
  padding: 40px;
}

.avatar-placeholder {
  width: 120px;
  height: 120px;
  background: linear-gradient(135deg, #4caf50, #2e7d32);
  border-radius: 50%;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
}

.initials {
  font-size: 3rem;
  font-weight: bold;
  color: white;
}

h1 {
  font-size: 2.5rem;
  font-weight: bold;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
}

.email {
  font-size: 1.2rem;
}

.loading-state {
  text-align: center;
  padding: 60px;
  color: #aaa;
}
</style>