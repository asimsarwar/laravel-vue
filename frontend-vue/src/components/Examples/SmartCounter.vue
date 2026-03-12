<script setup>
import { ref, reactive, computed } from 'vue'
import { useMouse } from '../../composables/useMouse'
import { useCounterStore } from '@/stores/counter'
import MainLayout from '../common/MainLayout.vue'

const store = useCounterStore()
const { x, y } = useMouse()
const count = ref(0)
const user = reactive({
  name: 'Guest',
  clicks: 0
})

const totalInfluence = computed(() => {
  return count.value + store.globalCount
})

const incrementAll = () => {
  count.value++
  user.clicks++
  store.increment()
}
</script>

<template>
  <MainLayout>
    <h2>Vue 3 Concept Demo</h2>
    
    <section class="glass-section mb-4">
      <p><strong>Ref Count:</strong> {{ count }}</p>
      <p><strong>Reactive User:</strong> {{ user.name }} ({{ user.clicks }} clicks)</p>
      <p><strong>Pinia Global:</strong> {{ store.globalCount }}</p>
    </section>

    <hr class="border-light opacity-25" />

    <section class="mb-4">
      <p class="h4"><strong>Total Combined Score:</strong> {{ totalInfluence }}</p>
    </section>

    <section class="mouse-box mb-4">
      <p>Mouse is at: {{ x }}, {{ y }}</p>
    </section>

    <button @click="incrementAll" class="btn btn-success btn-lg px-5">Boost Everything!</button>
  </MainLayout>
</template>

<style scoped>
.glass-section {
  background: rgba(255, 255, 255, 0.05);
  padding: 20px;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}
.mouse-box { font-size: 0.9rem; color: #aaa; }
</style>