<template>
  <div class="container mt-5">
    <h3 class="text-danger text-center">New Page</h3>
    <h1 class="text-center mt-3">{{ $route.query.plan }}</h1>
    <div class="text-center mb-4">
      <button class="btn btn-primary mx-2" @click="replaceRoute">
        Replace Route
      </button>
      <button class="btn btn-success mx-2" @click="goBack">Go Back</button>
      <button class="btn btn-danger mx-2" @click="goForward">Go Forward</button>
    </div>
    <div class="row mt-5">
      <div
        class="col-lg-12 mb-3"
        v-for="(data, index) in user_data"
        :key="index"
      >
        <div class="d-flex align-items-center mx-auto" style="max-width: 300px">
          <div class="image">
            <img
              :src="data.avatar"
              alt="User Avatar"
              width="50"
              height="50"
              class="rounded-circle"
            />
          </div>
          <div class="ms-3">
            <h5 class="heading-name mb-0">
              {{ data.first_name }} {{ data.last_name }}
            </h5>
            <h6 class="heading-email text-muted mb-0">
              {{ data.email }}
            </h6>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useDemoStore } from "@/stores/demoStore";
import { onMounted } from "vue";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";

export default {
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
    goBack() {
      this.$router.go(-1);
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
.heading-name {
  font-size: 16px; /* Increased font size */
  font-weight: bold; /* Bold text */
  text-align: left;
}
.heading-email {
  font-size: 14px; /* Adjusted font size */
  text-align: left;
}
</style>
