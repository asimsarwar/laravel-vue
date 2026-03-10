<template>
  <div class="child-box">
    <h3>Child 2</h3>
    <Child3 />
  </div>
</template>

<script>
import Child3 from "./Child3.vue";

export default {
  components: { Child3 },
};
</script>

<style scoped>
.child-box {
  padding: 10px;
  border: 1px solid #ccc;
  margin: 5px;
}
</style>