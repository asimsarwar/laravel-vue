<template>
  <Child4 @sendToParent="forwardEvent"/>
</template>

<script>
import Child4 from "./Child4.vue"

export default {
  components:{Child4},

  methods:{
    forwardEvent(val){
      this.$emit("sendToParent", val)
    }
  }
}
</script>