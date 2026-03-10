<template>
  <Child2 @sendToParent="forwardEvent"/>
</template>

<script>
import Child2 from "./Child2.vue"

export default {
  components:{Child2},

  methods:{
    forwardEvent(val){
      this.$emit("sendToParent", val)
    }
  }
}
</script>