<template>
  <div>
    <h2>Parent Component</h2>
    <p>Message from Child5: {{ message }}</p>

    <Child1 @sendToParent="updateMessage"/>
  </div>
</template>

<script>
import Child1 from "./Child1.vue"

export default {
  components:{ Child1 },

  data(){
    return{
      message:""
    }
  },

  methods:{
    updateMessage(val){
      this.message = val
    }
  }
}
</script>