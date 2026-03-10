<script setup>
import { ref, reactive, computed } from 'vue'
import { useMouse } from '../../composables/useMouse'
import { useCounterStore } from '@/stores/counter' // Our Pinia Store

// 1. PINIA: Global State
const store = useCounterStore()

// 2. COMPOSABLE: Reusable Logic
const { x, y } = useMouse()

// 3. REF: Primitive Reactive State
const count = ref(0)

// 4. REACTIVE: Object Reactive State
const user = reactive({
  name: 'Guest',
  clicks: 0
})

// 5. REACTIVITY SYSTEM: Computed Property
// This automatically re-calculates whenever 'count' or 'store.globalCount' changes
const totalInfluence = computed(() => {
  return count.value + store.globalCount
})

// Methods (Actions)
const incrementAll = () => {
  count.value++         // Updates Ref
  user.clicks++         // Updates Reactive Object
  store.increment()     // Updates Pinia Global State
}
</script>

<template>
  <div class="container">
    <h2>Vue 3 Concept Demo</h2>
    
    <section>
      <p><strong>Ref Count:</strong> {{ count }}</p>
      <p><strong>Reactive User:</strong> {{ user.name }} ({{ user.clicks }} clicks)</p>
      <p><strong>Pinia Global:</strong> {{ store.globalCount }}</p>
    </section>

    <hr />

    <section>
      <p><strong>Total Combined Score:</strong> {{ totalInfluence }}</p>
    </section>

    <section class="mouse-box">
      <p>Mouse is at: {{ x }}, {{ y }}</p>
    </section>

    <button @click="incrementAll">Boost Everything!</button>
  </div>
</template>

<style scoped>
.container { border: 2px solid #42b883; padding: 20px; border-radius: 8px; }
.mouse-box { font-size: 0.8rem; color: #777; }
button { background: #42b883; color: white; padding: 10px; border: none; cursor: pointer; }
</style>