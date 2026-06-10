<script setup lang="ts">
import { computed } from 'vue'
import { ElTag } from 'element-plus'
import { formatPriority } from '@/utils/format'

const props = defineProps<{
  priority: string
}>()

const priorityConfig = computed(() => {
  const typeMap: Record<string, any> = {
    LOW: { type: 'info', effect: 'light' },
    NORMAL: { type: 'primary', effect: 'light' },
    HIGH: { type: 'warning', effect: 'light' },
    URGENT: { type: 'danger', effect: 'light' }
  }
  return typeMap[props.priority] || { type: 'info', effect: 'light' }
})
</script>

<template>
  <ElTag :type="priorityConfig.type" :effect="priorityConfig.effect">
    {{ formatPriority(priority) }}
  </ElTag>
</template>
