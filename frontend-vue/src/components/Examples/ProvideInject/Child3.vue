<template>
  <div class="child-box">
    <h3>Child 3</h3>
    <Child4 />
  </div>
</template>

<script>
import Child4 from "./Child4.vue";

export default {
  components: { Child4 },
};
</script>

<style scoped>
.child-box {
  padding: 10px;
  border: 1px solid #ccc;
  margin: 5px;
}
</style>