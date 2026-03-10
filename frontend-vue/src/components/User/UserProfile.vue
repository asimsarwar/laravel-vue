<template>
  <div class="user-profile-container">
    <Suspense>
      <template #default>
        <div v-if="user">
          <h1>{{ user.name }}</h1>
          <p>Email: {{ user.email }}</p>
          <div class="button-group">
            <button>Message</button>
            <button>Follow</button>
            <button>Block</button>
          </div>
          <button @click="goBack" class="back-btn">Back to User List</button>
        </div>
      </template>
      <template #fallback>
        <p>Loading user data...</p>
      </template>
    </Suspense>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

export default {
  name: "UserProfile",
  setup() {
    const route = useRoute();
    const router = useRouter();
    const user = ref(null);

    const fetchUser = async () => {
      const userId = route.params.id; // Get the user ID from the route
      // Simulate an API call using the user ID
      await new Promise((resolve) => setTimeout(resolve, 2000));
      user.value = {
        id: userId,
        name: `User ${userId}`,
        email: `user${userId}@example.com`,
      };
    };

    const goBack = () => {
      router.push("/users");
    };

    onMounted(fetchUser);

    return {
      user,
      goBack,
    };
  },
};
</script>

<style scoped>
.user-profile-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e; /* Fallback dark color */
  color: #ffffff;
  text-align: center;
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

button {
  padding: 10px 20px;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

button:hover {
  background-color: #43a047;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

.back-btn {
  margin-top: 20px;
  padding: 10px 20px;
  background-color: #2196f3;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.back-btn:hover {
  background-color: #1e88e5;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}
</style>