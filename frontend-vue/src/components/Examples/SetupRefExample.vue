<template>
  <MainLayout>
    <div class="setup-example text-center">
      <h1 class="mb-4">{{ message }}</h1>
      <div class="input-group mb-3 mx-auto" style="max-width: 400px">
        <input
          v-model="name"
          class="form-control"
          placeholder="Enter your name"
          @keyup.enter="greet"
        />
        <button class="btn btn-primary" @click="greet">Greet</button>
      </div>
    </div>
    <div class="card border-0 shadow-sm p-4 mb-4 bg-light">
      <PageHeader title="Overview" @header-clicked="handleHeaderClick">
        <DescendantComponent />
        <p class="mt-3 text-muted">
          This dashboard provides a central hub for managing your resources and
          account status.
        </p>
        <div v-if="message" class="alert alert-info border-0 shadow-sm mt-3">
          <i class="bi bi-info-circle me-2"></i> {{ message }}
        </div>
      </PageHeader>
    </div>
  </MainLayout>
</template>

<script>
import { ref } from "vue";
import MainLayout from "../common/MainLayout.vue";
import PageHeader from "../common/PageHeader.vue";
import DescendantComponent from "../common/DescendantComponent.vue";

export default {
  components: {
    MainLayout,
    PageHeader,
    DescendantComponent,
  },
  setup() {
    const name = ref("");
    const message = ref("Waiting for your name...");

    const greet = () => {
      if (name.value.trim()) {
        message.value = `Hello, ${name.value}!`;
      } else {
        message.value = "Please enter a name!";
      }
    };
    const handleHeaderClick = (data) => {
      message.value = data;
    };

    return { name, message, greet, handleHeaderClick };
  },
};
</script>

<style scoped>
h1 {
  font-size: 2.5rem;
  font-weight: bold;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}
.form-control {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
}
.form-control:focus {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border-color: #4caf50;
}
</style>
