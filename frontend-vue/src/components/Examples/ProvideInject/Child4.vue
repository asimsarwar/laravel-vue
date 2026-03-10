<template>
  <div class="child-box">
    <h3>Child 4</h3>
    <Child5 />
  </div>
</template>

<script>
import Child5 from "./Child5.vue";

export default {
  components: { Child5 },
};
</script>

<style scoped>
.child-box {
  padding: 10px;
  border: 1px solid #ccc;
  margin: 5px;
}
</style>