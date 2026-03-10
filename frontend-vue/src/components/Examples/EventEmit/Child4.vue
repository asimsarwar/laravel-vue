<template>
  <Child5 @sendToParent="forwardEvent"/>
</template>

<script>
import Child5 from "./Child5.vue"

export default {
  components:{Child5},

  methods:{
    forwardEvent(val){
      this.$emit("sendToParent", val)
    }
  }
}
</script>