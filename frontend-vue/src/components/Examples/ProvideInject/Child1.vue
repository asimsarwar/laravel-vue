<template>
  <div class="child-box">
    <h3>Child 1</h3>
    <Child2 />
  </div>
</template>

<script>
import Child2 from "./Child2.vue";

export default {
  components: { Child2 },
};
</script>

<style scoped>
.child-box {
  padding: 10px;
  border: 1px solid #ccc;
  margin: 5px;
}
</style>