<template>
  <div id="app">
    <ChatBox />
    <router-view v-slot="{ Component }">
      <div class="tabs">
        <button @click="currentTab = 'TabA'">Go to Tab A</button>
        <button @click="currentTab = 'TabB'">Go to Tab B</button>
      </div>

      <!-- KeepAlive wraps the dynamic component -->
      <KeepAlive>
        <component :is="currentTab" />
      </KeepAlive>
    </router-view>
  </div>
</template>

<script>
import ChatBox from "./components/ChatBox.vue";
import TabA from './TabA.vue';
import TabB from './TabB.vue';

export default {
  data() {
    return {
      currentTab: 'TabA', // Default tab
    };
  },
  components: {
    ChatBox,
    TabA,
    TabB,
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