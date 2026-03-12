<template>
  <div class="child-container mt-4 p-4 border rounded shadow-sm bg-light">
    <h3 class="mb-3 text-secondary">Child Component</h3>
    <div class="mb-3">
      <strong>Received Value from Parent:</strong>
      <span class="badge bg-primary fs-5 ms-2">{{ receivedValue }}</span>
    </div>
    <button class="btn btn-warning" @click="sendNotification">
      Notify Parent (Emit)
    </button>
  </div>
</template>

<script>
export default {
  name: 'ChildComponent',
  props: {
    receivedValue: {
      type: Number,
      required: true
    }
  },
  emits: ['notifyParent'],
  setup(props, { emit }) {
    const sendNotification = () => {
      console.log('Emitting notifyParent from Child');
      emit('notifyParent', 'Hello from Child via Emit!');
    };

    return {
      sendNotification
    };
  }
};
</script>

<style scoped>
.child-container {
  max-width: 400px;
  margin: 0 auto;
}
</style>
