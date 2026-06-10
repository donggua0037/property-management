<script setup lang="ts">
import { computed } from 'vue'
import { ElTag } from 'element-plus'
import { formatWorkorderStatus } from '@/utils/format'

const props = defineProps<{
  status: string
}>()

const statusConfig = computed(() => {
  const typeMap: Record<string, any> = {
    PENDING: { type: 'info', effect: 'light' },
    ASSIGNED: { type: 'primary', effect: 'light' },
    PROCESSING: { type: 'warning', effect: 'light' },
    COMPLETED: { type: 'success', effect: 'light' },
    CLOSED: { type: 'info', effect: 'plain' }
  }
  return typeMap[props.status] || { type: 'info', effect: 'light' }
})
</script>

<template>
  <ElTag :type="statusConfig.type" :effect="statusConfig.effect">
    {{ formatWorkorderStatus(status) }}
  </ElTag>
</template>
