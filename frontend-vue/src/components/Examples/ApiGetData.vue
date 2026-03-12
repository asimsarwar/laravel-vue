<template>
  <MainLayout>
    <div class="text-center mb-5">
      <h2 class="fw-bold text-dark display-5 mb-2">API Data Fetching</h2>
      <p class="text-muted lead">Demonstrating asynchronous data loading from an external service.</p>
      <h1 v-if="$route.query.plan" class="badge bg-warning text-dark fs-4 px-4 py-2 mt-2 shadow-sm">
        Plan: {{ $route.query.plan }}
      </h1>
    </div>

    <div class="d-flex justify-content-center gap-3 mb-5">
      <button class="btn btn-outline-primary shadow-sm px-4" @click="replaceRoute">
        <i class="bi bi-house-door me-2"></i> Home (Replace)
      </button>
      <button class="btn btn-outline-danger shadow-sm px-4" @click="goForward">
        Forward <i class="bi bi-arrow-right ms-2"></i>
      </button>
    </div>

    <div class="row g-4 mt-2">
      <div
        class="col-md-6 col-lg-4"
        v-for="user in user_data"
        :key="user.id"
      >
        <div class="card h-100 border-0 shadow-sm hover-lift">
          <div class="card-body p-4 d-flex align-items-center">
            <div class="flex-shrink-0">
              <img
                :src="user.avatar"
                :alt="user.first_name"
                width="70"
                height="70"
                class="rounded-circle shadow-sm border border-2 border-white"
              />
            </div>
            <div class="flex-grow-1 ms-4">
              <h5 class="fw-bold mb-1 text-dark">
                {{ user.first_name }} {{ user.last_name }}
              </h5>
              <p class="text-secondary small mb-0 d-flex align-items-center">
                <i class="bi bi-envelope me-2"></i> {{ user.email }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="demoStore.isLoading" class="text-center py-5 mt-4">
      <div class="spinner-grow text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="text-muted mt-3">Fetching remote members...</p>
    </div>
  </MainLayout>
</template>

<script>
import { useDemoStore } from "@/stores/demoStore";
import { onMounted } from "vue";
import MainLayout from "@/components/common/MainLayout.vue";

export default {
  components: {
    MainLayout
  },
  setup() {
    const demoStore = useDemoStore();

    const getUsersData = async () => {
      await demoStore.fetchUsers();
    };

    onMounted(() => {
      getUsersData();
    });

    return {
      demoStore,
    };
  },
  methods: {
    replaceRoute() {
      this.$router.push({ path: "/", replace: true });
    },
    goForward() {
      this.$router.go(1);
    },
  },
  computed: {
    user_data() {
      return this.demoStore.getUsersData;
    },
  },
};
</script>

<style scoped>
.hover-lift {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-lift:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
}
</style>
