<script setup lang="ts">
import { computed } from 'vue'
import { ElTag } from 'element-plus'
import { formatEquipmentStatus } from '@/types/equipment'

const props = defineProps<{
  status: string
}>()

const statusConfig = computed(() => {
  const typeMap: Record<string, any> = {
    NORMAL: { type: 'success', effect: 'light' },
    FAULT: { type: 'danger', effect: 'light' },
    MAINTAIN: { type: 'warning', effect: 'light' },
    SCRAP: { type: 'info', effect: 'plain' }
  }
  return typeMap[props.status] || { type: 'info', effect: 'light' }
})
</script>

<template>
  <ElTag :type="statusConfig.type" :effect="statusConfig.effect">
    {{ formatEquipmentStatus(status) }}
  </ElTag>
</template>
