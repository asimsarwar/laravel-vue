<template>
  <Child3 @sendToParent="forwardEvent"/>
</template>

<script>
import Child3 from "./Child3.vue"

export default {
  components:{Child3},

  methods:{
    forwardEvent(val){
      this.$emit("sendToParent", val)
    }
  }
}
</script>