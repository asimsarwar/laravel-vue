<template>
  <div id="app">
    <ChatBox />
    <router-view v-slot="{ Component }">
      <KeepAlive max="10">
        <component :is="Component" />
      </KeepAlive>
      <!-- <CustomDirectives /> -->
    </router-view>
  </div>
</template>

<script>
import ChatBox from "./components/ChatBox.vue";
import CustomDirectives from "./components/customDirectives.vue";

export default {
  components: {
    ChatBox,
    CustomDirectives,
  },
};
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-align: center;
  color: #2c3e50;
}

body {
  margin: 0;
  padding: 0;
}
</style>