<template>
  <div>
    <button @click="sendData">Send Data To Parent</button>
  </div>
</template>

<script>
export default {

  methods:{
    sendData(){
      this.$emit("sendToParent","Hello Parent1 👋 from Child5")
    }
  }
}
</script>