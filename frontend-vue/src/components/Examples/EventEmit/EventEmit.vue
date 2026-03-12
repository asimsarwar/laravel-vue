<template>
  <MainLayout>
    <div class="example-card">
      <h2>Parent Component (Event Emit)</h2>
      <div class="message-box my-4">
        <p class="mb-0">Message from Child5: <strong class="text-success">{{ message || 'None yet' }}</strong></p>
      </div>

      <Child1 @sendToParent="updateMessage"/>
    </div>
  </MainLayout>
</template>

<script>
import Child1 from "./Child1.vue"
import MainLayout from "../../common/MainLayout.vue"

export default {
  components:{ 
    Child1,
    MainLayout
  },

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

<style scoped>
.example-card {
  text-align: left;
}
.message-box {
  background: rgba(255, 255, 255, 0.05);
  padding: 15px;
  border-radius: 12px;
  border-left: 4px solid #4CAF50;
}
</style>