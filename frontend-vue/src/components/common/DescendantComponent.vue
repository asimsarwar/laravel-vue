<template>
  <div>
    <p>Injected Page Title: {{ pageTitle }}</p>
  </div>
</template>

<script>
export default {
  inject: ['pageTitle'],
};
</script>