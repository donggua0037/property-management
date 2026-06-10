<script setup lang="ts">
import { ref, onMounted, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import type { Equipment, MaintainRecord } from '@/types/equipment'
import { formatEquipmentCategory } from '@/types/equipment'
import EquipmentStatusTag from '@/components/EquipmentStatusTag.vue'
import { formatDate } from '@/utils/format'

const route = useRoute()
const router = useRouter()
const id = Number(route.params.id)

const loading = ref(false)

const detail = ref<Equipment>({
  id,
  equipmentNo: 'EQ-2024-0001',
  name: '1号楼客梯A',
  category: 'ELEVATOR',
  location: '1号楼单元门',
  brand: '日立',
  model: 'HGE-1000',
  installDate: '2022-03-15',
  status: 'NORMAL',
  lastMaintainDate: '2024-05-10',
  nextMaintainDate: '2024-06-10',
  projectId: 1,
  projectName: '阳光花园',
  remark: '定期保养',
  createdAt: '2024-01-10 09:00:00'
})

const maintainRecords = ref<MaintainRecord[]>([
  { id: 1, equipmentId: id, maintainDate: '2024-06-10', type: '月度保养', operator: '张工', remark: '正常保养，更换润滑油' },
  { id: 2, equipmentId: id, maintainDate: '2024-05-10', type: '月度保养', operator: '张工', remark: '运行正常' },
  { id: 3, equipmentId: id, maintainDate: '2024-04-10', type: '季度检修', operator: '李工', remark: '全面检查，无异常' },
  { id: 4, equipmentId: id, maintainDate: '2024-03-15', type: '应急维修', operator: '王工', remark: '按钮接触不良，已更换' }
])

onMounted(() => {
  loading.value = true
  setTimeout(() => {
    loading.value = false
  }, 200)
})

function goBack() {
  router.push('/equipment/list')
}

function formatMaintainType(type: string): string {
  const map: Record<string, string> = {
    '月度保养': '月度保养',
    '季度检修': '季度检修',
    '应急维修': '应急维修',
    '年度检修': '年度检修'
  }
  return map[type] || type
}
</script>

<template>
  <div class="page" v-loading="loading">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>设备详情</span>
          <el-button size="small" @click="goBack">返回列表</el-button>
        </div>
      </template>

      <div v-if="detail" class="detail-body">
        <div class="detail-section">
          <h3 class="section-title">基本信息</h3>
          <el-descriptions :column="2" border>
            <el-descriptions-item label="设备编号">{{ detail.equipmentNo }}</el-descriptions-item>
            <el-descriptions-item label="设备名称">{{ detail.name }}</el-descriptions-item>
            <el-descriptions-item label="类别">{{ formatEquipmentCategory(detail.category) }}</el-descriptions-item>
            <el-descriptions-item label="状态"><EquipmentStatusTag :status="detail.status" /></el-descriptions-item>
            <el-descriptions-item label="位置">{{ detail.location }}</el-descriptions-item>
            <el-descriptions-item label="品牌">{{ detail.brand }}</el-descriptions-item>
            <el-descriptions-item label="型号">{{ detail.model }}</el-descriptions-item>
            <el-descriptions-item label="安装日期">{{ detail.installDate }}</el-descriptions-item>
            <el-descriptions-item label="上次维护">{{ detail.lastMaintainDate || '-' }}</el-descriptions-item>
            <el-descriptions-item label="下次维护">{{ detail.nextMaintainDate || '-' }}</el-descriptions-item>
            <el-descriptions-item label="所属项目">{{ detail.projectName || '-' }}</el-descriptions-item>
            <el-descriptions-item label="创建时间">{{ formatDate(detail.createdAt) }}</el-descriptions-item>
            <el-descriptions-item label="备注" :span="2">{{ detail.remark || '-' }}</el-descriptions-item>
          </el-descriptions>
        </div>
      </div>
    </el-card>

    <el-card>
      <template #header>维护记录</template>
      <el-table :data="maintainRecords" stripe border style="width: 100%">
        <el-table-column label="维护日期" width="140">
          <template #default="{ row }">{{ row.maintainDate }}</template>
        </el-table-column>
        <el-table-column label="维护类型" width="140">
          <template #default="{ row }">{{ formatMaintainType(row.type) }}</template>
        </el-table-column>
        <el-table-column label="维护人员" width="140">
          <template #default="{ row }">{{ row.operator }}</template>
        </el-table-column>
        <el-table-column label="备注">
          <template #default="{ row }">{{ row.remark || '-' }}</template>
        </el-table-column>
      </el-table>
    </el-card>
  </div>
</template>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.detail-section {
  margin-bottom: 24px;
}
.detail-section:last-child {
  margin-bottom: 0;
}
.section-title {
  margin: 0 0 12px 0;
  font-size: 15px;
  color: #303133;
}
</style>
