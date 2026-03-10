import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useCounterStore = defineStore('counter', () => {
  const globalCount = ref(100) // Starting at 100 to see the difference

  function increment() {
    globalCount.value++
  }

  return { globalCount, increment }
})