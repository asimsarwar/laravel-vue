<template>
  <MainLayout layoutClass="home-container">
    <div class="glass-wrapper">
      Home Content
    </div>
  </MainLayout>
</template>

<script>
import MainLayout from "@/layouts/MainLayout.vue";

export default {
  components: { MainLayout }
};
</script>

<style scoped>
.home-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
}

.glass-wrapper {
  width: 100%;
  max-width: 900px;
  background: rgba(255,255,255,0.05);
  padding: 60px;
  border-radius: 32px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255,255,255,0.1);
}
</style>