<template>
  <div :class="['animate-pulse bg-gray-200 rounded-lg', className]" :style="style"></div>
</template>

<script setup>
defineProps({
  className: String,
  width: String,
  height: String
})

const style = computed(() => ({
  width: width || '100%',
  height: height || '1rem'
}))

import { computed } from 'vue'
</script>
